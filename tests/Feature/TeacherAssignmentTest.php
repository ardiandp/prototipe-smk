<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherAssignmentTest extends TestCase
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

    private function semester(AcademicYear $academicYear, string $name = 'Ganjil'): Semester
    {
        return Semester::factory()->create([
            'academic_year_id' => $academicYear->id,
            'name' => $name,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
            'status' => 'active',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function assignmentPayload(
        Teacher $teacher,
        Subject $subject,
        SchoolClass $class,
        AcademicYear $academicYear,
        Semester $semester,
        array $overrides = []
    ): array {
        return array_merge([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_teacher_assignment_pages(): void
    {
        $this->get(route('teacher-assignments.index'))->assertRedirect(route('login'));
        $this->get(route('teacher-assignments.create'))->assertRedirect(route('login'));
    }

    public function test_teacher_and_homeroom_teacher_cannot_access_assignment_management(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create();
        $otherTeacher = Teacher::factory()->create();
        $subject = Subject::factory()->create();
        $class = SchoolClass::factory()->create();
        $assignment = TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);

        foreach (['teacher', 'homeroom_teacher'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)->get(route('teacher-assignments.index'))->assertForbidden();
            $this->actingAs($user)->get(route('teacher-assignments.create'))->assertForbidden();
            $this->actingAs($user)->get(route('teacher-assignments.show', $assignment))->assertForbidden();
            $this->actingAs($user)->get(route('teacher-assignments.edit', $assignment))->assertForbidden();
            $this->actingAs($user)
                ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                    $otherTeacher,
                    $subject,
                    $class,
                    $academicYear,
                    $semester
                ))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('teacher-assignments.update', $assignment), $this->assignmentPayload(
                    $teacher,
                    $subject,
                    $class,
                    $academicYear,
                    $semester
                ))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('teacher-assignments.destroy', $assignment))->assertForbidden();
        }

        $this->assertDatabaseHas('teacher_assignments', [
            'id' => $assignment->id,
            'teacher_id' => $teacher->id,
            'allocated_hours' => 4,
        ]);
        $this->assertDatabaseCount('teacher_assignments', 1);
    }

    public function test_principal_and_curriculum_can_view_but_cannot_mutate_assignments(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create(['full_name' => 'Guru Penugasan Demo']);
        $otherTeacher = Teacher::factory()->create();
        $subject = Subject::factory()->create(['name' => 'Matematika Wajib']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $assignment = TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->get(route('teacher-assignments.index'))
                ->assertOk()
                ->assertSee('Guru Penugasan Demo')
                ->assertSee('Matematika Wajib')
                ->assertSee('X RPL 1');

            $this->actingAs($user)
                ->get(route('teacher-assignments.show', $assignment))
                ->assertOk()
                ->assertSee('Guru Penugasan Demo')
                ->assertSee('Matematika Wajib');

            $this->actingAs($user)->get(route('teacher-assignments.create'))->assertForbidden();
            $this->actingAs($user)->get(route('teacher-assignments.edit', $assignment))->assertForbidden();
            $this->actingAs($user)
                ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                    $otherTeacher,
                    $subject,
                    $class,
                    $academicYear,
                    $semester
                ))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('teacher-assignments.update', $assignment), $this->assignmentPayload(
                    $teacher,
                    $subject,
                    $class,
                    $academicYear,
                    $semester,
                    ['allocated_hours' => 5]
                ))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('teacher-assignments.destroy', $assignment))->assertForbidden();
        }

        $this->assertDatabaseHas('teacher_assignments', [
            'id' => $assignment->id,
            'teacher_id' => $teacher->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);
        $this->assertDatabaseCount('teacher_assignments', 1);
    }

    public function test_admin_can_manage_teacher_assignments_and_view_workload(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create(['full_name' => 'Ibu Dewi Pengajar']);
        $subject = Subject::factory()->create(['code' => 'MTK', 'name' => 'Matematika']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                $teacher,
                $subject,
                $class,
                $academicYear,
                $semester
            ))
            ->assertRedirect(route('teacher-assignments.index'))
            ->assertSessionHasNoErrors();

        $assignment = TeacherAssignment::firstOrFail();

        $this->assertDatabaseHas('teacher_assignments', [
            'id' => $assignment->id,
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);
        $this->assertTrue($teacher->fresh()->teacherAssignments()->whereKey($assignment->id)->exists());
        $this->assertTrue($subject->fresh()->teacherAssignments()->whereKey($assignment->id)->exists());
        $this->assertTrue($class->fresh()->teacherAssignments()->whereKey($assignment->id)->exists());
        $this->assertTrue($academicYear->fresh()->teacherAssignments()->whereKey($assignment->id)->exists());
        $this->assertTrue($semester->fresh()->teacherAssignments()->whereKey($assignment->id)->exists());

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index'))
            ->assertOk()
            ->assertSee('Ibu Dewi Pengajar')
            ->assertSee('Matematika')
            ->assertSee('X RPL 1')
            ->assertSee('Ringkasan Beban Mengajar Guru (Aktif)')
            ->assertViewHas('workloadSummary', function ($summary) use ($teacher): bool {
                $row = $summary->first(fn (array $row): bool => $row['teacher']?->id === $teacher->id);

                return $row !== null
                    && $row['assignments_count'] === 1
                    && $row['total_hours'] === 4;
            });

        $this->actingAs($admin)
            ->get(route('teacher-assignments.show', $assignment))
            ->assertOk()
            ->assertSee('Ibu Dewi Pengajar')
            ->assertSee('Matematika')
            ->assertSee('4 jam');

        $this->actingAs($admin)
            ->get(route('teacher-assignments.edit', $assignment))
            ->assertOk()
            ->assertSee('Ubah Penugasan Guru');

        $this->actingAs($admin)
            ->put(route('teacher-assignments.update', $assignment), $this->assignmentPayload(
                $teacher,
                $subject,
                $class,
                $academicYear,
                $semester,
                ['allocated_hours' => 3, 'status' => 'inactive']
            ))
            ->assertRedirect(route('teacher-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('teacher_assignments', [
            'id' => $assignment->id,
            'allocated_hours' => 3,
            'status' => 'inactive',
        ]);

        $this->actingAs($admin)
            ->get(route('teachers.show', $teacher))
            ->assertOk()
            ->assertSee('Ringkasan Penugasan')
            ->assertSee('Matematika');

        $this->actingAs($admin)
            ->delete(route('teacher-assignments.destroy', $assignment))
            ->assertRedirect(route('teacher-assignments.index'));

        $this->assertDatabaseMissing('teacher_assignments', ['id' => $assignment->id]);
    }

    public function test_index_supports_search_and_filters(): void
    {
        $academicYear = $this->academicYear();
        $otherYear = AcademicYear::factory()->create([
            'name' => '2027/2028',
            'start_date' => '2027-07-01',
            'end_date' => '2028-06-30',
            'status' => 'draft',
        ]);
        $semester = $this->semester($academicYear, 'Ganjil');
        $otherSemester = $this->semester($otherYear, 'Ganjil');

        $teacher = Teacher::factory()->create(['full_name' => 'Pak Andi Pengajar', 'employee_number' => 'PEG-9001']);
        $otherTeacher = Teacher::factory()->create(['full_name' => 'Bu Rina Pengajar', 'employee_number' => 'PEG-9002']);
        $subject = Subject::factory()->create(['code' => 'MTK', 'name' => 'Matematika']);
        $otherSubject = Subject::factory()->create(['code' => 'BIND', 'name' => 'Bahasa Indonesia']);
        $class = SchoolClass::factory()->create(['name' => 'XI RPL 1']);
        $otherClass = SchoolClass::factory()->create(['name' => 'XI TKJ 1']);

        TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'status' => 'active',
        ]);
        TeacherAssignment::factory()->create([
            'teacher_id' => $otherTeacher->id,
            'subject_id' => $otherSubject->id,
            'class_id' => $otherClass->id,
            'academic_year_id' => $otherYear->id,
            'semester_id' => $otherSemester->id,
            'status' => 'inactive',
        ]);

        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index', ['q' => 'Andi']))
            ->assertOk()
            ->assertSee('Pak Andi Pengajar')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->teacher_id === $teacher->id);

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index', ['q' => 'XI TKJ']))
            ->assertOk()
            ->assertSee('Bu Rina Pengajar')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->teacher_id === $otherTeacher->id);

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index', ['academic_year_id' => $otherYear->id]))
            ->assertOk()
            ->assertSee('Bu Rina Pengajar')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->academic_year_id === $otherYear->id);

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index', [
                'class_id' => $class->id,
                'subject_id' => $subject->id,
                'teacher_id' => $teacher->id,
            ]))
            ->assertOk()
            ->assertSee('Pak Andi Pengajar')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->subject_id === $subject->id);

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index', ['semester_id' => $semester->id, 'status' => 'active']))
            ->assertOk()
            ->assertSee('Pak Andi Pengajar')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->semester_id === $semester->id);

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Bu Rina Pengajar')
            ->assertViewHas('assignments', fn ($assignments) => $assignments->count() === 1
                && $assignments->first()->status === 'inactive');
    }

    public function test_assignment_fields_and_foreign_keys_are_validated(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create();
        $subject = Subject::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('teacher-assignments.create'))
            ->post(route('teacher-assignments.store'), [
                'teacher_id' => 999999,
                'subject_id' => 999999,
                'class_id' => 999999,
                'academic_year_id' => 999999,
                'semester_id' => 999999,
                'allocated_hours' => 0,
                'status' => 'unknown',
            ])
            ->assertRedirect(route('teacher-assignments.create'))
            ->assertSessionHasErrors([
                'teacher_id',
                'subject_id',
                'class_id',
                'academic_year_id',
                'semester_id',
                'allocated_hours',
                'status',
            ]);

        $this->assertDatabaseCount('teacher_assignments', 0);

        $this->actingAs($admin)
            ->from(route('teacher-assignments.create'))
            ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                $teacher,
                $subject,
                $class,
                $academicYear,
                $semester,
                ['allocated_hours' => 41]
            ))
            ->assertRedirect(route('teacher-assignments.create'))
            ->assertSessionHasErrors('allocated_hours');

        $this->assertDatabaseCount('teacher_assignments', 0);
    }

    public function test_semester_must_belong_to_selected_academic_year(): void
    {
        $academicYear = $this->academicYear();
        $otherYear = AcademicYear::factory()->create([
            'name' => '2027/2028',
            'start_date' => '2027-07-01',
            'end_date' => '2028-06-30',
            'status' => 'draft',
        ]);
        $otherSemester = $this->semester($otherYear, 'Ganjil');
        $teacher = Teacher::factory()->create();
        $subject = Subject::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('teacher-assignments.create'))
            ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                $teacher,
                $subject,
                $class,
                $academicYear,
                $otherSemester
            ))
            ->assertRedirect(route('teacher-assignments.create'))
            ->assertSessionHasErrors('semester_id');

        $this->assertDatabaseCount('teacher_assignments', 0);
    }

    public function test_inactive_teacher_subject_or_class_cannot_receive_assignment(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $admin = $this->userWithRole('admin');

        $activeTeacher = Teacher::factory()->create();
        $inactiveTeacher = Teacher::factory()->inactive()->create();
        $activeSubject = Subject::factory()->create();
        $inactiveSubject = Subject::factory()->inactive()->create();
        $activeClass = SchoolClass::factory()->create();
        $inactiveClass = SchoolClass::factory()->inactive()->create();

        $this->actingAs($admin)
            ->from(route('teacher-assignments.create'))
            ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                $inactiveTeacher,
                $activeSubject,
                $activeClass,
                $academicYear,
                $semester
            ))
            ->assertRedirect(route('teacher-assignments.create'))
            ->assertSessionHasErrors('teacher_id');

        $this->actingAs($admin)
            ->from(route('teacher-assignments.create'))
            ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                $activeTeacher,
                $inactiveSubject,
                $activeClass,
                $academicYear,
                $semester
            ))
            ->assertRedirect(route('teacher-assignments.create'))
            ->assertSessionHasErrors('subject_id');

        $this->actingAs($admin)
            ->from(route('teacher-assignments.create'))
            ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                $activeTeacher,
                $activeSubject,
                $inactiveClass,
                $academicYear,
                $semester
            ))
            ->assertRedirect(route('teacher-assignments.create'))
            ->assertSessionHasErrors('class_id');

        $this->assertDatabaseCount('teacher_assignments', 0);
    }

    public function test_duplicate_active_assignment_is_rejected_but_different_period_is_allowed(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $otherSemester = Semester::factory()->create([
            'academic_year_id' => $academicYear->id,
            'name' => 'Genap',
            'start_date' => '2027-01-01',
            'end_date' => '2027-06-30',
            'status' => 'draft',
        ]);
        $teacher = Teacher::factory()->create();
        $subject = Subject::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                $teacher,
                $subject,
                $class,
                $academicYear,
                $semester
            ))
            ->assertRedirect(route('teacher-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->from(route('teacher-assignments.create'))
            ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                $teacher,
                $subject,
                $class,
                $academicYear,
                $semester,
                ['allocated_hours' => 5]
            ))
            ->assertRedirect(route('teacher-assignments.create'))
            ->assertSessionHasErrors('subject_id');

        $this->assertDatabaseCount('teacher_assignments', 1);

        $this->actingAs($admin)
            ->post(route('teacher-assignments.store'), $this->assignmentPayload(
                $teacher,
                $subject,
                $class,
                $academicYear,
                $otherSemester
            ))
            ->assertRedirect(route('teacher-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('teacher_assignments', 2);
    }

    public function test_updating_assignment_allows_itself_but_rejects_duplicate_with_other_active(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create();
        $firstSubject = Subject::factory()->create(['name' => 'Matematika']);
        $secondSubject = Subject::factory()->create(['name' => 'Fisika']);
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $first = TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $firstSubject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);
        $second = TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $secondSubject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 3,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->put(route('teacher-assignments.update', $first), $this->assignmentPayload(
                $teacher,
                $firstSubject,
                $class,
                $academicYear,
                $semester,
                ['allocated_hours' => 6]
            ))
            ->assertRedirect(route('teacher-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('teacher_assignments', [
            'id' => $first->id,
            'allocated_hours' => 6,
        ]);

        $this->actingAs($admin)
            ->from(route('teacher-assignments.edit', $second))
            ->put(route('teacher-assignments.update', $second), $this->assignmentPayload(
                $teacher,
                $firstSubject,
                $class,
                $academicYear,
                $semester
            ))
            ->assertRedirect(route('teacher-assignments.edit', $second))
            ->assertSessionHasErrors('subject_id');

        $this->assertDatabaseHas('teacher_assignments', [
            'id' => $second->id,
            'subject_id' => $secondSubject->id,
        ]);
    }

    public function test_historical_assignment_can_be_deactivated_but_not_reactivated_with_inactive_references(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create();
        $subject = Subject::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $assignment = TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);

        $teacher->update(['status' => 'inactive']);
        $subject->update(['status' => false]);
        $class->update(['status' => false]);

        $this->actingAs($admin)
            ->put(route('teacher-assignments.update', $assignment), $this->assignmentPayload(
                $teacher,
                $subject,
                $class,
                $academicYear,
                $semester,
                ['status' => 'inactive']
            ))
            ->assertRedirect(route('teacher-assignments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('teacher_assignments', [
            'id' => $assignment->id,
            'status' => 'inactive',
        ]);

        $this->actingAs($admin)
            ->from(route('teacher-assignments.edit', $assignment))
            ->put(route('teacher-assignments.update', $assignment), $this->assignmentPayload(
                $teacher,
                $subject,
                $class,
                $academicYear,
                $semester,
                ['status' => 'active']
            ))
            ->assertRedirect(route('teacher-assignments.edit', $assignment))
            ->assertSessionHasErrors(['teacher_id', 'subject_id', 'class_id']);

        $this->assertDatabaseHas('teacher_assignments', [
            'id' => $assignment->id,
            'status' => 'inactive',
        ]);
    }

    public function test_workload_summary_counts_only_active_assignments_and_respects_filters(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create(['full_name' => 'Guru Beban Utama']);
        $otherTeacher = Teacher::factory()->create(['full_name' => 'Guru Beban Lain']);
        $subject = Subject::factory()->create();
        $otherSubject = Subject::factory()->create();
        $class = SchoolClass::factory()->create();
        $otherClass = SchoolClass::factory()->create();

        TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 3,
            'status' => 'active',
        ]);
        TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $otherSubject->id,
            'class_id' => $otherClass->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);
        TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $otherSubject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 10,
            'status' => 'inactive',
        ]);
        TeacherAssignment::factory()->create([
            'teacher_id' => $otherTeacher->id,
            'subject_id' => $subject->id,
            'class_id' => $otherClass->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 5,
            'status' => 'active',
        ]);

        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index'))
            ->assertOk()
            ->assertSee('Ringkasan Beban Mengajar Guru (Aktif)')
            ->assertViewHas('workloadSummary', function ($summary) use ($teacher, $otherTeacher): bool {
                $teacherRow = $summary->first(fn (array $row): bool => $row['teacher']?->id === $teacher->id);
                $otherRow = $summary->first(fn (array $row): bool => $row['teacher']?->id === $otherTeacher->id);

                return $teacherRow !== null
                    && $teacherRow['assignments_count'] === 2
                    && $teacherRow['total_hours'] === 7
                    && $otherRow !== null
                    && $otherRow['assignments_count'] === 1
                    && $otherRow['total_hours'] === 5
                    && $summary->sum('total_hours') === 12;
            });

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index', ['teacher_id' => $teacher->id]))
            ->assertOk()
            ->assertViewHas('workloadSummary', function ($summary) use ($teacher): bool {
                return $summary->count() === 1
                    && $summary->first()['teacher']?->id === $teacher->id
                    && $summary->first()['total_hours'] === 7;
            });

        $this->actingAs($admin)
            ->get(route('teacher-assignments.index', ['teacher_id' => $otherTeacher->id, 'status' => 'inactive']))
            ->assertOk()
            ->assertViewHas('workloadSummary', function ($summary) use ($otherTeacher): bool {
                return $summary->count() === 1
                    && $summary->first()['teacher']?->id === $otherTeacher->id
                    && $summary->first()['total_hours'] === 5;
            });
    }

    public function test_teacher_detail_shows_assignment_rows_and_active_workload_summary(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create(['full_name' => 'Pak Guru Detail']);
        $otherTeacher = Teacher::factory()->create();
        $firstSubject = Subject::factory()->create(['name' => 'Algoritma Dasar']);
        $secondSubject = Subject::factory()->create(['name' => 'Jaringan Komputer']);
        $otherSubject = Subject::factory()->create(['name' => 'Mapel Guru Lain']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);

        TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $firstSubject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);
        TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $secondSubject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 2,
            'status' => 'inactive',
        ]);
        TeacherAssignment::factory()->create([
            'teacher_id' => $otherTeacher->id,
            'subject_id' => $otherSubject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 6,
            'status' => 'active',
        ]);

        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('teachers.show', $teacher))
            ->assertOk()
            ->assertSee('Ringkasan Penugasan')
            ->assertSee('Algoritma Dasar')
            ->assertSee('Jaringan Komputer')
            ->assertDontSee('Mapel Guru Lain')
            ->assertSee('Penugasan aktif:')
            ->assertViewHas('activeAssignmentCount', 1)
            ->assertViewHas('activeAllocatedHours', 4);
    }

    public function test_create_and_edit_forms_include_workload_summary(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create(['full_name' => 'Guru Form Beban']);
        $subject = Subject::factory()->create(['name' => 'Matematika']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $assignment = TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('teacher-assignments.create'))
            ->assertOk()
            ->assertSee('Tambah Penugasan Guru')
            ->assertSee('Ringkasan Beban Guru')
            ->assertSee('Guru Form Beban');

        $this->actingAs($admin)
            ->get(route('teacher-assignments.edit', $assignment))
            ->assertOk()
            ->assertSee('Ubah Penugasan Guru')
            ->assertSee('Ringkasan Beban Guru')
            ->assertSee('Guru Form Beban');
    }

    public function test_referenced_masters_cannot_be_deleted_while_teacher_assignment_exists(): void
    {
        $academicYear = $this->academicYear();
        $semester = $this->semester($academicYear);
        $teacher = Teacher::factory()->create();
        $subject = Subject::factory()->create(['name' => 'Mapel Terkunci']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $assignment = TeacherAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('classes.index'))
            ->delete(route('classes.destroy', $class))
            ->assertRedirect(route('classes.index'))
            ->assertSessionHasErrors('class');

        $this->actingAs($admin)
            ->from(route('subjects.index'))
            ->delete(route('subjects.destroy', $subject))
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHasErrors('subject');

        $this->actingAs($admin)
            ->from(route('semesters.index'))
            ->delete(route('semesters.destroy', $semester))
            ->assertRedirect(route('semesters.index'))
            ->assertSessionHasErrors('semester');

        $this->actingAs($admin)
            ->from(route('academic-years.index'))
            ->delete(route('academic-years.destroy', $academicYear))
            ->assertRedirect(route('academic-years.index'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('classes', ['id' => $class->id]);
        $this->assertDatabaseHas('subjects', ['id' => $subject->id]);
        $this->assertDatabaseHas('semesters', ['id' => $semester->id]);
        $this->assertDatabaseHas('academic_years', ['id' => $academicYear->id]);
        $this->assertDatabaseHas('teacher_assignments', ['id' => $assignment->id]);
    }
}
