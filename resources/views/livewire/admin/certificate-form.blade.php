<div>
    <form id="certificate-form" method="post"
          action="{{ $isEdit ? route('admin.certificates.update', $certificateId) : route('admin.certificates.store') }}">
        @csrf
        @if ($isEdit)
            @method('put')
        @endif

        @foreach ($rows as $index => $row)
            <input type="hidden" name="attendances[{{ $index }}][year]" value="{{ $row['year'] }}">
            <input type="hidden" name="attendances[{{ $index }}][month]" value="{{ $row['month'] }}">
            <input type="hidden" name="attendances[{{ $index }}][class_hours]" value="{{ $row['class_hours'] }}">
            <input type="hidden" name="attendances[{{ $index }}][attendance_hours]" value="{{ $row['attendance_hours'] }}">
        @endforeach

        @if ($isEdit)
            <input type="hidden" name="student_email" value="{{ $student_email }}">
            <input type="hidden" name="student_phone" value="{{ $student_phone }}">
        @endif

        <!-- Sticky Stepper Navigation -->
        <div class="stepper-sticky-container">
            <div class="stepper-progress-track" role="progressbar" aria-label="Certificate completion" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progressScore }}">
                <div class="stepper-progress-fill" style="width: {{ $progressScore }}%;"></div>
            </div>
            <nav class="form-steps" aria-label="Certificate sections">
                <a class="form-step active {{ $hasStudent ? 'is-completed' : '' }}" href="#step-1" id="nav-step-1" aria-current="step">
                    <span class="step-num">01</span>
                    <span class="step-label">Student</span>
                    <span class="step-check">✓</span>
                </a>
                <a class="form-step {{ $hasCourse ? 'is-completed' : '' }}" href="#step-2" id="nav-step-2">
                    <span class="step-num">02</span>
                    <span class="step-label">Course</span>
                    <span class="step-check">✓</span>
                </a>
                <a class="form-step {{ $hasSchedule ? 'is-completed' : '' }}" href="#step-3" id="nav-step-3">
                    <span class="step-num">03</span>
                    <span class="step-label">Schedule &amp; Holidays</span>
                    <span class="step-check">✓</span>
                </a>
                <a class="form-step {{ count($rows) > 0 ? 'is-completed' : '' }}" href="#step-4" id="nav-step-4">
                    <span class="step-num">04</span>
                    <span class="step-label">Attendance Summary</span>
                    <span class="step-check">✓</span>
                </a>
                <a class="form-step {{ $hasSign ? 'is-completed' : '' }}" href="#step-5" id="nav-step-5">
                    <span class="step-num">05</span>
                    <span class="step-label">Review &amp; Save</span>
                    <span class="step-check">✓</span>
                </a>
            </nav>
        </div>

        <!-- Step 1: Student Information -->
        <div class="card form-section-card" id="step-1">
            <div class="card-head">
                <div class="card-head-title">
                    <span class="step-badge">01</span>
                    <div>
                        <h2>Student Personal Information</h2>
                        <p>Enter the student identity details as required for official certificate records.</p>
                    </div>
                </div>
                @if ($isEdit)
                    <span class="badge badge-draft">Draft #{{ $certificateId }}</span>
                @else
                    <span class="badge badge-info">New Draft</span>
                @endif
            </div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field">
                        <label for="student_name_en">Student Name (English) <span class="req-star">*</span></label>
                        <div class="input-with-icon">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input id="student_name_en" class="input" name="student_name_en" type="text" required
                                   autocomplete="off" placeholder="e.g. Md. Anik Rahman"
                                   wire:model.live.debounce.300ms="student_name_en">
                        </div>
                        <div class="help">As shown in passport / NID.</div>
                        @error('student_name_en')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="student_name_ja">Student Name in Japanese <span class="text-muted">(Optional)</span></label>
                        <div class="input-with-icon">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="2" x2="22" y1="12" y2="12"/>
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                            </svg>
                            <input id="student_name_ja" class="input" name="student_name_ja" type="text"
                                   autocomplete="off" lang="ja" placeholder="e.g. Japanese Katakana name"
                                   wire:model.lazy="student_name_ja">
                        </div>
                        <div class="help">Optional Katakana spelling for Japanese immigration and embassy verification.</div>
                        @error('student_name_ja')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <div class="field-label-row">
                            <label for="student_date_of_birth">Date of Birth <span class="req-star">*</span></label>
                            @if ($studentAge !== null)
                                <span class="age-pill" style="display: inline-flex;">🎂 {{ $studentAge }} years old</span>
                            @endif
                        </div>
                        <div class="input-with-icon">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                <line x1="16" x2="16" y1="2" y2="6"/>
                                <line x1="8" x2="8" y1="2" y2="6"/>
                                <line x1="3" x2="21" y1="10" y2="10"/>
                            </svg>
                            <input id="student_date_of_birth" class="input" name="student_date_of_birth" type="date" required
                                   max="{{ now()->subDay()->format('Y-m-d') }}"
                                   wire:model.live="student_date_of_birth">
                        </div>
                        <div class="help">
                            {{ $studentAge !== null ? "Calculated Age: {$studentAge} years old" : 'Format: YYYY-MM-DD. Age is calculated automatically.' }}
                        </div>
                        @error('student_date_of_birth')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="student_gender">Gender <span class="req-star">*</span></label>
                        <div class="input-with-icon">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m4.93 4.93 4.24 4.24"/>
                                <path d="m14.83 9.17 4.24-4.24"/>
                                <path d="M14 5h5v5"/>
                            </svg>
                            <select id="student_gender" class="select" name="student_gender" required wire:model.live="student_gender">
                                <option value="">Select gender…</option>
                                @foreach (\App\Enums\Gender::cases() as $gender)
                                    <option value="{{ $gender->value }}">{{ $gender->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('student_gender')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="step-card-footer">
                    <button type="button" class="btn btn-secondary next-step-btn" data-next="step-2">
                        <span>Continue to Course Curriculum</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 2: Course Curriculum -->
        <div class="card form-section-card" id="step-2">
            <div class="card-head">
                <div class="card-head-title">
                    <span class="step-badge">02</span>
                    <div>
                        <h2>Course Curriculum</h2>
                        <p>Select the accredited Japanese language course completed by the student.</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="field">
                    <label for="course_id">Accredited Course <span class="req-star">*</span></label>
                    <div class="input-with-icon">
                        <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/>
                            <path d="M8 7h6"/>
                            <path d="M8 11h8"/>
                        </svg>
                        <select id="course_id" class="select select-lg" name="course_id" required wire:model.live="course_id">
                            <option value="">Select a JLPT course…</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">
                                    {{ $course->level_code }} &middot; {{ $course->name_en }} ({{ $course->total_hours }} hours)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('course_id')<div class="error-text">{{ $message }}</div>@enderror

                    @if ($selectedCourse)
                        <div class="course-card">
                            <div class="course-card-head">
                                <div class="course-title-row">
                                    <span class="course-pill">{{ $selectedCourse->level_code }}</span>
                                    <strong>{{ $selectedCourse->name_en }}</strong>
                                </div>
                                <button type="button" class="btn btn-secondary btn-xs" wire:click="applyCourseDefaults">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                    <span>Apply Course Schedule Defaults</span>
                                </button>
                            </div>
                            <dl class="course-meta">
                                <div class="meta-item">
                                    <dt>Aim Level</dt>
                                    <dd>{{ $selectedCourse->aim_level_en }}</dd>
                                </div>
                                <div class="meta-item">
                                    <dt>Accredited Textbook</dt>
                                    <dd>{{ $selectedCourse->book_en }}</dd>
                                </div>
                                <div class="meta-item">
                                    <dt>Total Target Hours</dt>
                                    <dd><span class="badge-total-hours">{{ $selectedCourse->total_hours }} Hours</span></dd>
                                </div>
                                <div class="meta-item">
                                    <dt>Recommended Batch</dt>
                                    <dd>{{ $selectedCourse->default_hours_per_day }}h / day &middot; {{ $selectedCourse->default_days_per_week }} days / week</dd>
                                </div>
                            </dl>
                        </div>
                    @endif
                </div>

                <div class="step-card-footer">
                    <button type="button" class="btn btn-ghost prev-step-btn" data-prev="step-1">&larr; Back</button>
                    <button type="button" class="btn btn-secondary next-step-btn" data-next="step-3">
                        <span>Continue to Schedule &amp; Holidays</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 3: Study Period & Schedule -->
        <div class="card form-section-card" id="step-3">
            <div class="card-head">
                <div class="card-head-title">
                    <span class="step-badge">03</span>
                    <div>
                        <h2>Study Period &amp; Schedule</h2>
                        <p>Enter a start date, choose class days and hours per day. The end date updates automatically to match the course-hour target.</p>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" style="flex-shrink: 0;" wire:click="openScheduleGuide">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                    <span>নির্দেশনা (বাংলা)</span>
                </button>
            </div>
            <div class="card-body">
                <div class="schedule-policy-note">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><path d="M12 11v5m0-8h.01"/>
                    </svg>
                    Friday is a weekly holiday. Select it only when classes are approved on Fridays.
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="study_start">Study Start Date <span class="req-star">*</span></label>
                        <div class="input-with-icon">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="M8 2v4"/><path d="M16 2v4"/></svg>
                            <input id="study_start" class="input" name="study_start" type="date" required
                                   wire:model.live="study_start">
                        </div>
                        <div class="help">First day of scheduled classroom sessions.</div>
                        @error('study_start')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="hours_per_day">Class Hours per Day <span class="req-star">*</span></label>
                        <div class="input-with-icon">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <input id="hours_per_day" class="input" name="hours_per_day" type="number" min="1" max="12" required
                                   inputmode="numeric" placeholder="3"
                                   wire:model.live.debounce.300ms="hours_per_day">
                        </div>
                        <div class="help">Hours taught on each selected class day.</div>
                        @error('hours_per_day')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field computed-end-field">
                        <label for="study_end_display">Calculated End Date</label>
                        <output class="computed-end-date" id="study_end_display" aria-live="polite">
                            <span wire:loading.remove wire:target="course_id,study_start,hours_per_day,class_days,national_holidays,applyCourseDefaults,toggleHoliday,clearHolidays">
                                {{ $study_end ? \Carbon\CarbonImmutable::parse($study_end)->format('M j, Y') : 'Calculated automatically' }}
                            </span>
                            <span wire:loading wire:target="course_id,study_start,hours_per_day,class_days,national_holidays,applyCourseDefaults,toggleHoliday,clearHolidays">
                                Calculating…
                            </span>
                        </output>
                        <input id="study_end" name="study_end" type="hidden" value="{{ $study_end }}">
                        <div class="help">Calculated from the class days, daily hours, and course target.</div>
                        @error('study_end')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <input id="days_per_week" name="days_per_week" type="hidden" value="{{ count($class_days) }}">

                    <!-- Weekday Selector -->
                    <div class="field span-2">
                        <div class="field-label-row days-field-label-row">
                            <label>Class Days <span class="req-star">*</span></label>
                            <span class="days-selected-count">{{ count($class_days) }} day{{ count($class_days) === 1 ? '' : 's' }} selected</span>
                        </div>
                        <div class="day-toggles-container">
                            <div class="day-toggles">
                                @foreach ($orderedWeekdays as $day)
                                    @php($isFriday = $day === 'Friday')
                                    <label class="day-toggle {{ $isFriday ? 'is-friday-toggle' : '' }}">
                                        <input type="checkbox" name="class_days[]" value="{{ $day }}"
                                               wire:model.live="class_days">
                                        <span class="day-toggle-pill">
                                            <span class="day-name">{{ $day }}</span>
                                            @if ($isFriday)
                                                <span class="govt-holiday-pill-mini">Govt Holiday</span>
                                            @endif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        @if (in_array('Friday', $class_days, true))
                            <div class="friday-selection-warning" style="display: flex;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
                                <div>
                                    <strong>Note on Friday Selection:</strong> Friday is designated as the official weekly government holiday. Classes are generally not held on Fridays unless this batch has special authorized weekend-holiday hours.
                                </div>
                            </div>
                        @endif
                        @error('class_days')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <!-- Optional Holiday Exclusions -->
                    <div class="field span-2">
                        <div class="field-label-row">
                            <div>
                                <label>Public holidays <span class="text-muted">(Optional)</span></label>
                                <div class="help" style="margin-top: 2px;">Excluded dates extend the end date so the course-hour target is still met.</div>
                            </div>
                            <span class="count-pill">{{ count($holidaySet) }} excluded</span>
                        </div>

                        <details class="holiday-details" @if ($errors->has('national_holidays') || count($holidaySet) > 0) open @endif>
                            <summary>
                                <span>Add or edit holiday dates</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </summary>
                            <div class="holiday-layout">
                                <div class="holiday-calendar">
                                    <div class="cal-head">
                                        <button type="button" class="cal-nav" wire:click="prevMonth" aria-label="Previous month">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                                        </button>
                                        <div class="cal-title">
                                            <strong>{{ $calLabel }}</strong>
                                            <span>{{ count($class_days) > 0 ? count($class_days) . ' class days/week · Friday is weekly govt off' : 'Select class days to highlight them' }}</span>
                                        </div>
                                        <button type="button" class="cal-nav" wire:click="nextMonth" aria-label="Next month">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                        </button>
                                    </div>
                                    <div class="cal-quick-nav">
                                        <button type="button" class="btn btn-ghost btn-xs" wire:click="jumpToStart">Jump to Start</button>
                                        <button type="button" class="btn btn-ghost btn-xs" wire:click="jumpToEnd">Jump to End</button>
                                    </div>
                                    <div class="cal-weekdays">
                                        <span>Sat</span><span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span class="is-fri">Fri</span>
                                    </div>
                                    <div class="cal-grid">
                                        @for ($i = 0; $i < $calOffset; $i++)
                                            <span class="cal-day is-empty"></span>
                                        @endfor
                                        @foreach ($calendarDays as $cd)
                                            <button type="button"
                                                    wire:click="toggleHoliday('{{ $cd['iso'] }}')"
                                                    class="cal-day {{ $cd['isFriday'] ? 'is-friday-holiday' : '' }} {{ $cd['isClass'] ? 'is-class' : '' }} {{ $cd['isHoliday'] ? 'is-holiday' : '' }} {{ $cd['isToday'] ? 'is-today' : '' }} {{ $cd['inRange'] ? 'is-in-range' : '' }} {{ $cd['isEdge'] ? 'is-range-edge' : '' }}"
                                                    title="{{ $cd['iso'] }} · {{ $cd['dayName'] }}">
                                                {{ $cd['day'] }}
                                            </button>
                                        @endforeach
                                    </div>
                                    <div class="cal-legend">
                                        <span><i class="dot is-class"></i> Class Day</span>
                                        <span><i class="dot is-friday"></i> Govt Holiday (Fri)</span>
                                        <span><i class="dot is-holiday"></i> Excluded</span>
                                        <span><i class="dot is-range"></i> Period</span>
                                    </div>
                                </div>

                                <div class="holiday-side">
                                    <div class="holiday-chips-head">
                                        <strong>Selected Holidays</strong>
                                        @if (count($holidaySet) > 0)
                                            <button type="button" class="btn btn-ghost btn-xs" wire:click="clearHolidays">Clear all</button>
                                        @endif
                                    </div>
                                    <div class="holiday-chips">
                                        @forelse ($holidaySet as $hDate)
                                            <span class="holiday-chip">
                                                <span>{{ \Carbon\CarbonImmutable::parse($hDate)->format('M j, Y') }}</span>
                                                <button type="button" wire:click="toggleHoliday('{{ $hDate }}')" aria-label="Remove {{ $hDate }}">×</button>
                                            </span>
                                        @empty
                                            <span class="label-muted" style="font-style: italic;">No extra holidays excluded.</span>
                                        @endforelse
                                    </div>

                                    <label for="national_holidays" class="holiday-text-label">Or enter dates directly</label>
                                    <textarea id="national_holidays" class="textarea" name="national_holidays" rows="3"
                                              placeholder="2026-02-21; 2026-03-26; 6月9日"
                                              wire:model.live.debounce.400ms="national_holidays"></textarea>
                                    <div class="help">Separate multiple dates with <code>;</code>. Dates in <code>M月D日</code> format expand for every year in the study period.</div>
                                    @error('national_holidays')<div class="error-text">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </details>
                    </div>
                </div>

                @if ($calcError)
                    <div class="error-text" style="display: flex;">{{ $calcError }}</div>
                @endif

                <div class="step-card-footer">
                    <button type="button" class="btn btn-ghost prev-step-btn" data-prev="step-2">&larr; Back</button>
                    <button type="button" class="btn btn-secondary next-step-btn" data-next="step-4">
                        <span>Continue to Attendance Summary</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 4: Schedule Summary & Monthly Breakdown -->
        <div class="card form-section-card" id="step-4">
            <div class="card-head">
                <div class="card-head-title">
                    <span class="step-badge">04</span>
                    <div>
                        <h2>Schedule Summary &amp; Attendance Breakdown</h2>
                        <p>Computed from study period and weekly schedule. Monthly attendance hours print automatically.</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="summary-toolbar">
                    <div class="field">
                        <label for="attendance_rate">Attendance rate</label>
                        <div class="rate-control-group">
                            <div class="rate-input-wrap">
                                <input id="attendance_rate" class="input" type="number" min="0" max="100" step="1"
                                       inputmode="numeric" wire:model.live="attendanceRate">
                                <span class="rate-suffix">%</span>
                            </div>
                            <input id="attendance_rate_range" class="rate-slider" type="range" min="0" max="100" step="1" wire:model.live="attendanceRate">
                        </div>
                        <div class="rate-preset-chips">
                            <button type="button" class="rate-chip {{ $attendanceRate === 100 ? 'active' : '' }}" wire:click="setRate(100)">100% (Full)</button>
                            <button type="button" class="rate-chip {{ $attendanceRate === 95 ? 'active' : '' }}" wire:click="setRate(95)">95% (High)</button>
                            <button type="button" class="rate-chip {{ $attendanceRate === 90 ? 'active' : '' }}" wire:click="setRate(90)">90%</button>
                            <button type="button" class="rate-chip {{ $attendanceRate === 85 ? 'active' : '' }}" wire:click="setRate(85)">85%</button>
                        </div>
                        <div class="help">Applied to compute monthly attended hours. 100% means all classes attended.</div>
                    </div>

                    <div class="summary-totals-cards" aria-live="polite">
                        <div class="summary-kpi-card">
                            <span class="kpi-label">Class Hours</span>
                            <strong class="kpi-value mono">{{ count($rows) > 0 ? "{$totalClass} h" : '—' }}</strong>
                            <span class="kpi-sub">{{ $selectedCourse ? "Target: {$selectedCourse->total_hours} h" : 'Target: —' }}</span>
                        </div>
                        <div class="summary-kpi-card">
                            <span class="kpi-label">Attended Hours</span>
                            <strong class="kpi-value mono">{{ count($rows) > 0 ? "{$totalAttendance} h" : '—' }}</strong>
                            <span class="kpi-sub">Actual presence</span>
                        </div>
                        <div class="summary-kpi-card">
                            <span class="kpi-label">Attendance Rate</span>
                            <strong class="kpi-value mono">{{ count($rows) > 0 ? "{$actualRate}%" : '—' }}</strong>
                            <span class="kpi-sub">
                                @if (count($rows) === 0)
                                    Ready
                                @elseif ($actualRate >= 80)
                                    Good standing
                                @else
                                    Below 80%
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                @if (count($rows) > 0)
                    @if (count($rows) > 24)
                        <div class="status-banner is-danger">
                            <span><strong>Schedule exceeded limit:</strong> A certificate supports at most 24 monthly records. Adjust the study start/end dates.</span>
                        </div>
                    @elseif (! $selectedCourse)
                        <div class="status-banner is-info">
                            <span>Select a course curriculum to verify total scheduled class hours.</span>
                        </div>
                    @elseif ($totalClass === (int) $selectedCourse->total_hours)
                        <div class="status-banner is-ok">
                            <span><strong>Course target reached ({{ $totalClass }} h):</strong> The scheduled class hours match the selected course.</span>
                        </div>
                    @else
                        @php($diff = $totalClass - (int) $selectedCourse->total_hours)
                        <div class="status-banner is-warn">
                            <span><strong>Discrepancy: {{ $totalClass }} h scheduled of {{ $selectedCourse->total_hours }} h required.</strong> Schedule {{ $diff < 0 ? 'is short by ' . abs($diff) : 'exceeds by ' . $diff }} h.</span>
                        </div>
                    @endif

                    <div class="schedule-summary">
                        <div class="summary-grid">
                            <div class="summary-item is-wide">
                                <span class="label">Study Period</span>
                                <span class="value">{{ \Carbon\CarbonImmutable::parse($study_start)->format('M j, Y') }} &rarr; {{ \Carbon\CarbonImmutable::parse($study_end)->format('M j, Y') }}</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Duration</span>
                                <span class="value">{{ count($rows) }} Month{{ count($rows) === 1 ? '' : 's' }}</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Weekly Schedule</span>
                                <span class="value">{{ count($class_days) }} Days / Week</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Daily Schedule</span>
                                <span class="value">{{ $hours_per_day }} Hours / Day</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Class Days</span>
                                <span class="value value-sm">{{ implode(', ', array_map(fn ($d) => substr($d, 0, 3), $class_days)) }}</span>
                            </div>
                        </div>

                        <div class="monthly-breakdown">
                            <div class="monthly-breakdown-head">
                                <div>
                                    <h4>Monthly Attendance Ledger</h4>
                                    <p class="help" style="margin: 0;">Breakdown by year and month for certificate records.</p>
                                </div>
                                <span class="badge badge-info">{{ count($rows) }} Monthly Records</span>
                            </div>
                            <div class="table-wrap">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th class="num">Class Hours</th>
                                        <th class="num">Attended Hours</th>
                                        <th class="num">Attendance Rate</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($rows as $row)
                                        @php($rowRate = $row['class_hours'] > 0 ? (int) round($row['attendance_hours'] / $row['class_hours'] * 100) : 100)
                                        <tr>
                                            <td><strong>{{ \Carbon\CarbonImmutable::create($row['year'], $row['month'], 1)->format('F Y') }}</strong></td>
                                            <td class="num">{{ $row['class_hours'] }} h</td>
                                            <td class="num">{{ $row['attendance_hours'] }} h</td>
                                            <td class="num"><span class="row-rate-pill">{{ $rowRate }}%</span></td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-total-row">
                                            <td><strong>Total Summary</strong></td>
                                            <td class="num"><strong>{{ $totalClass }} h</strong></td>
                                            <td class="num"><strong>{{ $totalAttendance }} h</strong></td>
                                            <td class="num"><strong>{{ $actualRate }}%</strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="help">Select a course, study start date, and class days — monthly hours will calculate automatically.</div>
                @endif

                @if ($errors->has('attendances') || collect($errors->keys())->contains(fn ($k) => str_starts_with($k, 'attendances')))
                    <div class="error-text">
                        {{ $errors->first('attendances') ?: $errors->first(collect($errors->keys())->first(fn ($k) => str_starts_with($k, 'attendances'))) }}
                    </div>
                @endif

                <div class="step-card-footer">
                    <button type="button" class="btn btn-ghost prev-step-btn" data-prev="step-3">&larr; Back</button>
                    <button type="button" class="btn btn-secondary next-step-btn" data-next="step-5">
                        <span>Continue to Review &amp; Save</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 5: Signatures & Issue Date -->
        <div class="card form-section-card" id="step-5">
            <div class="card-head">
                <div class="card-head-title">
                    <span class="step-badge">05</span>
                    <div>
                        <h2>Certificate signatories and issue date</h2>
                        <p>Choose the instructors and issue date, then save this certificate as a draft for review.</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field">
                        <label for="instructor_1">Primary Instructor <span class="req-star">* (Left Signature)</span></label>
                        <div class="input-with-icon">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <select id="instructor_1" class="select select-lg" name="instructors[]" required wire:model.live="instructor_1">
                                <option value="">Select primary instructor / director…</option>
                                @foreach ($instructors as $instructor)
                                    <option value="{{ $instructor->id }}">{{ $instructor->name }} &middot; {{ $instructor->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="help">Appears as the main authorized instructor on the left side.</div>
                        @error('instructors')<div class="error-text">{{ $message }}</div>@enderror
                        @error('instructors.0')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="instructor_2">Secondary Instructor <span class="text-muted">(Right Signature, Optional)</span></label>
                        <div class="input-with-icon">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            <select id="instructor_2" class="select select-lg" name="instructors[]" wire:model.live="instructor_2">
                                <option value="">No second instructor (single signatory)</option>
                                @foreach ($instructors as $instructor)
                                    <option value="{{ $instructor->id }}">{{ $instructor->name }} &middot; {{ $instructor->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="help">Optional second instructor/seal on the right side.</div>
                        @if ($duplicateInstructors)
                            <div class="error-text">Primary and secondary instructors must be different people.</div>
                        @endif
                        @error('instructors.1')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field span-2">
                        <div class="field-label-row">
                            <label for="issued_on">Issue Date <span class="req-star">*</span></label>
                            <div class="issue-date-shortcuts">
                                <button type="button" class="btn btn-ghost btn-xs" wire:click="issueMatchEnd">Same as study end</button>
                                <button type="button" class="btn btn-ghost btn-xs" wire:click="issueToday">Today</button>
                            </div>
                        </div>
                        <div class="input-with-icon">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="M8 2v4"/><path d="M16 2v4"/></svg>
                            <input id="issued_on" class="input" name="issued_on" type="date" required
                                   min="{{ $study_end }}"
                                   wire:model.live="issued_on">
                        </div>
                        <div class="help">Must be on or after the study end date. Stamped on the certificate seal.</div>
                        @error('issued_on')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Ready to Save Checklist -->
                <div class="form-ready-checklist">
                    <span class="checklist-title">Draft completeness</span>
                    <div class="checklist-items">
                        <span class="checklist-item {{ $hasStudent ? 'is-valid' : '' }}">
                            <i class="chk-icon">✓</i> Student Information
                        </span>
                        <span class="checklist-item {{ $hasCourse ? 'is-valid' : '' }}">
                            <i class="chk-icon">✓</i> Course Selected
                        </span>
                        <span class="checklist-item {{ $hasSchedule ? 'is-valid' : '' }}">
                            <i class="chk-icon">✓</i> Class days selected
                        </span>
                        <span class="checklist-item {{ $hasHours ? 'is-valid' : '' }}">
                            <i class="chk-icon">✓</i> Hours Matched
                        </span>
                        <span class="checklist-item {{ $hasSign ? 'is-valid' : '' }}">
                            <i class="chk-icon">✓</i> Primary Instructor
                        </span>
                    </div>
                </div>

                <div class="form-actions-bar">
                    <div class="actions-left">
                        <a class="btn btn-ghost" href="{{ $isEdit ? route('admin.certificates.show', $certificateId) : route('admin.certificates.index') }}">
                            Cancel
                        </a>
                    </div>
                    <div class="actions-right">
                        <button class="btn btn-primary btn-lg" type="submit" id="btn-submit-draft" @disabled(count($rows) === 0 || $duplicateInstructors)>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                <polyline points="17 21 17 13 7 13 7 21"/>
                                <polyline points="7 3 7 8 15 8"/>
                            </svg>
                            <span>{{ $isEdit ? 'Update Draft Certificate' : 'Save as Draft Certificate' }}</span>
                            <kbd class="btn-kbd">Ctrl+S</kbd>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @if ($showScheduleGuide)
        <div class="modal-overlay open" wire:click.self="closeScheduleGuide">
            <div class="modal" style="max-width: 620px;">
                <div class="modal-head">
                    <h3>Study Period &amp; Schedule — ব্যবহারের নির্দেশনা</h3>
                    <button type="button" class="modal-close" wire:click="closeScheduleGuide" aria-label="Close modal">&times;</button>
                </div>
                <div class="modal-body" style="font-size: 0.92rem; line-height: 1.7; color: #1E293B;">
                    <p style="margin-bottom: 12px; color: #475569;">
                        এই অংশে শিক্ষার্থীর ক্লাসের সময়সূচি পূরণ করলে কোর্সের মোট ঘণ্টা অনুযায়ী শেষ তারিখ এবং মাসভিত্তিক উপস্থিতি অটোমেটিক হিসাব হয়ে যাবে।
                    </p>
                    <ol style="margin: 0; padding-left: 20px; display: flex; flex-direction: column; gap: 10px;">
                        <li>
                            <strong>১. Study Start Date (ক্লাস শুরুর তারিখ):</strong>
                            শিক্ষার্থীর প্রথম ক্লাস যে তারিখে শুরু হয়েছিল সেটি নির্বাচন করুন।
                        </li>
                        <li>
                            <strong>২. Class Hours per Day (প্রতিদিনের ক্লাস ঘণ্টা):</strong>
                            প্রতি ক্লাসে গড়ে কত ঘণ্টা ক্লাস হয়েছে তা লিখুন (যেমন: <code>3</code> ঘণ্টা)।
                        </li>
                        <li>
                            <strong>৩. Class Days (সাপ্তাহিক ক্লাসের দিন):</strong>
                            সপ্তাহে যে দিনগুলোতে নিয়মিত ক্লাস হতো সেগুলো সিলেক্ট করুন। <strong>শুক্রবার (Friday)</strong> সাপ্তাহিক সরকারি ছুটি—বিশেষ অনুমোদিত ক্লাস না থাকলে শুক্রবার সিলেক্ট করবেন না।
                        </li>
                        <li>
                            <strong>৪. Calculated End Date (স্বয়ংক্রিয় শেষ তারিখ):</strong>
                            ওপরের তথ্য ও নির্বাচিত কোর্সের মোট ঘণ্টা (যেমন: <code>180</code> ঘণ্টা) মিলিয়ে সিস্টেম নিজেই কোর্স শেষের তারিখ হিসাব করে দেখাবে।
                        </li>
                        <li>
                            <strong>৫. Public Holidays (সরকারি বা বিশেষ ছুটি — ঐচ্ছিক):</strong>
                            পড়াশোনার সময়কালে কোনো সরকারি ছুটি বা প্রতিষ্ঠান বন্ধ থাকলে <em>“Add or edit holiday dates”</em> খুলে ক্যালেন্ডার থেকে সেই তারিখগুলোতে ক্লিক করে বাদ দিন অথবা নিচের বক্সে <code>YYYY-MM-DD;</code> ফরম্যাটে লিখুন। ছুটি বাদ দিলে শেষ তারিখ অটোমেটিক বেড়ে কোর্সের মোট ঘণ্টা পূর্ণ হবে।
                        </li>
                    </ol>
                    <div class="modal-foot" style="padding: 16px 0 0; margin-top: 18px;">
                        <button type="button" class="btn btn-primary" wire:click="closeScheduleGuide">বুঝেছি (Close)</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
