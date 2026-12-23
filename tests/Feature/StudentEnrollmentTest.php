<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassEnrollment;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentEnrollmentTest extends TestCase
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

    /** @return array{0: AcademicYear, 1: Semester} */
    private function academicPeriod(string $name = '2026/2027'): array
    {
        $academicYear = AcademicYear::factory()->create([
            'name' => $name,
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'status' => 'active',
        ]);

        $semester = Semester::factory()->create([
            'academic_year_id' => $academicYear->id,
            'name' => 'Ganjil',
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
            'status' => 'active',
        ]);

        return [$academicYear, $semester];
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function enrollmentPayload(
        Student $student,
        SchoolClass $class,
        AcademicYear $academicYear,
        ?Semester $semester = null,
        array $overrides = []
    ): array {
        return array_merge([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester?->id,
            'start_date' => '2026-07-01',
            'end_date' => null,
            'status' => 'active',
            'notes' => 'Enrollment uji',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_enrollment_pages(): void
    {
        $this->get(route('class-enrollments.index'))->assertRedirect(route('login'));
        $this->get(route('class-enrollments.create'))->assertRedirect(route('login'));
    }

    public function test_teacher_cannot_access_enrollment_management(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create();
        $class = SchoolClass::factory()->create();
        $otherClass = SchoolClass::factory()->create();
        $enrollment = ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01',
            'status' => 'active',
        ]);
        $teacher = $this->userWithRole('teacher');

        $this->actingAs($teacher)->get(route('class-enrollments.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('class-enrollments.create'))->assertForbidden();
        $this->actingAs($teacher)->get(route('class-enrollments.show', $enrollment))->assertForbidden();
        $this->actingAs($teacher)->get(route('class-enrollments.edit', $enrollment))->assertForbidden();
        $this->actingAs($teacher)->get(route('class-enrollments.transfer', $enrollment))->assertForbidden();
        $this->actingAs($teacher)
            ->post(route('class-enrollments.store'), $this->enrollmentPayload($student, $otherClass, $academicYear, $semester))
            ->assertForbidden();
        $this->actingAs($teacher)
            ->put(route('class-enrollments.update', $enrollment), $this->enrollmentPayload($student, $class, $academicYear, $semester))
            ->assertForbidden();
        $this->actingAs($teacher)
            ->post(route('class-enrollments.transfer.store', $enrollment), [
                'class_id' => $otherClass->id,
                'start_date' => '2026-08-01',
            ])
            ->assertForbidden();
        $this->actingAs($teacher)->delete(route('class-enrollments.destroy', $enrollment))->assertForbidden();

        $this->assertDatabaseHas('class_enrollments', [
            'id' => $enrollment->id,
            'class_id' => $class->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseCount('class_enrollments', 1);
    }

    public function test_principal_and_curriculum_can_view_but_cannot_mutate_enrollments(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create(['full_name' => 'Rina Wulandari']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $otherClass = SchoolClass::factory()->create(['name' => 'X TKJ 1']);
        $enrollment = ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01',
            'status' => 'active',
        ]);

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->get(route('class-enrollments.index'))
                ->assertOk()
                ->assertSee('Rina Wulandari')
                ->assertSee('X RPL 1');

            $this->actingAs($user)
                ->get(route('class-enrollments.show', $enrollment))
                ->assertOk()
                ->assertSee('Rina Wulandari')
                ->assertSee('X RPL 1');

            $this->actingAs($user)->get(route('class-enrollments.create'))->assertForbidden();
            $this->actingAs($user)->get(route('class-enrollments.edit', $enrollment))->assertForbidden();
            $this->actingAs($user)->get(route('class-enrollments.transfer', $enrollment))->assertForbidden();
            $this->actingAs($user)
                ->post(route('class-enrollments.store'), $this->enrollmentPayload($student, $otherClass, $academicYear, $semester, [
                    'start_date' => '2027-01-05',
                ]))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('class-enrollments.update', $enrollment), $this->enrollmentPayload($student, $class, $academicYear, $semester))
                ->assertForbidden();
            $this->actingAs($user)
                ->post(route('class-enrollments.transfer.store', $enrollment), [
                    'class_id' => $otherClass->id,
                    'start_date' => '2026-08-01',
                ])
                ->assertForbidden();
            $this->actingAs($user)->delete(route('class-enrollments.destroy', $enrollment))->assertForbidden();
        }

        $this->assertDatabaseHas('class_enrollments', [
            'id' => $enrollment->id,
            'class_id' => $class->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseCount('class_enrollments', 1);
    }

    public function test_admin_can_manage_enrollment_and_view_history(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create(['full_name' => 'Budi Santoso']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1', 'capacity' => 32]);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('class-enrollments.store'), $this->enrollmentPayload($student, $class, $academicYear, $semester))
            ->assertRedirect(route('class-enrollments.index'))
            ->assertSessionHasNoErrors();

        $enrollment = ClassEnrollment::firstOrFail();

        $this->assertDatabaseHas('class_enrollments', [
            'id' => $enrollment->id,
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01 00:00:00',
            'end_date' => null,
            'status' => 'active',
            'notes' => 'Enrollment uji',
        ]);
        $this->assertTrue($student->fresh()->enrollments()->whereKey($enrollment->id)->exists());
        $this->assertTrue($class->fresh()->students()->whereKey($student->id)->exists());

        $this->actingAs($admin)
            ->get(route('class-enrollments.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('X RPL 1');

        $this->actingAs($admin)
            ->get(route('class-enrollments.show', $enrollment))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('X RPL 1')
            ->assertSee('Riwayat Enrollment Siswa');

        $this->actingAs($admin)
            ->get(route('class-enrollments.edit', $enrollment))
            ->assertOk()
            ->assertSee('Ubah Enrollment Siswa');

        $this->actingAs($admin)
            ->put(route('class-enrollments.update', $enrollment), $this->enrollmentPayload($student, $class, $academicYear, $semester, [
                'end_date' => '2026-12-31',
                'status' => 'completed',
                'notes' => 'Selesai semester ganjil',
            ]))
            ->assertRedirect(route('class-enrollments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('class_enrollments', [
            'id' => $enrollment->id,
            'end_date' => '2026-12-31 00:00:00',
            'status' => 'completed',
            'notes' => 'Selesai semester ganjil',
        ]);

        $this->actingAs($admin)
            ->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Riwayat Enrollment')
            ->assertSee('X RPL 1')
            ->assertSee('Selesai semester ganjil');

        $this->actingAs($admin)
            ->delete(route('class-enrollments.destroy', $enrollment))
            ->assertRedirect(route('class-enrollments.index'));

        $this->assertDatabaseMissing('class_enrollments', ['id' => $enrollment->id]);
    }

    public function test_enrollment_index_supports_search_and_filters(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $otherYear = AcademicYear::factory()->create(['name' => '2027/2028']);
        $budi = Student::factory()->create(['full_name' => 'Budi Santoso', 'nis' => '24001']);
        $siti = Student::factory()->create(['full_name' => 'Siti Aminah', 'nis' => '24002']);
        $rpl = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $tkj = SchoolClass::factory()->create(['name' => 'X TKJ 1']);
        ClassEnrollment::factory()->create([
            'student_id' => $budi->id,
            'class_id' => $rpl->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'status' => 'active',
        ]);
        ClassEnrollment::factory()->create([
            'student_id' => $siti->id,
            'class_id' => $tkj->id,
            'academic_year_id' => $otherYear->id,
            'semester_id' => null,
            'status' => 'completed',
            'end_date' => '2026-06-30',
        ]);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('class-enrollments.index', ['q' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertViewHas('enrollments', fn ($enrollments) => $enrollments->count() === 1
                && $enrollments->first()->student_id === $budi->id);

        $this->actingAs($admin)
            ->get(route('class-enrollments.index', ['academic_year_id' => $otherYear->id]))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertViewHas('enrollments', fn ($enrollments) => $enrollments->count() === 1
                && $enrollments->first()->student_id === $siti->id);

        $this->actingAs($admin)
            ->get(route('class-enrollments.index', ['class_id' => $rpl->id, 'status' => 'active']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertViewHas('enrollments', fn ($enrollments) => $enrollments->count() === 1
                && $enrollments->first()->student_id === $budi->id);

        $this->actingAs($admin)
            ->get(route('class-enrollments.index', ['semester_id' => $semester->id]))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertViewHas('enrollments', fn ($enrollments) => $enrollments->count() === 1
                && $enrollments->first()->student_id === $budi->id);
    }

    public function test_enrollment_fields_and_foreign_keys_are_validated(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('class-enrollments.create'))
            ->post(route('class-enrollments.store'), [
                'student_id' => 999999,
                'class_id' => 999999,
                'academic_year_id' => 999999,
                'semester_id' => 999999,
                'start_date' => '',
                'end_date' => '2026-12-31',
                'status' => 'unknown',
                'notes' => str_repeat('a', 1001),
            ])
            ->assertRedirect(route('class-enrollments.create'))
            ->assertSessionHasErrors([
                'student_id',
                'class_id',
                'academic_year_id',
                'semester_id',
                'start_date',
                'status',
                'notes',
            ]);

        $this->assertDatabaseCount('class_enrollments', 0);

        $this->actingAs($admin)
            ->from(route('class-enrollments.create'))
            ->post(route('class-enrollments.store'), $this->enrollmentPayload($student, $class, $academicYear, $semester, [
                'start_date' => '2026-08-10',
                'end_date' => '2026-08-01',
            ]))
            ->assertRedirect(route('class-enrollments.create'))
            ->assertSessionHasErrors('end_date');

        $this->assertDatabaseCount('class_enrollments', 0);
    }

    public function test_semester_must_belong_to_selected_academic_year(): void
    {
        [$academicYear] = $this->academicPeriod();
        $otherYear = AcademicYear::factory()->create(['name' => '2027/2028']);
        $otherSemester = Semester::factory()->create([
            'academic_year_id' => $otherYear->id,
            'name' => 'Ganjil',
        ]);
        $student = Student::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('class-enrollments.create'))
            ->post(route('class-enrollments.store'), $this->enrollmentPayload(
                $student,
                $class,
                $academicYear,
                $otherSemester
            ))
            ->assertRedirect(route('class-enrollments.create'))
            ->assertSessionHasErrors('semester_id');

        $this->assertDatabaseCount('class_enrollments', 0);
    }

    public function test_inactive_student_or_class_cannot_be_enrolled(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $admin = $this->userWithRole('admin');
        $activeStudent = Student::factory()->create();
        $inactiveStudent = Student::factory()->inactive()->create();
        $activeClass = SchoolClass::factory()->create();
        $inactiveClass = SchoolClass::factory()->inactive()->create();

        $this->actingAs($admin)
            ->from(route('class-enrollments.create'))
            ->post(route('class-enrollments.store'), $this->enrollmentPayload(
                $inactiveStudent,
                $activeClass,
                $academicYear,
                $semester
            ))
            ->assertRedirect(route('class-enrollments.create'))
            ->assertSessionHasErrors('student_id');

        $this->actingAs($admin)
            ->from(route('class-enrollments.create'))
            ->post(route('class-enrollments.store'), $this->enrollmentPayload(
                $activeStudent,
                $inactiveClass,
                $academicYear,
                $semester
            ))
            ->assertRedirect(route('class-enrollments.create'))
            ->assertSessionHasErrors('class_id');

        $this->assertDatabaseCount('class_enrollments', 0);
    }

    public function test_overlapping_active_enrollment_is_rejected(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create();
        $class = SchoolClass::factory()->create();
        $otherClass = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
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
                ->from(route('class-enrollments.create'))
                ->post(route('class-enrollments.store'), $this->enrollmentPayload(
                    $student,
                    $otherClass,
                    $academicYear,
                    null,
                    $range
                ))
                ->assertRedirect(route('class-enrollments.create'))
                ->assertSessionHasErrors('student_id');
        }

        $this->assertDatabaseCount('class_enrollments', 1);

        $this->actingAs($admin)
            ->post(route('class-enrollments.store'), $this->enrollmentPayload(
                $student,
                $otherClass,
                $academicYear,
                null,
                ['start_date' => '2026-10-01', 'end_date' => '2026-12-31']
            ))
            ->assertRedirect(route('class-enrollments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('class_enrollments', 2);
    }

    public function test_open_ended_overlap_and_other_academic_year_are_handled(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $otherYear = AcademicYear::factory()->create([
            'name' => '2027/2028',
            'start_date' => '2027-07-01',
            'end_date' => '2028-06-30',
        ]);
        $student = Student::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01',
            'end_date' => null,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->from(route('class-enrollments.create'))
            ->post(route('class-enrollments.store'), $this->enrollmentPayload(
                $student,
                $class,
                $academicYear,
                $semester,
                ['start_date' => '2027-01-05', 'end_date' => '2027-06-30']
            ))
            ->assertRedirect(route('class-enrollments.create'))
            ->assertSessionHasErrors('student_id');

        $this->actingAs($admin)
            ->post(route('class-enrollments.store'), $this->enrollmentPayload(
                $student,
                $class,
                $otherYear,
                null,
                ['start_date' => '2027-07-01', 'end_date' => null]
            ))
            ->assertRedirect(route('class-enrollments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('class_enrollments', 2);
    }

    public function test_non_active_enrollments_do_not_block_new_active_enrollment(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create();
        $class = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        foreach (['completed', 'transferred', 'cancelled'] as $status) {
            ClassEnrollment::factory()->create([
                'student_id' => $student->id,
                'class_id' => $class->id,
                'academic_year_id' => $academicYear->id,
                'semester_id' => $semester->id,
                'start_date' => '2026-07-01',
                'end_date' => '2026-09-30',
                'status' => $status,
            ]);
        }

        $this->actingAs($admin)
            ->post(route('class-enrollments.store'), $this->enrollmentPayload(
                $student,
                $class,
                $academicYear,
                $semester,
                ['start_date' => '2026-08-01', 'end_date' => '2026-12-31']
            ))
            ->assertRedirect(route('class-enrollments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('class_enrollments', 4);
    }

    public function test_updating_enrollment_allows_itself_but_rejects_overlap_with_other_active_enrollment(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create();
        $class = SchoolClass::factory()->create();
        $otherClass = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $first = ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01',
            'end_date' => '2026-09-30',
            'status' => 'active',
        ]);

        $second = ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $otherClass->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => null,
            'start_date' => '2026-10-01',
            'end_date' => null,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->put(route('class-enrollments.update', $first), $this->enrollmentPayload(
                $student,
                $class,
                $academicYear,
                $semester,
                ['start_date' => '2026-07-10', 'end_date' => '2026-09-30', 'notes' => 'Diperbarui']
            ))
            ->assertRedirect(route('class-enrollments.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('class_enrollments', [
            'id' => $first->id,
            'start_date' => '2026-07-10 00:00:00',
            'notes' => 'Diperbarui',
        ]);

        $this->actingAs($admin)
            ->from(route('class-enrollments.edit', $first))
            ->put(route('class-enrollments.update', $first), $this->enrollmentPayload(
                $student,
                $class,
                $academicYear,
                $semester,
                ['start_date' => '2026-07-10', 'end_date' => '2026-10-05']
            ))
            ->assertRedirect(route('class-enrollments.edit', $first))
            ->assertSessionHasErrors('student_id');

        $this->assertDatabaseHas('class_enrollments', [
            'id' => $first->id,
            'end_date' => '2026-09-30 00:00:00',
        ]);
        $this->assertDatabaseHas('class_enrollments', [
            'id' => $second->id,
            'status' => 'active',
        ]);
    }

    public function test_create_form_shows_existing_enrollment_and_overlap_warning(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create(['full_name' => 'Dewi Lestari']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01',
            'end_date' => null,
            'status' => 'active',
        ]);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('class-enrollments.create', [
                'student_id' => $student->id,
                'academic_year_id' => $academicYear->id,
            ]))
            ->assertOk()
            ->assertSee('Dewi Lestari')
            ->assertSee('Peringatan potensi overlap enrollment')
            ->assertSee('X RPL 1')
            ->assertSee('Tambah Enrollment Siswa');
    }

    public function test_transfer_ends_old_enrollment_and_preserves_history(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create(['full_name' => 'Andi Pratama']);
        $oldClass = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $newClass = SchoolClass::factory()->create(['name' => 'X TKJ 1']);
        $admin = $this->userWithRole('admin');

        $oldEnrollment = ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $oldClass->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01',
            'end_date' => null,
            'status' => 'active',
            'notes' => 'Penempatan awal',
        ]);

        $this->actingAs($admin)
            ->get(route('class-enrollments.transfer', $oldEnrollment))
            ->assertOk()
            ->assertSee('Transfer Enrollment Siswa')
            ->assertSee('X TKJ 1')
            ->assertDontSee('X RPL 1 -');

        $this->actingAs($admin)
            ->post(route('class-enrollments.transfer.store', $oldEnrollment), [
                'class_id' => $newClass->id,
                'semester_id' => $semester->id,
                'start_date' => '2026-08-01',
                'end_date' => null,
                'notes' => 'Pindah kompetensi keahlian',
            ])
            ->assertSessionHasNoErrors();

        $newEnrollment = ClassEnrollment::where('class_id', $newClass->id)->firstOrFail();

        $this->assertDatabaseHas('class_enrollments', [
            'id' => $oldEnrollment->id,
            'student_id' => $student->id,
            'class_id' => $oldClass->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01 00:00:00',
            'end_date' => '2026-07-31 00:00:00',
            'status' => 'transferred',
            'notes' => 'Penempatan awal',
        ]);
        $this->assertDatabaseHas('class_enrollments', [
            'id' => $newEnrollment->id,
            'student_id' => $student->id,
            'class_id' => $newClass->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-08-01 00:00:00',
            'end_date' => null,
            'status' => 'active',
            'notes' => 'Pindah kompetensi keahlian',
        ]);
        $this->assertDatabaseCount('class_enrollments', 2);

        $this->actingAs($admin)
            ->get(route('class-enrollments.show', $newEnrollment))
            ->assertOk()
            ->assertSee('Riwayat Enrollment Siswa')
            ->assertSee('X RPL 1')
            ->assertSee('X TKJ 1')
            ->assertSee('Penempatan awal')
            ->assertSee('Pindah kompetensi keahlian');

        $this->actingAs($admin)
            ->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('X RPL 1')
            ->assertSee('X TKJ 1')
            ->assertSee('Transferred');
    }

    public function test_transfer_validation_rejects_invalid_targets(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $otherYear = AcademicYear::factory()->create(['name' => '2027/2028']);
        $otherSemester = Semester::factory()->create([
            'academic_year_id' => $otherYear->id,
            'name' => 'Ganjil',
        ]);
        $student = Student::factory()->create();
        $oldClass = SchoolClass::factory()->create();
        $newClass = SchoolClass::factory()->create();
        $inactiveClass = SchoolClass::factory()->inactive()->create();
        $admin = $this->userWithRole('admin');

        $enrollment = ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $oldClass->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01',
            'status' => 'active',
        ]);

        $invalidPayloads = [
            ['class_id' => $oldClass->id, 'start_date' => '2026-08-01'],
            ['class_id' => $inactiveClass->id, 'start_date' => '2026-08-01'],
            ['class_id' => $newClass->id, 'start_date' => '2026-07-01'],
            ['class_id' => $newClass->id, 'start_date' => '2026-06-30'],
            ['class_id' => $newClass->id, 'semester_id' => $otherSemester->id, 'start_date' => '2026-08-01'],
            ['class_id' => $newClass->id, 'start_date' => '2026-08-10', 'end_date' => '2026-08-01'],
        ];

        foreach ($invalidPayloads as $payload) {
            $this->actingAs($admin)
                ->from(route('class-enrollments.transfer', $enrollment))
                ->post(route('class-enrollments.transfer.store', $enrollment), $payload)
                ->assertRedirect(route('class-enrollments.transfer', $enrollment))
                ->assertSessionHasErrors();
        }

        $completed = ClassEnrollment::factory()->create([
            'student_id' => Student::factory()->create()->id,
            'class_id' => $oldClass->id,
            'academic_year_id' => $academicYear->id,
            'start_date' => '2026-07-01',
            'end_date' => '2026-06-30',
            'status' => 'completed',
        ]);

        $this->actingAs($admin)
            ->from(route('class-enrollments.show', $completed))
            ->post(route('class-enrollments.transfer.store', $completed), [
                'class_id' => $newClass->id,
                'start_date' => '2026-08-01',
            ])
            ->assertRedirect(route('class-enrollments.show', $completed))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('class_enrollments', [
            'id' => $enrollment->id,
            'status' => 'active',
            'end_date' => null,
        ]);
        $this->assertDatabaseHas('class_enrollments', [
            'id' => $completed->id,
            'status' => 'completed',
        ]);
        $this->assertDatabaseMissing('class_enrollments', ['class_id' => $newClass->id]);
    }

    public function test_transfer_is_rejected_when_target_period_overlaps_another_active_enrollment(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create();
        $oldClass = SchoolClass::factory()->create();
        $newClass = SchoolClass::factory()->create();
        $admin = $this->userWithRole('admin');

        $enrollment = ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $oldClass->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'start_date' => '2026-07-01',
            'end_date' => null,
            'status' => 'active',
        ]);

        $otherActive = ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => SchoolClass::factory()->create()->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => null,
            'start_date' => '2026-11-01',
            'end_date' => null,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->from(route('class-enrollments.transfer', $enrollment))
            ->post(route('class-enrollments.transfer.store', $enrollment), [
                'class_id' => $newClass->id,
                'start_date' => '2026-09-01',
                'end_date' => '2026-12-31',
            ])
            ->assertRedirect(route('class-enrollments.transfer', $enrollment))
            ->assertSessionHasErrors('student_id');

        $this->assertDatabaseHas('class_enrollments', [
            'id' => $enrollment->id,
            'status' => 'active',
            'end_date' => null,
        ]);
        $this->assertDatabaseHas('class_enrollments', [
            'id' => $otherActive->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseMissing('class_enrollments', ['class_id' => $newClass->id]);
    }

    public function test_referenced_masters_cannot_be_deleted_while_enrollment_exists(): void
    {
        [$academicYear, $semester] = $this->academicPeriod();
        $student = Student::factory()->create();
        $class = SchoolClass::factory()->create(['name' => 'X RPL 1']);
        $enrollment = ClassEnrollment::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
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
            ->from(route('semesters.index'))
            ->delete(route('semesters.destroy', $semester))
            ->assertRedirect(route('semesters.index'))
            ->assertSessionHasErrors('semester');

        $freshYear = AcademicYear::factory()->create([
            'name' => '2028/2029',
            'start_date' => '2028-07-01',
            'end_date' => '2029-06-30',
        ]);
        // Move the enrollment to the empty academic year to isolate the year guard.
        $enrollment->update(['academic_year_id' => $freshYear->id, 'semester_id' => null]);

        $this->actingAs($admin)
            ->from(route('academic-years.index'))
            ->delete(route('academic-years.destroy', $freshYear))
            ->assertRedirect(route('academic-years.index'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('classes', ['id' => $class->id]);
        $this->assertDatabaseHas('semesters', ['id' => $semester->id]);
        $this->assertDatabaseHas('academic_years', ['id' => $freshYear->id]);
        $this->assertDatabaseHas('class_enrollments', ['id' => $enrollment->id]);
    }
}
