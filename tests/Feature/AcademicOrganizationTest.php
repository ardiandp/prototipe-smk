<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Competency;
use App\Models\Department;
use App\Models\EducationLevel;
use App\Models\SchoolClass;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AcademicOrganizationTest extends TestCase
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

    /** @param array<string, mixed> $overrides */
    private function departmentPayload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'TI',
            'name' => 'Teknologi Informasi',
            'description' => 'Bidang teknologi informasi.',
            'status' => '1',
        ], $overrides);
    }

    /** @param array<string, mixed> $overrides */
    private function competencyPayload(int $departmentId, array $overrides = []): array
    {
        return array_merge([
            'department_id' => $departmentId,
            'code' => 'RPL',
            'name' => 'Rekayasa Perangkat Lunak',
            'description' => 'Pengembangan perangkat lunak.',
            'status' => '1',
        ], $overrides);
    }

    /** @param array<string, mixed> $overrides */
    private function levelPayload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'X',
            'name' => 'Kelas X',
            'sort_order' => 1,
        ], $overrides);
    }

    /** @param array<string, mixed> $overrides */
    private function classPayload(int $competencyId, int $levelId, array $overrides = []): array
    {
        return array_merge([
            'competency_id' => $competencyId,
            'education_level_id' => $levelId,
            'name' => 'X RPL 1',
            'capacity' => '32',
            'status' => '1',
        ], $overrides);
    }

    /** @param array<string, mixed> $overrides */
    private function classroomPayload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'R-101',
            'name' => 'Ruang Kelas 101',
            'room_type' => 'classroom',
            'capacity' => '32',
            'location' => 'Gedung A Lantai 1',
            'status' => '1',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_academic_structure_pages(): void
    {
        $this->get(route('departments.index'))->assertRedirect(route('login'));
        $this->get(route('competencies.index'))->assertRedirect(route('login'));
        $this->get(route('education-levels.index'))->assertRedirect(route('login'));
        $this->get(route('classes.index'))->assertRedirect(route('login'));
        $this->get(route('classrooms.index'))->assertRedirect(route('login'));
    }

    public function test_teacher_role_cannot_access_academic_structure_pages(): void
    {
        $department = Department::factory()->create();
        $competency = Competency::factory()->for($department)->create();
        $level = EducationLevel::factory()->create();
        $class = SchoolClass::factory()->create([
            'competency_id' => $competency->id,
            'education_level_id' => $level->id,
        ]);
        $classroom = Classroom::factory()->create();
        $teacher = $this->userWithRole('teacher');

        foreach (['departments.index', 'competencies.index', 'education-levels.index', 'classes.index', 'classrooms.index'] as $routeName) {
            $this->actingAs($teacher)->get(route($routeName))->assertForbidden();
        }

        foreach (['departments.create', 'competencies.create', 'education-levels.create', 'classes.create', 'classrooms.create'] as $routeName) {
            $this->actingAs($teacher)->get(route($routeName))->assertForbidden();
        }

        $this->actingAs($teacher)->get(route('classes.show', $class))->assertForbidden();
        $this->actingAs($teacher)->post(route('departments.store'), $this->departmentPayload())->assertForbidden();
        $this->actingAs($teacher)->put(route('competencies.update', $competency), $this->competencyPayload($department->id))->assertForbidden();
        $this->actingAs($teacher)->delete(route('education-levels.destroy', $level))->assertForbidden();
        $this->actingAs($teacher)->patch(route('classes.deactivate', $class))->assertForbidden();
        $this->actingAs($teacher)->patch(route('classrooms.deactivate', $classroom))->assertForbidden();

        $this->assertDatabaseMissing('departments', ['code' => 'TI']);
        $this->assertDatabaseHas('competencies', ['id' => $competency->id]);
        $this->assertDatabaseHas('education_levels', ['id' => $level->id]);
        $this->assertDatabaseHas('classes', ['id' => $class->id, 'status' => 1]);
        $this->assertDatabaseHas('classrooms', ['id' => $classroom->id, 'status' => 1]);
    }

    public function test_principal_can_view_academic_structure_but_cannot_mutate(): void
    {
        $department = Department::factory()->create();
        $competency = Competency::factory()->for($department)->create();
        $level = EducationLevel::factory()->create();
        $class = SchoolClass::factory()->create([
            'competency_id' => $competency->id,
            'education_level_id' => $level->id,
        ]);
        $classroom = Classroom::factory()->create();
        $principal = $this->userWithRole('principal');

        $this->actingAs($principal)->get(route('departments.index'))->assertOk();
        $this->actingAs($principal)->get(route('competencies.index'))->assertOk();
        $this->actingAs($principal)->get(route('education-levels.index'))->assertOk();
        $this->actingAs($principal)->get(route('classes.index'))->assertOk();
        $this->actingAs($principal)->get(route('classrooms.index'))->assertOk();

        $this->actingAs($principal)->get(route('departments.create'))->assertForbidden();
        $this->actingAs($principal)->post(route('departments.store'), $this->departmentPayload())->assertForbidden();
        $this->actingAs($principal)->get(route('competencies.edit', $competency))->assertForbidden();
        $this->actingAs($principal)->put(route('education-levels.update', $level), $this->levelPayload())->assertForbidden();
        $this->actingAs($principal)->delete(route('classes.destroy', $class))->assertForbidden();
        $this->actingAs($principal)->patch(route('classrooms.deactivate', $classroom))->assertForbidden();

        $this->assertDatabaseMissing('departments', ['code' => 'TI']);
        $this->assertDatabaseHas('classes', ['id' => $class->id]);
        $this->assertDatabaseHas('classrooms', ['id' => $classroom->id, 'status' => 1]);
    }

    public function test_admin_can_manage_departments(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('departments.store'), $this->departmentPayload())
            ->assertRedirect(route('departments.index'))
            ->assertSessionHasNoErrors();

        $department = Department::where('code', 'TI')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('departments.update', $department), $this->departmentPayload([
                'name' => 'Teknologi Informasi dan Komunikasi',
                'status' => '0',
            ]))
            ->assertRedirect(route('departments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'Teknologi Informasi dan Komunikasi',
            'status' => 0,
        ]);

        $this->actingAs($admin)
            ->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    public function test_admin_can_manage_competencies(): void
    {
        $admin = $this->userWithRole('admin');
        $department = Department::factory()->create();

        $this->actingAs($admin)
            ->post(route('competencies.store'), $this->competencyPayload($department->id))
            ->assertRedirect(route('competencies.index'))
            ->assertSessionHasNoErrors();

        $competency = Competency::where('code', 'RPL')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('competencies.update', $competency), $this->competencyPayload($department->id, [
                'name' => 'Rekayasa Perangkat Lunak dan Gim',
            ]))
            ->assertRedirect(route('competencies.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('competencies', [
            'id' => $competency->id,
            'name' => 'Rekayasa Perangkat Lunak dan Gim',
        ]);

        $this->actingAs($admin)
            ->patch(route('competencies.deactivate', $competency))
            ->assertRedirect(route('competencies.index'));

        $this->assertDatabaseHas('competencies', ['id' => $competency->id, 'status' => 0]);

        $this->actingAs($admin)
            ->delete(route('competencies.destroy', $competency))
            ->assertRedirect(route('competencies.index'));

        $this->assertDatabaseMissing('competencies', ['id' => $competency->id]);
    }

    public function test_admin_can_manage_education_levels(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('education-levels.store'), $this->levelPayload())
            ->assertRedirect(route('education-levels.index'))
            ->assertSessionHasNoErrors();

        $level = EducationLevel::where('code', 'X')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('education-levels.update', $level), $this->levelPayload([
                'name' => 'Kelas Sepuluh',
                'sort_order' => 2,
            ]))
            ->assertRedirect(route('education-levels.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('education_levels', [
            'id' => $level->id,
            'name' => 'Kelas Sepuluh',
            'sort_order' => 2,
        ]);

        $this->actingAs($admin)
            ->delete(route('education-levels.destroy', $level))
            ->assertRedirect(route('education-levels.index'));

        $this->assertDatabaseMissing('education_levels', ['id' => $level->id]);
    }

    public function test_admin_can_manage_classes(): void
    {
        $admin = $this->userWithRole('admin');
        $competency = Competency::factory()->create();
        $level = EducationLevel::factory()->create();

        $this->actingAs($admin)
            ->post(route('classes.store'), $this->classPayload($competency->id, $level->id))
            ->assertRedirect(route('classes.index'))
            ->assertSessionHasNoErrors();

        $class = SchoolClass::where('name', 'X RPL 1')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('classes.show', $class))
            ->assertOk()
            ->assertSee('X RPL 1');

        $this->actingAs($admin)
            ->put(route('classes.update', $class), $this->classPayload($competency->id, $level->id, [
                'name' => 'X RPL 2',
                'capacity' => '30',
            ]))
            ->assertRedirect(route('classes.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('classes', [
            'id' => $class->id,
            'name' => 'X RPL 2',
            'capacity' => 30,
        ]);

        $this->actingAs($admin)
            ->patch(route('classes.deactivate', $class))
            ->assertRedirect(route('classes.index'));

        $this->assertDatabaseHas('classes', ['id' => $class->id, 'status' => 0]);

        $this->actingAs($admin)
            ->delete(route('classes.destroy', $class))
            ->assertRedirect(route('classes.index'));

        $this->assertDatabaseMissing('classes', ['id' => $class->id]);
    }

    public function test_admin_can_manage_classrooms(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('classrooms.store'), $this->classroomPayload())
            ->assertRedirect(route('classrooms.index'))
            ->assertSessionHasNoErrors();

        $classroom = Classroom::where('code', 'R-101')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('classrooms.update', $classroom), $this->classroomPayload([
                'name' => 'Laboratorium Komputer 1',
                'room_type' => 'lab',
                'capacity' => '30',
            ]))
            ->assertRedirect(route('classrooms.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('classrooms', [
            'id' => $classroom->id,
            'name' => 'Laboratorium Komputer 1',
            'room_type' => 'lab',
            'capacity' => 30,
        ]);

        $this->actingAs($admin)
            ->patch(route('classrooms.deactivate', $classroom))
            ->assertRedirect(route('classrooms.index'));

        $this->assertDatabaseHas('classrooms', ['id' => $classroom->id, 'status' => 0]);

        $this->actingAs($admin)
            ->delete(route('classrooms.destroy', $classroom))
            ->assertRedirect(route('classrooms.index'));

        $this->assertDatabaseMissing('classrooms', ['id' => $classroom->id]);
    }

    public function test_foreign_keys_and_payloads_are_validated(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('competencies.create'))
            ->post(route('competencies.store'), $this->competencyPayload(999999))
            ->assertRedirect(route('competencies.create'))
            ->assertSessionHasErrors('department_id');

        $this->actingAs($admin)
            ->from(route('classes.create'))
            ->post(route('classes.store'), $this->classPayload(999999, 999999, [
                'name' => '',
                'capacity' => '0',
                'status' => '9',
            ]))
            ->assertRedirect(route('classes.create'))
            ->assertSessionHasErrors(['competency_id', 'education_level_id', 'name', 'capacity', 'status']);

        $this->actingAs($admin)
            ->from(route('classrooms.create'))
            ->post(route('classrooms.store'), $this->classroomPayload([
                'code' => '',
                'name' => '',
                'room_type' => 'gudang',
                'capacity' => '0',
                'status' => '9',
            ]))
            ->assertRedirect(route('classrooms.create'))
            ->assertSessionHasErrors(['code', 'name', 'room_type', 'capacity', 'status']);
    }

    public function test_duplicate_codes_and_class_combination_are_rejected(): void
    {
        $admin = $this->userWithRole('admin');
        $department = Department::factory()->create(['code' => 'TI']);
        $competency = Competency::factory()->create(['code' => 'RPL', 'department_id' => $department->id]);
        $level = EducationLevel::factory()->create(['code' => 'X']);
        SchoolClass::factory()->create([
            'competency_id' => $competency->id,
            'education_level_id' => $level->id,
            'name' => 'X RPL 1',
        ]);
        Classroom::factory()->create(['code' => 'R-101']);

        $this->actingAs($admin)
            ->from(route('departments.create'))
            ->post(route('departments.store'), $this->departmentPayload())
            ->assertSessionHasErrors('code');

        $this->actingAs($admin)
            ->from(route('competencies.create'))
            ->post(route('competencies.store'), $this->competencyPayload($department->id))
            ->assertSessionHasErrors('code');

        $this->actingAs($admin)
            ->from(route('education-levels.create'))
            ->post(route('education-levels.store'), $this->levelPayload())
            ->assertSessionHasErrors('code');

        $this->actingAs($admin)
            ->from(route('classes.create'))
            ->post(route('classes.store'), $this->classPayload($competency->id, $level->id))
            ->assertSessionHasErrors('name');

        $this->actingAs($admin)
            ->from(route('classrooms.create'))
            ->post(route('classrooms.store'), $this->classroomPayload())
            ->assertSessionHasErrors('code');
    }

    public function test_referenced_master_cannot_be_hard_deleted_through_ui(): void
    {
        $admin = $this->userWithRole('admin');
        $department = Department::factory()->create();
        $competency = Competency::factory()->for($department)->create();
        $level = EducationLevel::factory()->create();
        $class = SchoolClass::factory()->create([
            'competency_id' => $competency->id,
            'education_level_id' => $level->id,
        ]);
        $classroom = Classroom::factory()->create();

        $periodSlotId = DB::table('period_slots')->insertGetId([
            'period_number' => 1,
            'name' => 'Jam ke-1',
            'start_time' => '07:00:00',
            'end_time' => '07:45:00',
            'slot_type' => 'lesson',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('schedule_occurrences')->insert([
            'class_id' => $class->id,
            'teacher_id' => null,
            'classroom_id' => $classroom->id,
            'period_slot_id' => $periodSlotId,
            'day_of_week' => 'Senin',
            'hour_start' => 1,
            'hour_end' => 1,
            'student_capacity' => 30,
            'status' => 'draft',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->from(route('departments.index'))
            ->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'))
            ->assertSessionHasErrors('department');

        $this->actingAs($admin)
            ->from(route('competencies.index'))
            ->delete(route('competencies.destroy', $competency))
            ->assertRedirect(route('competencies.index'))
            ->assertSessionHasErrors('competency');

        $this->actingAs($admin)
            ->from(route('education-levels.index'))
            ->delete(route('education-levels.destroy', $level))
            ->assertRedirect(route('education-levels.index'))
            ->assertSessionHasErrors('education_level');

        $this->actingAs($admin)
            ->from(route('classes.index'))
            ->delete(route('classes.destroy', $class))
            ->assertRedirect(route('classes.index'))
            ->assertSessionHasErrors('class');

        $this->actingAs($admin)
            ->from(route('classrooms.index'))
            ->delete(route('classrooms.destroy', $classroom))
            ->assertRedirect(route('classrooms.index'))
            ->assertSessionHasErrors('classroom');

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
        $this->assertDatabaseHas('competencies', ['id' => $competency->id]);
        $this->assertDatabaseHas('education_levels', ['id' => $level->id]);
        $this->assertDatabaseHas('classes', ['id' => $class->id]);
        $this->assertDatabaseHas('classrooms', ['id' => $classroom->id]);
    }

    public function test_referenced_master_can_be_deactivated_instead_of_deleted(): void
    {
        $admin = $this->userWithRole('admin');
        $department = Department::factory()->create(['status' => true]);
        Competency::factory()->for($department)->create();

        $this->actingAs($admin)
            ->patch(route('departments.deactivate', $department))
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'status' => 0]);
    }
}
