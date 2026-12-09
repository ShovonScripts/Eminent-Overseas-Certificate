<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\CertificateForm;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireCertificateFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_certificate_form_recalculates_end_date_and_monthly_rows_live(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $course = Course::factory()->create([
            'total_hours' => 180,
            'default_hours_per_day' => 3,
            'default_days_per_week' => 5,
        ]);
        $instructors = Instructor::factory()->count(2)->create();

        Livewire::actingAs($staff)
            ->test(CertificateForm::class, [
                'certificate' => new Certificate([
                    'hours_per_day' => 3,
                    'class_days' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday'],
                ]),
                'courses' => Course::all(),
                'instructors' => $instructors,
            ])
            ->set('course_id', (string) $course->id)
            ->set('study_start', '2026-01-03')
            ->assertNotSet('study_end', '')
            ->assertCount('rows', 3)
            ->call('setRate', 90)
            ->assertSet('attendanceRate', 90)
            ->call('toggleHoliday', '2026-01-10')
            ->assertSee('2026-01-10')
            ->set('instructor_1', (string) $instructors[0]->id)
            ->set('instructor_2', (string) $instructors[0]->id)
            ->assertSee('Primary and secondary instructors must be different people.')
            ->set('instructor_2', (string) $instructors[1]->id)
            ->assertDontSee('Primary and secondary instructors must be different people.')
            ->call('openScheduleGuide')
            ->assertSet('showScheduleGuide', true)
            ->assertSee('Study Period &amp; Schedule — ব্যবহারের নির্দেশনা', false)
            ->call('closeScheduleGuide')
            ->assertSet('showScheduleGuide', false);
    }
}
