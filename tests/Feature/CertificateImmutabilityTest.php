<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificateImmutabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_issued_certificate_can_be_edited(): void
    {
        $certificate = Certificate::factory()->issued()->create();

        $certificate->update(['study_end' => '2026-02-01']);

        $this->assertSame('2026-02-01', $certificate->fresh()->study_end->toDateString());
    }

    public function test_an_issued_certificate_can_be_deleted_by_super_admin(): void
    {
        $this->actingAs($this->createSuperAdmin());

        $certificate = Certificate::factory()->issued()->create();

        $certificate->delete();

        $this->assertSoftDeleted($certificate);
    }

    private function createSuperAdmin(): User
    {
        return User::factory()->create(['role' => 'super_admin']);
    }

    public function test_a_revoked_certificate_can_be_deleted(): void
    {
        $certificate = Certificate::factory()->revoked()->create();

        $certificate->delete();

        $this->assertSoftDeleted($certificate);
    }

    public function test_a_draft_can_still_be_edited(): void
    {
        $certificate = Certificate::factory()->create();

        $certificate->update(['study_end' => '2025-11-30']);

        $this->assertSame('2025-11-30', $certificate->fresh()->study_end->toDateString());
    }

    public function test_an_issued_certificate_can_be_updated_via_admin_and_regenerates_pdf(): void
    {
        Storage::fake('local');

        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $course = Course::factory()->create(['total_hours' => 180]);
        $instructor = Instructor::factory()->create();

        $certificate = Certificate::factory()->issued()->create([
            'course_id' => $course->id,
            'study_start' => '2025-06-01',
            'study_end' => '2025-10-31',
            'issued_on' => '2025-11-05',
            'hours_per_day' => 3,
            'days_per_week' => 3,
            'class_days' => ['Saturday', 'Monday', 'Wednesday'],
        ]);
        $certificate->instructors()->attach($instructor->id, ['position' => 1]);
        $certificate->attendances()->create([
            'year' => 2025,
            'month' => 6,
            'class_hours' => 180,
            'attendance_hours' => 175,
        ]);

        $this->actingAs($staff)
            ->put(route('admin.certificates.update', $certificate), [
                'course_id' => $course->id,
                'student_name_en' => 'Updated Student Name',
                'student_name_ja' => '更新学生',
                'student_date_of_birth' => '2002-05-10',
                'student_gender' => 'male',
                'study_start' => '2025-06-01',
                'study_end' => '2025-10-31',
                'hours_per_day' => 3,
                'days_per_week' => 3,
                'class_days' => ['Saturday', 'Monday', 'Wednesday'],
                'issued_on' => '2025-11-05',
                'instructors' => [$instructor->id],
                'attendances' => [
                    ['year' => 2025, 'month' => 6, 'class_hours' => 180, 'attendance_hours' => 178],
                ],
            ])
            ->assertRedirect(route('admin.certificates.show', $certificate));

        $fresh = $certificate->fresh();
        $this->assertSame('Updated Student Name', $fresh->student_name_en);
        $this->assertNotNull($fresh->pdf_path);
        $this->assertNotNull($fresh->pdf_sha256);
        Storage::disk('local')->assertExists($fresh->pdf_path);
    }
}
