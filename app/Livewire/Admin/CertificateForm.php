<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Instructor;
use App\Services\AttendanceSuggester;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;
use Throwable;

class CertificateForm extends Component
{
    public ?int $certificateId = null;

    public bool $isEdit = false;

    // Step 1: Student
    public string $student_name_en = '';

    public string $student_name_ja = '';

    public string $student_date_of_birth = '';

    public string $student_gender = '';

    public string $student_email = '';

    public string $student_phone = '';

    // Step 2: Course
    public string $course_id = '';

    // Step 3: Schedule & Holidays
    public bool $showScheduleGuide = false;

    public string $study_start = '';

    public string $study_end = '';

    public int $hours_per_day = 3;

    /** @var array<int, string> */
    public array $class_days = [];

    public string $national_holidays = '';

    // Holiday Calendar cursor
    public int $calYear;

    public int $calMonth;

    // Step 4: Attendance Summary & Rate
    public int $attendanceRate = 100;

    /** @var array<int, array{year: int, month: int, class_hours: int, attendance_hours: int}> */
    public array $rows = [];

    public ?string $calcError = null;

    // Step 5: Signatories & Issue Date
    public string $instructor_1 = '';

    public string $instructor_2 = '';

    public string $issued_on = '';

    public bool $issuedDirty = false;

    /** @var Collection<int, Course> */
    public Collection $courses;

    /** @var Collection<int, Instructor> */
    public Collection $instructors;

    /** @var array<int, string> */
    public array $orderedWeekdays = [
        'Saturday',
        'Sunday',
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
    ];

    public function mount(Certificate $certificate, Collection $courses, Collection $instructors): void
    {
        $this->courses = $courses;
        $this->instructors = $instructors;
        $this->isEdit = $certificate->exists;
        $this->certificateId = $certificate->exists ? $certificate->id : null;

        $this->student_name_en = (string) old('student_name_en', $certificate->student_name_en ?? '');
        $this->student_name_ja = (string) old('student_name_ja', $certificate->student_name_ja ?? '');
        $this->student_date_of_birth = (string) old('student_date_of_birth', $certificate->student_date_of_birth?->format('Y-m-d') ?? '');
        $this->student_gender = (string) old('student_gender', $certificate->student_gender?->value ?? '');
        $this->student_email = (string) old('student_email', $certificate->student_email ?? '');
        $this->student_phone = (string) old('student_phone', $certificate->student_phone ?? '');

        $this->course_id = (string) old('course_id', $certificate->course_id ?? '');

        $this->study_start = (string) old('study_start', $certificate->study_start?->format('Y-m-d') ?? '');
        $this->study_end = (string) old('study_end', $certificate->study_end?->format('Y-m-d') ?? '');
        $this->hours_per_day = max(1, (int) old('hours_per_day', $certificate->hours_per_day ?? 3));

        $days = old('class_days', $certificate->class_days ?? []);
        $this->class_days = is_array($days) ? array_values($days) : [];
        $this->national_holidays = (string) old('national_holidays', $certificate->national_holidays ?? '');

        $selectedInstructors = array_values((array) old('instructors', $certificate->instructors->pluck('id')->all()));
        $this->instructor_1 = (string) ($selectedInstructors[0] ?? '');
        $this->instructor_2 = (string) ($selectedInstructors[1] ?? '');

        $this->issued_on = (string) old('issued_on', $certificate->issued_on?->format('Y-m-d') ?? '');
        if ($this->issued_on !== '' && $this->study_end !== '' && $this->issued_on < $this->study_end) {
            $this->issued_on = $this->study_end;
        }

        $attendanceRows = old('attendances', $certificate->attendances->map(static fn ($a): array => [
            'year' => (int) $a->year,
            'month' => (int) $a->month,
            'class_hours' => (int) $a->class_hours,
            'attendance_hours' => (int) $a->attendance_hours,
        ])->all());

        $this->rows = array_values(array_filter(
            is_array($attendanceRows) ? $attendanceRows : [],
            static fn ($row): bool => is_array($row) && (int) ($row['class_hours'] ?? 0) > 0,
        ));

        usort($this->rows, static fn (array $a, array $b): int => ($a['year'] <=> $b['year']) ?: ($a['month'] <=> $b['month']));

        $totalClass = array_sum(array_column($this->rows, 'class_hours'));
        $totalAtt = array_sum(array_column($this->rows, 'attendance_hours'));
        $this->attendanceRate = $totalClass > 0 ? max(0, min(100, (int) round($totalAtt / $totalClass * 100))) : 100;

        $cursorDate = $this->parseDate($this->study_start) ?? CarbonImmutable::now();
        $this->calYear = $cursorDate->year;
        $this->calMonth = $cursorDate->month;

        if ($this->rows === [] && $this->course_id !== '' && $this->study_start !== '' && $this->class_days !== []) {
            $this->recalculateSchedule();
        }
    }

