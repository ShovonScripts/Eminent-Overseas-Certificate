<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Admin\ActivityLogTable;
use App\Livewire\Admin\CertificateTable;
use App\Livewire\Admin\CourseTable;
use App\Livewire\Admin\InstructorTable;
use App\Livewire\Admin\VerificationLogTable;
use App\Models\AdminActivityLog;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\User;
use App\Models\VerificationLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireAdminTablesTest extends TestCase
{
    use RefreshDatabase;

    public function test_certificate_table_filters_by_search_and_status(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $draft = Certificate::factory()->create(['student_name_en' => 'Alice Draft']);
        $issued = Certificate::factory()->issued()->create(['student_name_en' => 'Bob Issued']);

        Livewire::actingAs($staff)
            ->test(CertificateTable::class)
            ->assertSee('Alice Draft')
            ->assertSee('Bob Issued')
            ->call('setStatus', 'issued')
            ->assertDontSee('Alice Draft')
            ->assertSee('Bob Issued')
            ->set('search', 'Alice')
            ->assertDontSee('Bob Issued')
            ->call('clearFilters')
            ->assertSee('Alice Draft')
            ->assertSee('Bob Issued');
    }

    public function test_verification_log_table_filters_by_result_and_search(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $certificate = Certificate::factory()->issued()->create(['student_name_en' => 'Kenji Student']);

        VerificationLog::factory()->create([
            'certificate_id' => $certificate->id,
            'code_tried' => 'VALID-CODE-1',
            'result' => 'valid',
        ]);
        VerificationLog::factory()->create([
            'certificate_id' => null,
            'code_tried' => 'MISSING-CODE-2',
            'result' => 'not_found',
        ]);

        Livewire::actingAs($staff)
            ->test(VerificationLogTable::class)
            ->assertSee('VALID-CODE-1')
            ->assertSee('MISSING-CODE-2')
            ->call('setResult', 'not_found')
            ->assertDontSee('VALID-CODE-1')
            ->assertSee('MISSING-CODE-2');
    }

    public function test_course_and_instructor_tables_filter_by_search(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        Course::factory()->create(['name_en' => 'JLPT N5 Intensive', 'level_code' => 'N5']);
        Course::factory()->create(['name_en' => 'JLPT N3 Bridge', 'level_code' => 'N3']);

        Instructor::factory()->create(['name' => 'Taro Yamada']);
        Instructor::factory()->create(['name' => 'Hanako Sato']);

        Livewire::actingAs($staff)
            ->test(CourseTable::class)
            ->set('search', 'N5')
            ->assertSee('JLPT N5 Intensive')
            ->assertDontSee('JLPT N3 Bridge');

        Livewire::actingAs($staff)
            ->test(InstructorTable::class)
            ->set('search', 'Hanako')
            ->assertSee('Hanako Sato')
            ->assertDontSee('Taro Yamada');
    }

    public function test_activity_log_table_requires_super_admin_and_opens_modal(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        $log = AdminActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'created',
            'model_type' => Certificate::class,
            'model_id' => 1,
            'new_values' => ['student_name_en' => 'Test Student'],
        ]);

        Livewire::actingAs($staff)
            ->test(ActivityLogTable::class)
            ->assertForbidden();

        Livewire::actingAs($admin)
            ->test(ActivityLogTable::class)
            ->assertSee('created')
            ->call('inspectLog', $log->id)
            ->assertSet('selectedLogId', $log->id)
            ->assertSee('Activity Event Details')
            ->assertSee('Test Student')
            ->call('closeModal')
            ->assertSet('selectedLogId', null);
    }
}
