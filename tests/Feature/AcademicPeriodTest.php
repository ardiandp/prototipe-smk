<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Semester;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicPeriodTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function userWithRole(string $roleName): User
    {
        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }

    private function periodEditor(): User
    {
        $role = Role::create([
            'name' => 'period_editor',
            'slug' => 'period_editor',
            'guard_name' => 'web',
            'description' => 'Test period editor',
        ]);

        $role->permissions()->sync(
            Permission::whereIn('name', [
                'view.academic-years',
                'update.academic-years',
                'view.semesters',
                'update.semesters',
            ])->pluck('id')
        );

        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    private function makeYear(array $attributes = []): AcademicYear
    {
        return AcademicYear::factory()->create(array_merge([
            'name' => '2025/2026',
            'start_date' => '2025-07-01',
            'end_date' => '2026-06-30',
            'status' => 'draft',
        ], $attributes));
    }

    private function makeSemester(AcademicYear $academicYear, array $attributes = []): Semester
    {
        return Semester::factory()->create(array_merge([
            'academic_year_id' => $academicYear->id,
            'name' => 'Ganjil',
            'start_date' => '2025-07-01',
            'end_date' => '2025-12-31',
            'status' => 'draft',
        ], $attributes));
    }

    public function test_guest_is_redirected_from_period_pages(): void
    {
        $this->get(route('academic-years.index'))->assertRedirect(route('login'));
        $this->get(route('semesters.index'))->assertRedirect(route('login'));
    }

    public function test_teacher_cannot_access_period_management(): void
    {
        $year = $this->makeYear();
        $semester = $this->makeSemester($year);
        $teacher = $this->userWithRole('teacher');

        $this->actingAs($teacher)->get(route('academic-years.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('academic-years.create'))->assertForbidden();
        $this->actingAs($teacher)->get(route('academic-years.edit', $year))->assertForbidden();
        $this->actingAs($teacher)->get(route('semesters.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('semesters.create'))->assertForbidden();
        $this->actingAs($teacher)->get(route('semesters.edit', $semester))->assertForbidden();
        $this->actingAs($teacher)->post(route('semesters.store'), [])->assertForbidden();
    }

    public function test_principal_can_view_periods_but_cannot_mutate_them(): void
    {
        $year = $this->makeYear(['name' => '2025/2026']);
        $this->makeSemester($year);
        $principal = $this->userWithRole('principal');

        $this->actingAs($principal)
            ->get(route('academic-years.index'))
            ->assertOk()
            ->assertSee('2025/2026');

        $this->actingAs($principal)->get(route('semesters.index'))->assertOk();
        $this->actingAs($principal)->get(route('academic-years.create'))->assertForbidden();
        $this->actingAs($principal)->get(route('semesters.create'))->assertForbidden();

        $this->actingAs($principal)
            ->put(route('academic-years.update', $year), [
                'name' => $year->name,
                'start_date' => '2025-07-01',
                'end_date' => '2026-06-30',
                'status' => 'draft',
            ])
            ->assertForbidden();

        $this->actingAs($principal)->delete(route('academic-years.destroy', $year))->assertForbidden();
    }

    public function test_admin_can_create_an_academic_year(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->post(route('academic-years.store'), [
            'name' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'status' => 'draft',
        ]);

        $response->assertRedirect(route('academic-years.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('academic_years', [
            'name' => '2026/2027',
            'status' => 'draft',
        ]);
    }

    public function test_invalid_academic_year_date_range_is_rejected(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('academic-years.create'))
            ->post(route('academic-years.store'), [
                'name' => '2026/2027',
                'start_date' => '2027-01-01',
                'end_date' => '2026-07-01',
                'status' => 'draft',
            ]);

        $response->assertRedirect(route('academic-years.create'));
        $response->assertSessionHasErrors('end_date');
        $this->assertDatabaseMissing('academic_years', ['name' => '2026/2027']);
    }

    public function test_duplicate_academic_year_name_is_rejected(): void
    {
        $this->makeYear(['name' => '2025/2026']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('academic-years.create'))
            ->post(route('academic-years.store'), [
                'name' => '2025/2026',
                'start_date' => '2024-07-01',
                'end_date' => '2025-06-30',
                'status' => 'draft',
            ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_overlapping_academic_year_range_is_rejected(): void
    {
        $this->makeYear([
            'name' => '2025/2026',
            'start_date' => '2025-07-01',
            'end_date' => '2026-06-30',
        ]);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('academic-years.create'))
            ->post(route('academic-years.store'), [
                'name' => '2026/2027',
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-31',
                'status' => 'draft',
            ]);

        $response->assertSessionHasErrors('start_date');
    }

    public function test_only_one_academic_year_can_be_active(): void
    {
        $previous = $this->makeYear([
            'name' => '2025/2026',
            'status' => 'active',
        ]);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->post(route('academic-years.store'), [
            'name' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'status' => 'active',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertSame('draft', $previous->fresh()->status);
        $this->assertDatabaseHas('academic_years', [
            'name' => '2026/2027',
            'status' => 'active',
        ]);
    }

    public function test_closed_academic_year_cannot_be_edited_without_special_permission(): void
    {
        $year = $this->makeYear(['status' => 'closed']);
        $editor = $this->periodEditor();

        $payload = [
            'name' => $year->name,
            'start_date' => '2025-07-01',
            'end_date' => '2026-06-30',
            'status' => 'closed',
        ];

        $this->actingAs($editor)
            ->put(route('academic-years.update', $year), $payload)
            ->assertForbidden();

        $this->actingAs($this->userWithRole('admin'))
            ->put(route('academic-years.update', $year), $payload)
            ->assertRedirect(route('academic-years.index'));
    }

    public function test_closed_academic_year_cannot_be_deleted(): void
    {
        $year = $this->makeYear(['status' => 'closed']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->delete(route('academic-years.destroy', $year));

        $response->assertSessionHasErrors('status');
        $this->assertDatabaseHas('academic_years', ['id' => $year->id]);
    }

    public function test_academic_year_with_semesters_cannot_be_deleted(): void
    {
        $year = $this->makeYear();
        $this->makeSemester($year);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->delete(route('academic-years.destroy', $year));

        $response->assertSessionHasErrors('status');
        $this->assertDatabaseHas('academic_years', ['id' => $year->id]);
    }

    public function test_admin_can_create_a_semester_inside_the_active_year(): void
    {
        $year = $this->makeYear(['status' => 'active']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->post(route('semesters.store'), [
            'academic_year_id' => $year->id,
            'name' => 'Ganjil',
            'start_date' => '2025-07-01',
            'end_date' => '2025-12-31',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('semesters.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('semesters', [
            'academic_year_id' => $year->id,
            'name' => 'Ganjil',
            'status' => 'active',
        ]);
    }

    public function test_semester_dates_must_stay_inside_the_academic_year(): void
    {
        $year = $this->makeYear(['status' => 'active']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('semesters.create'))
            ->post(route('semesters.store'), [
                'academic_year_id' => $year->id,
                'name' => 'Ganjil',
                'start_date' => '2025-07-01',
                'end_date' => '2026-07-15',
                'status' => 'draft',
            ]);

        $response->assertRedirect(route('semesters.create'));
        $response->assertSessionHasErrors('start_date');
        $this->assertDatabaseMissing('semesters', [
            'academic_year_id' => $year->id,
            'name' => 'Ganjil',
        ]);
    }

    public function test_semester_name_is_unique_per_academic_year(): void
    {
        $year = $this->makeYear(['status' => 'active']);
        $this->makeSemester($year, ['name' => 'Ganjil']);
        $otherYear = $this->makeYear([
            'name' => '2024/2025',
            'start_date' => '2024-07-01',
            'end_date' => '2025-06-30',
        ]);
        $admin = $this->userWithRole('admin');

        $duplicate = $this->actingAs($admin)
            ->from(route('semesters.create'))
            ->post(route('semesters.store'), [
                'academic_year_id' => $year->id,
                'name' => 'Ganjil',
                'start_date' => '2025-07-01',
                'end_date' => '2025-12-31',
                'status' => 'draft',
            ]);

        $duplicate->assertSessionHasErrors('name');

        $this->actingAs($admin)->post(route('semesters.store'), [
            'academic_year_id' => $otherYear->id,
            'name' => 'Ganjil',
            'start_date' => '2024-07-01',
            'end_date' => '2024-12-31',
            'status' => 'draft',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('semesters', [
            'academic_year_id' => $otherYear->id,
            'name' => 'Ganjil',
        ]);
    }

    public function test_active_semester_requires_an_active_academic_year(): void
    {
        $year = $this->makeYear(['status' => 'draft']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('semesters.create'))
            ->post(route('semesters.store'), [
                'academic_year_id' => $year->id,
                'name' => 'Ganjil',
                'start_date' => '2025-07-01',
                'end_date' => '2025-12-31',
                'status' => 'active',
            ]);

        $response->assertSessionHasErrors('status');
        $this->assertDatabaseMissing('semesters', [
            'academic_year_id' => $year->id,
            'name' => 'Ganjil',
        ]);
    }

    public function test_only_one_semester_can_be_active_per_academic_year(): void
    {
        $year = $this->makeYear(['status' => 'active']);
        $ganjil = $this->makeSemester($year, ['name' => 'Ganjil', 'status' => 'active']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->post(route('semesters.store'), [
            'academic_year_id' => $year->id,
            'name' => 'Genap',
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
            'status' => 'active',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertSame('draft', $ganjil->fresh()->status);
        $this->assertDatabaseHas('semesters', [
            'academic_year_id' => $year->id,
            'name' => 'Genap',
            'status' => 'active',
        ]);
    }

    public function test_closed_semester_cannot_be_edited_without_special_permission(): void
    {
        $year = $this->makeYear(['status' => 'active']);
        $semester = $this->makeSemester($year, ['status' => 'closed']);
        $editor = $this->periodEditor();

        $payload = [
            'academic_year_id' => $year->id,
            'name' => 'Ganjil Revisi',
            'start_date' => '2025-07-01',
            'end_date' => '2025-12-31',
            'status' => 'closed',
        ];

        $this->actingAs($editor)
            ->put(route('semesters.update', $semester), $payload)
            ->assertForbidden();

        $this->actingAs($this->userWithRole('admin'))
            ->put(route('semesters.update', $semester), $payload)
            ->assertRedirect(route('semesters.index'));

        $this->assertDatabaseHas('semesters', [
            'id' => $semester->id,
            'name' => 'Ganjil Revisi',
        ]);
    }
}