    public function updatedCourseId(): void
    {
        $course = $this->selectedCourse();
        if ($course && $course->default_hours_per_day) {
            $this->hours_per_day = (int) $course->default_hours_per_day;
        }
        $this->recalculateSchedule();
    }

    public function applyCourseDefaults(): void
    {
        $course = $this->selectedCourse();
        if (! $course) {
            return;
        }

        if ($course->default_hours_per_day) {
            $this->hours_per_day = (int) $course->default_hours_per_day;
        }

        if ($course->default_days_per_week) {
            $count = max(1, min(7, (int) $course->default_days_per_week));
            $this->class_days = array_slice($this->orderedWeekdays, 0, $count);
        }

        $this->recalculateSchedule();
    }

    public function openScheduleGuide(): void
    {
        $this->showScheduleGuide = true;
    }

    public function closeScheduleGuide(): void
    {
        $this->showScheduleGuide = false;
    }

    public function updatedStudyStart(): void
    {
        $this->jumpToStart();
        $this->recalculateSchedule();
    }

    public function updatedHoursPerDay(): void
    {
        $this->hours_per_day = max(1, min(12, (int) $this->hours_per_day));
        $this->recalculateSchedule();
    }

    public function updatedClassDays(): void
    {
        $this->recalculateSchedule();
    }

    public function updatedNationalHolidays(): void
    {
        $this->recalculateSchedule();
    }

    public function updatedAttendanceRate(): void
    {
        $this->applyRate($this->attendanceRate);
    }

    public function setRate(int $rate): void
    {
        $this->applyRate($rate);
    }

    public function updatedIssuedOn(): void
    {
        $this->issuedDirty = true;
    }

    public function issueMatchEnd(): void
    {
        if ($this->study_end !== '') {
            $this->issued_on = $this->study_end;
            $this->issuedDirty = true;
        }
    }

    public function issueToday(): void
    {
        $today = CarbonImmutable::now()->toDateString();
        $this->issued_on = ($this->study_end !== '' && $today < $this->study_end)
            ? $this->study_end
            : $today;
        $this->issuedDirty = true;
    }

    public function prevMonth(): void
    {
        $date = CarbonImmutable::create($this->calYear, $this->calMonth, 1)->subMonth();
        $this->calYear = $date->year;
        $this->calMonth = $date->month;
    }

    public function nextMonth(): void
    {
        $date = CarbonImmutable::create($this->calYear, $this->calMonth, 1)->addMonth();
        $this->calYear = $date->year;
        $this->calMonth = $date->month;
    }

    public function jumpToStart(): void
    {
        $start = $this->parseDate($this->study_start);
        if ($start) {
            $this->calYear = $start->year;
            $this->calMonth = $start->month;
        }
    }

    public function jumpToEnd(): void
    {
        $end = $this->parseDate($this->study_end);
        if ($end) {
            $this->calYear = $end->year;
            $this->calMonth = $end->month;
        }
    }

    public function toggleHoliday(string $date): void
    {
        $set = $this->parsedHolidaySet();
        if (in_array($date, $set, true)) {
            $set = array_values(array_filter($set, static fn (string $d): bool => $d !== $date));
        } else {
            $set[] = $date;
        }
        sort($set);
        $this->national_holidays = implode('; ', array_unique($set));
        $this->recalculateSchedule();
    }

    public function clearHolidays(): void
    {
        $this->national_holidays = '';
        $this->recalculateSchedule();
    }

    public function recalculateSchedule(): void
    {
        $this->calcError = null;
        $course = $this->selectedCourse();
        $start = $this->parseDate($this->study_start);

        if (! $course || ! $start || $this->class_days === [] || $this->hours_per_day < 1) {
            $this->rows = [];
            $this->study_end = '';

            return;
        }

        try {
            $suggester = app(AttendanceSuggester::class);
            $holidays = $suggester->parseHolidays($this->national_holidays, $start->year, $start->year + 2);

            $endDate = $suggester->calculateEndDate(
                $start,
                (int) $course->total_hours,
                $this->class_days,
                $this->hours_per_day,
                $holidays,
            );

            $this->study_end = $endDate->toDateString();

            if (! $this->isEdit && ! $this->issuedDirty) {
                $today = CarbonImmutable::now()->toDateString();
                $this->issued_on = $this->study_end > $today ? $this->study_end : $today;
            } elseif ($this->issued_on === '' || $this->issued_on < $this->study_end) {
                $this->issued_on = $this->study_end;
            }

            $endHolidays = $suggester->parseHolidays($this->national_holidays, $start->year, $endDate->year);
            $monthly = $suggester->suggest(
                $start,
                $endDate,
                $this->class_days,
                $this->hours_per_day,
                $endHolidays,
            );

            $rate = max(0, min(100, (int) $this->attendanceRate));
            $newRows = [];
            foreach ($monthly as $yearMonth => $classHours) {
                [$year, $month] = explode('-', $yearMonth);
                $classHours = (int) $classHours;
                $newRows[] = [
                    'year' => (int) $year,
                    'month' => (int) $month,
                    'class_hours' => $classHours,
                    'attendance_hours' => max(0, min($classHours, (int) round($classHours * $rate / 100))),
                ];
            }

            $this->rows = $newRows;
        } catch (Throwable $exception) {
            $this->calcError = $exception->getMessage() ?: 'Could not calculate the attendance schedule.';
        }
    }

