<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\ClassEnrollment;
use App\Models\Classroom;
use App\Models\PeriodSlot;
use App\Models\Schedule;
use App\Models\ScheduleConfig;
use App\Models\ScheduleOccurrence;
use App\Models\ScheduleVersion;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\User;
use App\Services\StudentAttendanceService;
use Database\Seeders\PeriodSlotSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SchoolDaySeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AttendanceEntryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private ScheduleConfig $config;

    private ScheduleVersion $version;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(SchoolDaySeeder::class);
        $this->seed(PeriodSlotSeeder::class);

        Carbon::setTestNow('2026-12-25 08:00:00');

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $academicYear = AcademicYear::factory()->create(['status' => 'active']);
        $semester = Semester::factory()->create([
            'academic_year_id' => $academicYear->id,
            'status' => 'active',
        ]);

        $this->config = ScheduleConfig::factory()->active()->create([
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'name' => 'Jadwal Pelajaran Reguler',
        ]);

        $this->version = ScheduleVersion::factory()->published($this->admin)->create([
            'schedule_config_id' => $this->config->id,
            'version_number' => 1,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /** @return array{0: User, 1: Teacher} */
    private function linkedTeacher(string $role, string $suffix): array
    {
        $user = User::factory()->create(['name' => 'Akun Guru '.$suffix]);
        $user->assignRole($role);

        $teacher = Teacher::factory()->create([
            'user_id' => $user->id,
            'full_name' => 'Guru '.$suffix,
            'employee_number' => 'PEG-'.$suffix,
        ]);

        return [$user, $teacher];
    }

    private function student(string $name): Student
    {
        return Student::factory()->create([
            'full_name' => $name,
            'status' => 'active',
        ]);
    }

    private function makeOccurrence(
        Teacher $teacher,
        string $suffix,
        string $date = '2026-12-25',
        string $status = 'scheduled',
        ?string $cancellationReason = null
    ): ScheduleOccurrence {
        $subject = Subject::factory()->create([
            'code' => 'MP-'.$suffix,
            'name' => 'Mapel '.$suffix,
        ]);
        $schoolClass = SchoolClass::factory()->create(['name' => 'Kelas '.$suffix]);
        $classroom = Classroom::factory()->create([
            'code' => 'RM-'.$suffix,
            'name' => 'Ruang '.$suffix,
        ]);

        $assignment = TeacherAssignment::query()->create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $schoolClass->id,
            'academic_year_id' => $this->config->academic_year_id,
            'semester_id' => $this->config->semester_id,
            'allocated_hours' => 4,
            'status' => 'active',
        ]);

        $slot = PeriodSlot::query()->where('period_number', 2)->firstOrFail();

        $schedule = Schedule::query()->create([
            'schedule_version_id' => $this->version->id,
            'teacher_assignment_id' => $assignment->id,
            'class_id' => $schoolClass->id,
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'classroom_id' => $classroom->id,
            'day_of_week' => Carbon::parse($date)->dayOfWeekIso,
            'start_period_slot_id' => $slot->id,
            'end_period_slot_id' => $slot->id,
            'status' => 'published',
        ]);

        return ScheduleOccurrence::query()->create([
            'schedule_id' => $schedule->id,
            'session_date' => $date,
            'start_at' => '07:45:00',
            'end_at' => '08:25:00',
            'teacher_id' => $teacher->id,
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'classroom_id' => $classroom->id,
            'status' => $status,
            'cancellation_reason' => $cancellationReason,
        ]);
    }

    private function enroll(
        Student $student,
        SchoolClass $schoolClass,
        string $startDate = '2026-12-01',
        ?string $endDate = null,
        string $status = 'active'
    ): ClassEnrollment {
        return ClassEnrollment::query()->create([
            'student_id' => $student->id,
            'class_id' => $schoolClass->id,
            'academic_year_id' => $this->config->academic_year_id,
            'semester_id' => $this->config->semester_id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $status,
            'notes' => null,
        ]);
    }

    /**
     * @param  iterable<int, Student>  $students
     * @param  array<int, array{status: string, notes?: ?string}>  $overrides
     * @return array{students: array<int, array{status: string, notes?: ?string}>}
     */
    private function payloadFor(iterable $students, string $status = 'present', array $overrides = []): array
    {
        $entries = [];

        foreach ($students as $student) {
            $entries[$student->id] = $overrides[$student->id] ?? [
                'status' => $status,
                'notes' => null,
            ];
        }

        return ['students' => $entries];
    }

    private function assertForeignRestriction(callable $callback): void
    {
        try {
            $callback();
            $this->fail('Expected a foreign key constraint violation.');
        } catch (QueryException) {
            $this->addToAssertionCount(1);
        }
    }

    public function test_guest_is_redirected_from_attendance_pages(): void
    {
        [, $teacher] = $this->linkedTeacher('teacher', 'Tamu');
        $occurrence = $this->makeOccurrence($teacher, 'TAMU');
        $student = $this->student('Siswa Tamu');
        $this->enroll($student, $occurrence->schoolClass);

        $this->get(route('student-attendances.index'))->assertRedirect(route('login'));
        $this->get(route('student-attendances.entry', $occurrence))->assertRedirect(route('login'));
        $this->post(route('student-attendances.draft', $occurrence), $this->payloadFor([$student]))
            ->assertRedirect(route('login'));
        $this->post(route('student-attendances.submit', $occurrence), $this->payloadFor([$student]))
            ->assertRedirect(route('login'));
    }

    public function test_teacher_sees_only_assigned_sessions_and_cannot_open_other_teachers_occurrence(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Utama');
        [, $otherTeacher] = $this->linkedTeacher('teacher', 'Lain');

        $own = $this->makeOccurrence($teacher, 'OWN');
        $other = $this->makeOccurrence($otherTeacher, 'OTHER');
        $this->makeOccurrence($teacher, 'BESOK', '2026-12-26');

        $ownStudent = $this->student('Siswa Sendiri');
        $this->enroll($ownStudent, $own->schoolClass);
        $otherStudent = $this->student('Siswa Lain');
        $this->enroll($otherStudent, $other->schoolClass);

        $response = $this->actingAs($teacherUser)->get(route('student-attendances.index'));

        $response->assertOk();
        $response->assertSee('Mapel OWN');
        $response->assertSee('Kelas OWN');
        $response->assertSee('Ruang OWN');
        $response->assertSee('Belum Diabsen');
        $response->assertSee(route('student-attendances.entry', $own), false);
        $response->assertDontSee('Mapel OTHER');
        $response->assertDontSee('Kelas OTHER');
        $response->assertDontSee('Ruang OTHER');
        $response->assertDontSee(route('student-attendances.entry', $other), false);
        $response->assertDontSee('Mapel BESOK');

        $entry = $this->actingAs($teacherUser)->get(route('student-attendances.entry', $own));

        $entry->assertOk();
        $entry->assertSee('Siswa Sendiri');
        $entry->assertSee('Kirim Absensi');

        $this->actingAs($teacherUser)->get(route('student-attendances.entry', $other))->assertForbidden();
        $this->actingAs($teacherUser)
            ->post(route('student-attendances.draft', $other), $this->payloadFor([$otherStudent]))
            ->assertForbidden();
        $this->actingAs($teacherUser)
            ->post(route('student-attendances.submit', $other), $this->payloadFor([$otherStudent]))
            ->assertForbidden();

        $this->assertDatabaseCount('student_attendances', 0);
    }

    public function test_unlinked_teacher_sees_empty_state_and_cannot_open_any_occurrence(): void
    {
        $user = User::factory()->create();
        $user->assignRole('teacher');

        [, $teacher] = $this->linkedTeacher('teacher', 'Tertaut');
        $occurrence = $this->makeOccurrence($teacher, 'TAUT');
        $student = $this->student('Siswa Tertaut');
        $this->enroll($student, $occurrence->schoolClass);

        $this->actingAs($user)
            ->get(route('student-attendances.index'))
            ->assertOk()
            ->assertSee('belum tertaut ke data guru')
            ->assertDontSee('Mapel TAUT');

        $this->actingAs($user)
            ->get(route('student-attendances.entry', $occurrence))
            ->assertForbidden();
        $this->actingAs($user)
            ->post(route('student-attendances.draft', $occurrence), $this->payloadFor([$student]))
            ->assertForbidden();
    }

    public function test_roster_uses_enrollment_effective_on_session_date(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Roster');
        $occurrence = $this->makeOccurrence($teacher, 'ROSTER');
        $class = $occurrence->schoolClass;

        $active = $this->student('Siswa Aktif');
        $this->enroll($active, $class, '2026-12-01');

        $endedBefore = $this->student('Siswa Sudah Berakhir');
        $this->enroll($endedBefore, $class, '2026-11-01', '2026-12-24', 'completed');

        $startsAfter = $this->student('Siswa Belum Mulai');
        $this->enroll($startsAfter, $class, '2026-12-26');

        $cancelled = $this->student('Siswa Enrollment Batal');
        $this->enroll($cancelled, $class, '2026-12-01', null, 'cancelled');

        $otherClass = SchoolClass::factory()->create(['name' => 'Kelas Lain Roster']);
        $otherClassStudent = $this->student('Siswa Kelas Lain');
        $this->enroll($otherClassStudent, $otherClass, '2026-12-01');

        $boundaryEnd = $this->student('Siswa Batas Akhir');
        $this->enroll($boundaryEnd, $class, '2026-11-01', '2026-12-25', 'transferred');

        $boundaryStart = $this->student('Siswa Batas Mulai');
        $this->enroll($boundaryStart, $class, '2026-12-25');

        $roster = app(StudentAttendanceService::class)->rosterFor($occurrence);
        $this->assertEqualsCanonicalizing(
            [$active->id, $boundaryEnd->id, $boundaryStart->id],
            $roster->pluck('id')->all()
        );

        $response = $this->actingAs($teacherUser)->get(route('student-attendances.entry', $occurrence));

        $response->assertOk();
        $response->assertSee('Siswa Aktif');
        $response->assertSee('Siswa Batas Akhir');
        $response->assertSee('Siswa Batas Mulai');
        $response->assertDontSee('Siswa Sudah Berakhir');
        $response->assertDontSee('Siswa Belum Mulai');
        $response->assertDontSee('Siswa Enrollment Batal');
        $response->assertDontSee('Siswa Kelas Lain');

        $this->actingAs($teacherUser)
            ->from(route('student-attendances.entry', $occurrence))
            ->post(route('student-attendances.submit', $occurrence), $this->payloadFor([$active, $otherClassStudent]))
            ->assertSessionHasErrors('students');

        $this->assertDatabaseCount('student_attendances', 0);
    }

    public function test_teacher_can_save_and_update_draft_without_locking_occurrence(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Draft');
        $occurrence = $this->makeOccurrence($teacher, 'DRAFT');
        $student = $this->student('Siswa Draft');
        $this->enroll($student, $occurrence->schoolClass);

        $this->actingAs($teacherUser)
            ->post(route('student-attendances.draft', $occurrence), [
                'students' => [
                    $student->id => ['status' => 'sick', 'notes' => 'Demam'],
                ],
            ])
            ->assertRedirect(route('student-attendances.entry', $occurrence))
            ->assertSessionHas('success', 'Draft absensi berhasil disimpan.');

        $this->assertDatabaseHas('student_attendances', [
            'schedule_occurrence_id' => $occurrence->id,
            'student_id' => $student->id,
            'status' => 'sick',
            'notes' => 'Demam',
            'recorded_by' => $teacherUser->id,
            'submitted_at' => null,
        ]);
        $this->assertSame('scheduled', $occurrence->fresh()->status);

        $this->actingAs($teacherUser)
            ->post(route('student-attendances.draft', $occurrence), [
                'students' => [
                    $student->id => ['status' => 'late', 'notes' => '   '],
                ],
            ])
            ->assertRedirect(route('student-attendances.entry', $occurrence));

        $this->assertDatabaseCount('student_attendances', 1);
        $this->assertDatabaseHas('student_attendances', [
            'schedule_occurrence_id' => $occurrence->id,
            'student_id' => $student->id,
            'status' => 'late',
            'notes' => null,
        ]);
        $this->assertSame('scheduled', $occurrence->fresh()->status);
    }

    public function test_invalid_attendance_status_is_rejected_for_draft_and_submit(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Validasi');
        $occurrence = $this->makeOccurrence($teacher, 'VALIDASI');
        $student = $this->student('Siswa Validasi');
        $this->enroll($student, $occurrence->schoolClass);

        foreach (['draft', 'submit'] as $action) {
            $this->actingAs($teacherUser)
                ->from(route('student-attendances.entry', $occurrence))
                ->post(route('student-attendances.'.$action, $occurrence), [
                    'students' => [
                        $student->id => ['status' => 'holiday', 'notes' => null],
                    ],
                ])
                ->assertRedirect(route('student-attendances.entry', $occurrence))
                ->assertSessionHasErrors("students.{$student->id}.status");
        }

        $this->assertDatabaseCount('student_attendances', 0);
        $this->assertSame('scheduled', $occurrence->fresh()->status);
    }

    public function test_submit_attendance_stores_records_updates_occurrence_and_locks_editing(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Kirim');
        $occurrence = $this->makeOccurrence($teacher, 'KIRIM');
        $presentStudent = $this->student('Siswa Hadir');
        $sickStudent = $this->student('Siswa Sakit');
        $this->enroll($presentStudent, $occurrence->schoolClass);
        $this->enroll($sickStudent, $occurrence->schoolClass);

        $this->actingAs($teacherUser)
            ->post(route('student-attendances.submit', $occurrence), [
                'students' => [
                    $presentStudent->id => ['status' => 'present', 'notes' => ''],
                    $sickStudent->id => ['status' => 'sick', 'notes' => 'Surat dokter'],
                ],
            ])
            ->assertRedirect(route('student-attendances.entry', $occurrence))
            ->assertSessionHas('success', 'Absensi sesi berhasil dikirim dan dikunci.');

        $this->assertDatabaseCount('student_attendances', 2);
        $this->assertDatabaseHas('student_attendances', [
            'schedule_occurrence_id' => $occurrence->id,
            'student_id' => $presentStudent->id,
            'status' => 'present',
            'notes' => null,
            'recorded_by' => $teacherUser->id,
        ]);
        $this->assertDatabaseHas('student_attendances', [
            'schedule_occurrence_id' => $occurrence->id,
            'student_id' => $sickStudent->id,
            'status' => 'sick',
            'notes' => 'Surat dokter',
            'recorded_by' => $teacherUser->id,
        ]);

        $presentAttendance = StudentAttendance::query()
            ->where('schedule_occurrence_id', $occurrence->id)
            ->where('student_id', $presentStudent->id)
            ->firstOrFail();

        $this->assertNotNull($presentAttendance->submitted_at);
        $this->assertSame('completed', $occurrence->fresh()->status);

        $audit = AuditLog::query()
            ->where('action', 'student_attendance.submitted')
            ->where('entity_type', 'schedule_occurrence')
            ->where('entity_id', $occurrence->id)
            ->first();

        $this->assertNotNull($audit);
        $this->assertSame($teacherUser->id, $audit->user_id);
        $this->assertSame(['status' => 'scheduled'], $audit->old_values);
        $this->assertSame('completed', $audit->new_values['status']);
        $this->assertSame(2, $audit->new_values['student_count']);
        $this->assertSame(1, $audit->new_values['status_counts']['present']);
        $this->assertSame(1, $audit->new_values['status_counts']['sick']);

        $submittedAt = $presentAttendance->submitted_at->toDateTimeString();

        $this->actingAs($teacherUser)
            ->get(route('student-attendances.entry', $occurrence))
            ->assertOk()
            ->assertSee('Absensi sesi ini sudah dikirim dan dikunci')
            ->assertSee('Sudah Diabsen')
            ->assertDontSee(route('student-attendances.submit', $occurrence), false)
            ->assertDontSee(route('student-attendances.draft', $occurrence), false)
            ->assertDontSee('Kirim Absensi');

        $overwritePayload = [
            'students' => [
                $presentStudent->id => ['status' => 'absent', 'notes' => 'Ubah paksa'],
                $sickStudent->id => ['status' => 'present', 'notes' => null],
            ],
        ];

        $this->actingAs($teacherUser)
            ->from(route('student-attendances.entry', $occurrence))
            ->post(route('student-attendances.submit', $occurrence), $overwritePayload)
            ->assertRedirect(route('student-attendances.entry', $occurrence))
            ->assertSessionHasErrors('attendance');

        $this->actingAs($teacherUser)
            ->from(route('student-attendances.entry', $occurrence))
            ->post(route('student-attendances.draft', $occurrence), $overwritePayload)
            ->assertRedirect(route('student-attendances.entry', $occurrence))
            ->assertSessionHasErrors('attendance');

        $this->assertDatabaseCount('student_attendances', 2);
        $this->assertDatabaseHas('student_attendances', [
            'schedule_occurrence_id' => $occurrence->id,
            'student_id' => $presentStudent->id,
            'status' => 'present',
            'notes' => null,
        ]);
        $this->assertDatabaseHas('student_attendances', [
            'schedule_occurrence_id' => $occurrence->id,
            'student_id' => $sickStudent->id,
            'status' => 'sick',
            'notes' => 'Surat dokter',
        ]);
        $this->assertSame(
            $submittedAt,
            StudentAttendance::query()
                ->where('schedule_occurrence_id', $occurrence->id)
                ->where('student_id', $presentStudent->id)
                ->firstOrFail()
                ->submitted_at
                ->toDateTimeString()
        );
        $this->assertSame('completed', $occurrence->fresh()->status);
        $this->assertSame(1, AuditLog::query()->where('action', 'student_attendance.submitted')->count());
    }

    public function test_service_rejects_invalid_submission_without_persisting_partial_records(): void
    {
        [, $teacher] = $this->linkedTeacher('teacher', 'Rollback');
        $occurrence = $this->makeOccurrence($teacher, 'ROLLBACK');
        $first = $this->student('Siswa Rollback Satu');
        $second = $this->student('Siswa Rollback Dua');
        $this->enroll($first, $occurrence->schoolClass);
        $this->enroll($second, $occurrence->schoolClass);

        try {
            app(StudentAttendanceService::class)->submit($occurrence, [
                $first->id => ['status' => 'present', 'notes' => null],
                $second->id => ['status' => 'tidak-valid', 'notes' => null],
            ], $teacher->user);

            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey("students.{$second->id}.status", $exception->errors());
        }

        $this->assertDatabaseCount('student_attendances', 0);
        $this->assertSame('scheduled', $occurrence->fresh()->status);
    }

    public function test_database_rejects_duplicate_attendance_for_same_student_and_occurrence(): void
    {
        [, $teacher] = $this->linkedTeacher('teacher', 'Unik');
        $occurrence = $this->makeOccurrence($teacher, 'UNIK');
        $student = $this->student('Siswa Unik');
        $this->enroll($student, $occurrence->schoolClass);
        $recorder = User::factory()->create();

        StudentAttendance::factory()->create([
            'schedule_occurrence_id' => $occurrence->id,
            'student_id' => $student->id,
            'recorded_by' => $recorder->id,
        ]);

        $this->expectException(QueryException::class);

        StudentAttendance::factory()->create([
            'schedule_occurrence_id' => $occurrence->id,
            'student_id' => $student->id,
            'recorded_by' => $recorder->id,
        ]);
    }

    public function test_database_restricts_deleting_occurrence_student_and_recorder_referenced_by_attendance(): void
    {
        [, $teacher] = $this->linkedTeacher('teacher', 'Fk');
        $occurrence = $this->makeOccurrence($teacher, 'FK');
        $student = $this->student('Siswa FK');
        $recorder = User::factory()->create();

        $attendance = StudentAttendance::factory()->create([
            'schedule_occurrence_id' => $occurrence->id,
            'student_id' => $student->id,
            'recorded_by' => $recorder->id,
        ]);

        $this->assertForeignRestriction(fn () => $occurrence->delete());
        $this->assertDatabaseHas('schedule_occurrences', ['id' => $occurrence->id]);

        $this->assertForeignRestriction(fn () => $student->forceDelete());
        $this->assertDatabaseHas('students', ['id' => $student->id]);

        $this->assertForeignRestriction(fn () => $recorder->delete());
        $this->assertDatabaseHas('users', ['id' => $recorder->id]);

        $this->assertDatabaseHas('student_attendances', ['id' => $attendance->id]);
    }

    public function test_role_permissions_and_navigation_enforce_attendance_access(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('homeroom_teacher', 'Wali');
        $occurrence = $this->makeOccurrence($teacher, 'ROLE');
        $student = $this->student('Siswa Role');
        $this->enroll($student, $occurrence->schoolClass);

        $this->actingAs($teacherUser)
            ->get(route('student-attendances.index'))
            ->assertOk()
            ->assertSee('Mapel ROLE')
            ->assertSee('Input Absensi');
        $this->actingAs($teacherUser)
            ->get(route('student-attendances.entry', $occurrence))
            ->assertOk()
            ->assertSee('Siswa Role')
            ->assertSee(route('student-attendances.submit', $occurrence), false);
        $this->actingAs($teacherUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Input Absensi')
            ->assertSee(route('student-attendances.index'), false);

        $this->actingAs($this->admin)
            ->get(route('student-attendances.index'))
            ->assertOk()
            ->assertSee('Mapel ROLE')
            ->assertSee(route('student-attendances.entry', $occurrence), false);
        $this->actingAs($this->admin)
            ->get(route('student-attendances.entry', $occurrence))
            ->assertOk()
            ->assertSee('Kirim Absensi');

        foreach (['principal', 'curriculum'] as $role) {
            $viewer = User::factory()->create();
            $viewer->assignRole($role);

            $this->actingAs($viewer)
                ->get(route('student-attendances.index'))
                ->assertOk()
                ->assertSee('Mapel ROLE');
            $this->actingAs($viewer)
                ->get(route('student-attendances.entry', $occurrence))
                ->assertOk()
                ->assertSee('akses baca-saja')
                ->assertDontSee(route('student-attendances.submit', $occurrence), false);
            $this->actingAs($viewer)
                ->post(route('student-attendances.draft', $occurrence), $this->payloadFor([$student]))
                ->assertForbidden();
            $this->actingAs($viewer)
                ->post(route('student-attendances.submit', $occurrence), $this->payloadFor([$student]))
                ->assertForbidden();
            $this->actingAs($viewer)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee('Input Absensi');
        }

        $unauthorized = User::factory()->create();

        $this->actingAs($unauthorized)
            ->get(route('student-attendances.index'))
            ->assertForbidden();
        $this->actingAs($unauthorized)
            ->get(route('student-attendances.entry', $occurrence))
            ->assertForbidden();
        $this->actingAs($unauthorized)
            ->post(route('student-attendances.submit', $occurrence), $this->payloadFor([$student]))
            ->assertForbidden();
        $this->actingAs($unauthorized)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Input Absensi');

        $this->assertDatabaseCount('student_attendances', 0);

        $this->actingAs($this->admin)
            ->post(route('student-attendances.submit', $occurrence), $this->payloadFor([$student]))
            ->assertRedirect(route('student-attendances.entry', $occurrence));

        $this->assertDatabaseCount('student_attendances', 1);
        $this->assertSame('completed', $occurrence->fresh()->status);
    }

    public function test_attendance_entry_ui_shows_roster_controls_notes_and_submit_confirmation(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Ui');
        $occurrence = $this->makeOccurrence($teacher, 'UI');
        $student = $this->student('Siswa Ui');
        $this->enroll($student, $occurrence->schoolClass);

        $response = $this->actingAs($teacherUser)->get(route('student-attendances.entry', $occurrence));

        $response->assertOk();
        $response->assertSee('Kelas UI');
        $response->assertSee('Mapel UI');
        $response->assertSee('Siswa Ui');
        $response->assertSee($student->nis);
        $response->assertSee('Tandai Semua Hadir');
        $response->assertSee('Simpan Draft');
        $response->assertSee('Kirim Absensi');
        $response->assertSee('Kirim absensi sesi ini?', false);
        $response->assertSee(route('student-attendances.draft', $occurrence), false);
        $response->assertSee(route('student-attendances.submit', $occurrence), false);
        $response->assertSee('name="students['.$student->id.'][status]"', false);
        $response->assertSee('name="students['.$student->id.'][notes]"', false);
        $response->assertSee('Hadir');
        $response->assertSee('Sakit');
        $response->assertSee('Izin');
        $response->assertSee('Alpa');
        $response->assertSee('Terlambat');
        $response->assertSee('Dispensasi');
        $response->assertSee('value="present"', false);
    }

    public function test_cancelled_occurrence_shows_reason_and_cannot_be_attended(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Batal');
        $occurrence = $this->makeOccurrence(
            $teacher,
            'BATAL',
            '2026-12-25',
            'cancelled',
            'Kegiatan guru'
        );
        $student = $this->student('Siswa Batal');
        $this->enroll($student, $occurrence->schoolClass);

        $this->actingAs($teacherUser)
            ->get(route('student-attendances.entry', $occurrence))
            ->assertOk()
            ->assertSee('Sesi dibatalkan')
            ->assertSee('Kegiatan guru')
            ->assertDontSee(route('student-attendances.submit', $occurrence), false)
            ->assertDontSee('Kirim Absensi');

        $this->actingAs($teacherUser)
            ->from(route('student-attendances.entry', $occurrence))
            ->post(route('student-attendances.submit', $occurrence), $this->payloadFor([$student]))
            ->assertRedirect(route('student-attendances.entry', $occurrence))
            ->assertSessionHasErrors('attendance');

        $this->assertDatabaseCount('student_attendances', 0);
        $this->assertSame('cancelled', $occurrence->fresh()->status);
    }
}
