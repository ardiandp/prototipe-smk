<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassHomeroomAssignment;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeroomAssignmentTest extends TestCase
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

    private function academicYear(string $name = '2026/2027'): AcademicYear
    {
        return AcademicYear::factory()->create([
            'name' => $name,
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'status' => 'active',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function assignmentPayload(
        Teacher $teacher,
        SchoolClass $class,
        AcademicYear $academicYear,
        array $overrides = []
    ): array {
        return array_merge([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'end_date' => null,
            'status' => 'active',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_homeroom_assignment_pages(): void
    {
        $this->get(route('homeroom-assignments.index'))->assertRedirect(route('login'));
        $this->get(route('homeroom-assignments.create'))->assertRedirect(route('login'));
    }

    public function test_teacher_and_homeroom_teacher_cannot_access_assignment_management(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create();
        $otherTeacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create();
        $otherClass = SchoolClass::factory()->create();
        $assignment = ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'status' => 'active',
        ]);

        foreach (['teacher', 'homeroom_teacher'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)->get(route('homeroom-assignments.index'))->assertForbidden();
            $this->actingAs($user)->get(route('homeroom-assignments.create'))->assertForbidden();
            $this->actingAs($user)->get(route('homeroom-assignments.show', $assignment))->assertForbidden();
            $this->actingAs($user)->get(route('homeroom-assignments.edit', $assignment))->assertForbidden();
            $this->actingAs($user)
                ->post(route('homeroom-assignments.store'), $this->assignmentPayload($otherTeacher, $otherClass, $academicYear))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('homeroom-assignments.update', $assignment), $this->assignmentPayload($teacher, $class, $academicYear))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('homeroom-assignments.destroy', $assignment))->assertForbidden();
        }

        $this->assertDatabaseHas('class_homeroom_assignments', [
            'id' => $assignment->id,
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
        ]);
        $this->assertDatabaseCount('class_homeroom_assignments', 1);
    }

    public function test_principal_and_curriculum_can_view_but_cannot_mutate_assignments(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create(['full_name' => 'Guru Wali Demo']);
        $otherTeacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $otherClass = SchoolClass::factory()->create(['name' => 'X TKJ 1']);
        $assignment = ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'status' => 'active',
        ]);

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->get(route('homeroom-assignments.index'))
                ->assertOk()
                ->assertSee('Guru Wali Demo')
                ->assertSee('X RPL 1');

            $this->actingAs($user)
                ->get(route('homeroom-assignments.show', $assignment))
                ->assertOk()
                ->assertSee('Guru Wali Demo')
                ->assertSee('X RPL 1');

            $this->actingAs($user)->get(route('homeroom-assignments.create'))->assertForbidden();
            $this->actingAs($user)->get(route('homeroom-assignments.edit', $assignment))->assertForbidden();
            $this->actingAs($user)
                ->post(route('homeroom-assignments.store'), $this->assignmentPayload($otherTeacher, $otherClass, $academicYear))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('homeroom-assignments.update', $assignment), $this->assignmentPayload($teacher, $class, $academicYear))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('homeroom-assignments.destroy', $assignment))->assertForbidden();
        }

        $this->assertDatabaseHas('class_homeroom_assignments', [
            'id' => $assignment->id,
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseCount('class_homeroom_assignments', 1);
    }

    public function test_admin_can_manage_homeroom_assignments_and_view_history(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create(['full_name' => 'Ibu Sri Wali']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload($teacher, $class, $academicYear))
            ->assertRedirect(route('homeroom-assignments.index'))
            ->assertSessionHasNoErrors();

        $assignment = ClassHomeroomAssignment::firstOrFail();

        $this->assertDatabaseHas('class_homeroom_assignments', [
            'id' => $assignment->id,
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01 00:00:00',
            'end_date' => null,
            'status' => 'active',
        ]);
        $this->assertTrue($teacher->fresh()->homeroomAssignments()->whereKey($assignment->id)->exists());
        $this->assertTrue($class->fresh()->homeroomAssignments()->whereKey($assignment->id)->exists());
        $this->assertTrue($academicYear->fresh()->homeroomAssignments()->whereKey($assignment->id)->exists());

        $this->actingAs($admin)
            ->get(route('homeroom-assignments.index'))
            ->assertOk()
            ->assertSee('Ibu Sri Wali')
            ->assertSee('X RPL 1');

        $this->actingAs($admin)
            ->get(route('homeroom-assignments.show', $assignment))
            ->assertOk()
            ->assertSee('Ibu Sri Wali')
            ->assertSee('X RPL 1')
            ->assertSee('Riwayat Penugasan Wali Kelas');

        $this->actingAs($admin)
            ->get(route('homeroom-assignments.edit', $assignment))
            ->assertOk()
            ->assertSee('Ubah Wali Kelas');

        $this->actingAs($admin)
            ->put(route('homeroom-assignments.update', $assignment), $this->assignmentPayload($teacher, $class, $academicYear, [
                'end_date' => '2026-12-31',
                'status' => 'completed',
            ]))
            ->assertRedirect(route('homeroom-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('class_homeroom_assignments', [
            'id' => $assignment->id,
            'end_date' => '2026-12-31 00:00:00',
            'status' => 'completed',
        ]);

        $this->actingAs($admin)
            ->delete(route('homeroom-assignments.destroy', $assignment))
            ->assertRedirect(route('homeroom-assignments.index'));

        $this->assertDatabaseMissing('class_homeroom_assignments', ['id' => $assignment->id]);
    }

    public function test_index_supports_search_and_filters(): void
    {
        $academicYear = $this->academicYear();
        $otherYear = AcademicYear::factory()->create(['name' => '2027/2028']);
        $teacher = Teacher::factory()->create(['full_name' => 'Pak Andi Wali', 'employee_number' => 'PEG-9001']);
        $otherTeacher = Teacher::factory()->create(['full_name' => 'Bu Rina Wali', 'employee_number' => 'PEG-9002']);
        $class = SchoolClass::factory()->create(['name' => 'XI RPL 1']);
        $otherClass = SchoolClass::factory()->create(['name' => 'XI TKJ 1']);

        ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'status' => 'active',
        ]);
        ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $otherTeacher->id,
            'class_id' => $otherClass->id,
            'academic_year_id' => $otherYear->id,
            'status' => 'completed',
            'end_date' => '2026-06-30',
        ]);

        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('homeroom-assignments.index', ['q' => 'Andi']))
            ->assertOk()
            ->assertSee('Pak Andi Wali')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->teacher_id === $teacher->id);

        $this->actingAs($admin)
            ->get(route('homeroom-assignments.index', ['q' => 'XI TKJ']))
            ->assertOk()
            ->assertSee('Bu Rina Wali')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->teacher_id === $otherTeacher->id);

        $this->actingAs($admin)
            ->get(route('homeroom-assignments.index', ['academic_year_id' => $otherYear->id]))
            ->assertOk()
            ->assertSee('Bu Rina Wali')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->academic_year_id === $otherYear->id);

        $this->actingAs($admin)
            ->get(route('homeroom-assignments.index', ['class_id' => $class->id, 'status' => 'active']))
            ->assertOk()
            ->assertSee('Pak Andi Wali')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->class_id === $class->id);

        $this->actingAs($admin)
            ->get(route('homeroom-assignments.index', ['teacher_id' => $otherTeacher->id]))
            ->assertOk()
            ->assertSee('Bu Rina Wali')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->teacher_id === $otherTeacher->id);
    }

    public function test_assignment_fields_and_foreign_keys_are_validated(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('homeroom-assignments.create'))
            ->post(route('homeroom-assignments.store'), [
                'teacher_id' => 999999,
                'class_id' => 999999,
                'academic_year_id' => 999999,
                'start_date' => '',
                'end_date' => '2026-12-31',
                'status' => 'unknown',
            ])
            ->assertRedirect(route('homeroom-assignments.create'))
            ->assertSessionHasErrors([
                'teacher_id',
                'class_id',
                'academic_year_id',
                'start_date',
                'status',
            ]);

        $this->assertDatabaseCount('class_homeroom_assignments', 0);

        $this->actingAs($admin)
            ->from(route('homeroom-assignments.create'))
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload($teacher, $class, $academicYear, [
                'start_date' => '2026-08-10',
                'end_date' => '2026-08-01',
            ]))
            ->assertRedirect(route('homeroom-assignments.create'))
            ->assertSessionHasErrors('end_date');

        $this->assertDatabaseCount('class_homeroom_assignments', 0);
    }

    public function test_inactive_teacher_or_class_cannot_receive_assignment(): void
    {
        $academicYear = $this->academicYear();
        $admin = $this->userWithRole('admin');
        $activeTeacher = Teacher::factory()->create();
        $inactiveTeacher = Teacher::factory()->inactive()->create();
        $activeClass = SchoolClass::factory()->create();
        $inactiveClass = SchoolClass::factory()->inactive()->create();

        $this->actingAs($admin)
            ->from(route('homeroom-assignments.create'))
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload(
                $inactiveTeacher,
                $activeClass,
                $academicYear
            ))
            ->assertRedirect(route('homeroom-assignments.create'))
            ->assertSessionHasErrors('teacher_id');

        $this->actingAs($admin)
            ->from(route('homeroom-assignments.create'))
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload(
                $activeTeacher,
                $inactiveClass,
                $academicYear
            ))
            ->assertRedirect(route('homeroom-assignments.create'))
            ->assertSessionHasErrors('class_id');

        $this->assertDatabaseCount('class_homeroom_assignments', 0);
    }

    public function test_overlapping_active_assignment_for_same_class_is_rejected(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create();
        $otherTeacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'end_date' => '2026-09-30',
            'status' => 'active',
        ]);

        $overlappingRanges = [
            ['start_date' => '2026-07-01', 'end_date' => '2026-09-30'],
            ['start_date' => '2026-08-01', 'end_date' => '2026-10-31'],
            ['start_date' => '2026-06-01', 'end_date' => '2026-07-01'],
            ['start_date' => '2026-09-30', 'end_date' => null],
        ];

        foreach ($overlappingRanges as $range) {
            $this->actingAs($admin)
                ->from(route('homeroom-assignments.create'))
                ->post(route('homeroom-assignments.store'), $this->assignmentPayload(
                    $otherTeacher,
                    $class,
                    $academicYear,
                    $range
                ))
                ->assertRedirect(route('homeroom-assignments.create'))
                ->assertSessionHasErrors('class_id');
        }

        $this->assertDatabaseCount('class_homeroom_assignments', 1);

        $this->actingAs($admin)
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload(
                $otherTeacher,
                $class,
                $academicYear,
                ['start_date' => '2026-10-01', 'end_date' => '2026-12-31']
            ))
            ->assertRedirect(route('homeroom-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('class_homeroom_assignments', 2);
    }

    public function test_open_ended_overlap_and_other_academic_year_are_handled(): void
    {
        $academicYear = $this->academicYear();
        $otherYear = AcademicYear::factory()->create([
            'name' => '2027/2028',
            'start_date' => '2027-07-01',
            'end_date' => '2028-06-30',
        ]);
        $teacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'end_date' => null,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->from(route('homeroom-assignments.create'))
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload(
                Teacher::factory()->create(),
                $class,
                $academicYear,
                ['start_date' => '2027-01-05', 'end_date' => '2027-06-30']
            ))
            ->assertRedirect(route('homeroom-assignments.create'))
            ->assertSessionHasErrors('class_id');

        $this->actingAs($admin)
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload(
                $teacher,
                $class,
                $otherYear,
                ['start_date' => '2027-07-01', 'end_date' => null]
            ))
            ->assertRedirect(route('homeroom-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('class_homeroom_assignments', 2);
    }

    public function test_teacher_cannot_be_active_homeroom_teacher_for_overlapping_classes(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create();
        $otherClass = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'end_date' => '2026-09-30',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->from(route('homeroom-assignments.create'))
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload(
                $teacher,
                $otherClass,
                $academicYear,
                ['start_date' => '2026-08-01', 'end_date' => '2026-12-31']
            ))
            ->assertRedirect(route('homeroom-assignments.create'))
            ->assertSessionHasErrors('teacher_id');

        $this->actingAs($admin)
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload(
                $teacher,
                $otherClass,
                $academicYear,
                ['start_date' => '2026-10-01', 'end_date' => '2026-12-31']
            ))
            ->assertRedirect(route('homeroom-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('class_homeroom_assignments', 2);
    }

    public function test_non_active_assignments_do_not_block_new_active_assignment(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        foreach (['completed', 'cancelled'] as $status) {
            ClassHomeroomAssignment::factory()->create([
                'teacher_id' => $teacher->id,
                'class_id' => $class->id,
                'academic_year_id' => $academicYear->id,
                'start_date' => '2026-07-01',
                'end_date' => '2026-09-30',
                'status' => $status,
            ]);
        }

        $this->actingAs($admin)
            ->post(route('homeroom-assignments.store'), $this->assignmentPayload(
                $teacher,
                $class,
                $academicYear,
                ['start_date' => '2026-08-01', 'end_date' => '2026-12-31']
            ))
            ->assertRedirect(route('homeroom-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('class_homeroom_assignments', 3);
    }

    public function test_updating_assignment_allows_itself_but_rejects_overlap_with_other_active_assignment(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create();
        $otherTeacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $first = ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'end_date' => '2026-09-30',
            'status' => 'active',
        ]);

        $second = ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $otherTeacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-10-01',
            'end_date' => null,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->put(route('homeroom-assignments.update', $first), $this->assignmentPayload($teacher, $class, $academicYear, [
                'start_date' => '2026-07-10',
                'end_date' => '2026-09-30',
            ]))
            ->assertRedirect(route('homeroom-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('class_homeroom_assignments', [
            'id' => $first->id,
            'start_date' => '2026-07-10 00:00:00',
        ]);

        $this->actingAs($admin)
            ->from(route('homeroom-assignments.edit', $first))
            ->put(route('homeroom-assignments.update', $first), $this->assignmentPayload($teacher, $class, $academicYear, [
                'start_date' => '2026-07-10',
                'end_date' => '2026-10-05',
            ]))
            ->assertRedirect(route('homeroom-assignments.edit', $first))
            ->assertSessionHasErrors('class_id');

        $this->assertDatabaseHas('class_homeroom_assignments', [
            'id' => $first->id,
            'end_date' => '2026-09-30 00:00:00',
        ]);
        $this->assertDatabaseHas('class_homeroom_assignments', [
            'id' => $second->id,
            'status' => 'active',
        ]);
    }

    public function test_historical_assignment_can_be_updated_when_references_became_inactive(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $assignment = ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'status' => 'active',
        ]);

        $teacher->update(['status' => 'inactive']);
        $class->update(['status' => false]);

        $this->actingAs($admin)
            ->put(route('homeroom-assignments.update', $assignment), $this->assignmentPayload($teacher, $class, $academicYear, [
                'end_date' => '2026-12-31',
                'status' => 'completed',
            ]))
            ->assertRedirect(route('homeroom-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('class_homeroom_assignments', [
            'id' => $assignment->id,
            'status' => 'completed',
        ]);

        $this->actingAs($admin)
            ->from(route('homeroom-assignments.edit', $assignment))
            ->put(route('homeroom-assignments.update', $assignment), $this->assignmentPayload($teacher, $class, $academicYear, [
                'end_date' => null,
                'status' => 'active',
            ]))
            ->assertRedirect(route('homeroom-assignments.edit', $assignment))
            ->assertSessionHasErrors(['teacher_id', 'class_id']);
    }

    public function test_create_form_shows_existing_assignment_and_overlap_warning(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create(['full_name' => 'Guru Wali Filter']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'end_date' => null,
            'status' => 'active',
        ]);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('homeroom-assignments.create', [
                'class_id' => $class->id,
                'academic_year_id' => $academicYear->id,
            ]))
            ->assertOk()
            ->assertSee('Guru Wali Filter')
            ->assertSee('X RPL 1')
            ->assertSee('Peringatan potensi overlap penugasan wali kelas')
            ->assertSee('Tambah Wali Kelas');
    }

    public function test_referenced_masters_cannot_be_deleted_while_homeroom_assignment_exists(): void
    {
        $academicYear = $this->academicYear();
        $teacher = Teacher::factory()->create();
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $assignment = ClassHomeroomAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'status' => 'active',
        ]);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('classes.index'))
            ->delete(route('classes.destroy', $class))
            ->assertRedirect(route('classes.index'))
            ->assertSessionHasErrors('class');

        $this->actingAs($admin)
            ->from(route('academic-years.index'))
            ->delete(route('academic-years.destroy', $academicYear))
            ->assertRedirect(route('academic-years.index'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('classes', ['id' => $class->id]);
        $this->assertDatabaseHas('academic_years', ['id' => $academicYear->id]);
        $this->assertDatabaseHas('class_homeroom_assignments', ['id' => $assignment->id]);
    }
}