    private function applyRate(int $rate): void
    {
        $rate = max(0, min(100, $rate));
        $this->attendanceRate = $rate;

        $this->rows = array_map(static fn (array $row): array => [
            ...$row,
            'attendance_hours' => max(0, min($row['class_hours'], (int) round($row['class_hours'] * $rate / 100))),
        ], $this->rows);
    }

    private function selectedCourse(): ?Course
    {
        if ($this->course_id === '') {
            return null;
        }

        return $this->courses->firstWhere('id', (int) $this->course_id);
    }

    private function parseDate(string $value): ?CarbonImmutable
    {
        if (trim($value) === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse($value);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array<int, string>
     */
    private function parsedHolidaySet(): array
    {
        $startYear = $this->parseDate($this->study_start)?->year ?? CarbonImmutable::now()->year;
        $endYear = $this->parseDate($this->study_end)?->year ?? $startYear;

        return app(AttendanceSuggester::class)->parseHolidays($this->national_holidays, $startYear, $endYear);
    }

    public function render(): View
    {
        $course = $this->selectedCourse();
        $dob = $this->parseDate($this->student_date_of_birth);
        $studentAge = $dob && $dob->isPast() ? (int) $dob->diffInYears(CarbonImmutable::now()) : null;

        $totalClass = array_sum(array_column($this->rows, 'class_hours'));
        $totalAttendance = array_sum(array_column($this->rows, 'attendance_hours'));
        $actualRate = $totalClass > 0 ? (int) round($totalAttendance / $totalClass * 100) : 0;

        $holidaySet = $this->parsedHolidaySet();
        $calFirst = CarbonImmutable::create($this->calYear, $this->calMonth, 1);
        $calOffset = ($calFirst->dayOfWeek + 1) % 7; // Saturday = 0
        $daysInMonth = $calFirst->daysInMonth;
        $todayIso = CarbonImmutable::now()->toDateString();

        $calendarDays = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = CarbonImmutable::create($this->calYear, $this->calMonth, $d);
            $iso = $date->toDateString();
            $dayName = $date->englishDayOfWeek;
            $calendarDays[] = [
                'day' => $d,
                'iso' => $iso,
                'dayName' => $dayName,
                'isFriday' => $dayName === 'Friday',
                'isClass' => in_array($dayName, $this->class_days, true),
                'isHoliday' => in_array($iso, $holidaySet, true),
                'isToday' => $iso === $todayIso,
                'inRange' => $this->study_start !== '' && $this->study_end !== '' && $iso >= $this->study_start && $iso <= $this->study_end,
                'isEdge' => $iso === $this->study_start || $iso === $this->study_end,
            ];
        }

        $hasStudent = $this->student_name_en !== '' && $this->student_date_of_birth !== '' && $this->student_gender !== '';
        $hasCourse = $course !== null;
        $hasSchedule = $this->study_start !== '' && $this->study_end !== '' && $this->class_days !== [] && $this->calcError === null;
        $hasHours = $course && $totalClass === (int) $course->total_hours;
        $hasSign = $this->instructor_1 !== '' && ($this->instructor_2 === '' || $this->instructor_1 !== $this->instructor_2);
        $duplicateInstructors = $this->instructor_1 !== '' && $this->instructor_1 === $this->instructor_2;

        $score = ($hasStudent ? 20 : 0)
            + ($hasCourse ? 20 : 0)
            + ($hasSchedule ? 20 : 0)
            + ($this->rows !== [] ? 20 : 0)
            + ($hasSign ? 20 : 0);

        return view('livewire.admin.certificate-form', [
            'selectedCourse' => $course,
            'studentAge' => $studentAge,
            'totalClass' => $totalClass,
            'totalAttendance' => $totalAttendance,
            'actualRate' => $actualRate,
            'holidaySet' => $holidaySet,
            'calLabel' => $calFirst->format('F Y'),
            'calOffset' => $calOffset,
            'calendarDays' => $calendarDays,
            'hasStudent' => $hasStudent,
            'hasCourse' => $hasCourse,
            'hasSchedule' => $hasSchedule,
            'hasHours' => $hasHours,
            'hasSign' => $hasSign,
            'duplicateInstructors' => $duplicateInstructors,
            'progressScore' => max(10, $score),
        ]);
    }
}
