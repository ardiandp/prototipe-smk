<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\PeriodSlot;
use App\Models\Schedule;
use App\Models\ScheduleConfig;
use App\Models\ScheduleOccurrence;
use App\Models\ScheduleVersion;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\User;
use Database\Seeders\PeriodSlotSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SchoolDaySeeder;
use Database\Seeders\TeacherSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TeacherScheduleTest extends TestCase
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

    private function makeOccurrence(
        Teacher $teacher,
        string $suffix,
        string $subjectName,
        string $className,
        string $roomName,
        string $date,
        string $startAt = '07:45:00',
        string $endAt = '08:25:00',
        string $status = 'scheduled',
        ?string $cancellationReason = null
    ): ScheduleOccurrence {
        $subject = Subject::factory()->create([
            'code' => 'MP-'.$suffix,
            'name' => $subjectName,
        ]);
        $schoolClass = SchoolClass::factory()->create(['name' => $className]);
        $classroom = Classroom::factory()->create([
            'code' => 'RM-'.$suffix,
            'name' => $roomName,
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
            'start_at' => $startAt,
            'end_at' => $endAt,
            'teacher_id' => $teacher->id,
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'classroom_id' => $classroom->id,
            'status' => $status,
            'cancellation_reason' => $cancellationReason,
        ]);
    }

    public function test_guest_is_redirected_from_teacher_schedule_pages(): void
    {
        [, $teacher] = $this->linkedTeacher('teacher', 'Tamu');
        $occurrence = $this->makeOccurrence(
            $teacher,
            'TAMU',
            'Mapel Tamu',
            'Kelas Tamu',
            'Ruang Tamu',
            '2026-12-25'
        );

        $this->get(route('teacher-schedule.today'))->assertRedirect(route('login'));
        $this->get(route('teacher-schedule.weekly'))->assertRedirect(route('login'));
        $this->get(route('teacher-schedule.show', $occurrence))->assertRedirect(route('login'));
    }

    public function test_teacher_sees_only_own_sessions_today_with_attendance_state(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Utama');
        [, $otherTeacher] = $this->linkedTeacher('teacher', 'Lain');

        $scheduled = $this->makeOccurrence(
            $teacher,
            'OWN1',
            'Matematika Sendiri',
            'Kelas X Sendiri',
            'Ruang Sendiri',
            '2026-12-25'
        );
        $this->makeOccurrence(
            $teacher,
            'OWN2',
            'Mapel Selesai',
            'Kelas Selesai',
            'Ruang Selesai',
            '2026-12-25',
            '10:00:00',
            '10:40:00',
            'completed'
        );
        $this->makeOccurrence(
            $teacher,
            'OWN3',
            'Mapel Batal',
            'Kelas Batal',
            'Ruang Batal',
            '2026-12-25',
            '11:00:00',
            '11:40:00',
            'cancelled',
            'Kegiatan sekolah'
        );
        $otherOccurrence = $this->makeOccurrence(
            $otherTeacher,
            'OTHER',
            'Mapel Guru Lain',
            'Kelas Guru Lain',
            'Ruang Guru Lain',
            '2026-12-25'
        );
        $this->makeOccurrence(
            $teacher,
            'BESOK',
            'Mapel Besok',
            'Kelas Besok',
            'Ruang Besok',
            '2026-12-26'
        );

        $response = $this->actingAs($teacherUser)->get(route('teacher-schedule.today'));

        $response->assertOk();
        $response->assertSee('Jadwal Hari Ini');
        $response->assertSee('Guru Utama');
        $response->assertSee('Matematika Sendiri');
        $response->assertSee('Kelas X Sendiri');
        $response->assertSee('Ruang Sendiri');
        $response->assertSee('07:45 - 08:25');
        $response->assertSee('Belum Diabsen');
        $response->assertSee('Mapel Selesai');
        $response->assertSee('Sudah Diabsen');
        $response->assertSee('Mapel Batal');
        $response->assertSee('Dibatalkan');
        $response->assertSee('Kegiatan sekolah');
        $response->assertSee(route('teacher-schedule.show', $scheduled), false);
        $response->assertDontSee('Mapel Guru Lain');
        $response->assertDontSee('Kelas Guru Lain');
        $response->assertDontSee('Ruang Guru Lain');
        $response->assertDontSee(route('teacher-schedule.show', $otherOccurrence), false);
        $response->assertDontSee('Mapel Besok');
        $response->assertDontSee('Kelas Besok');
    }

    public function test_teacher_sees_only_own_sessions_in_weekly_view(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Mingguan');
        [, $otherTeacher] = $this->linkedTeacher('teacher', 'Mingguan Lain');

        $this->makeOccurrence(
            $teacher,
            'SENIN',
            'Mapel Senin Sendiri',
            'Kelas Senin',
            'Ruang Senin',
            '2026-12-21'
        );
        $this->makeOccurrence(
            $teacher,
            'JUMAT',
            'Mapel Jumat Sendiri',
            'Kelas Jumat',
            'Ruang Jumat',
            '2026-12-25'
        );
        $this->makeOccurrence(
            $otherTeacher,
            'RABU',
            'Mapel Rabu Guru Lain',
            'Kelas Rabu Lain',
            'Ruang Rabu Lain',
            '2026-12-23'
        );
        $this->makeOccurrence(
            $teacher,
            'DEPAN',
            'Mapel Pekan Depan',
            'Kelas Pekan Depan',
            'Ruang Pekan Depan',
            '2026-12-28'
        );

        $response = $this->actingAs($teacherUser)->get(route('teacher-schedule.weekly'));

        $response->assertOk();
        $response->assertSee('Jadwal Mingguan Saya');
        $response->assertSee('21/12/2026');
        $response->assertSee('27/12/2026');
        $response->assertSee('Mapel Senin Sendiri');
        $response->assertSee('Mapel Jumat Sendiri');
        $response->assertSee('Kelas Jumat');
        $response->assertDontSee('Mapel Rabu Guru Lain');
        $response->assertDontSee('Kelas Rabu Lain');
        $response->assertDontSee('Mapel Pekan Depan');

        $nextWeek = $this->actingAs($teacherUser)->get(route('teacher-schedule.weekly', ['week' => '2026-12-28']));

        $nextWeek->assertOk();
        $nextWeek->assertSee('Mapel Pekan Depan');
        $nextWeek->assertDontSee('Mapel Senin Sendiri');
        $nextWeek->assertDontSee('Mapel Rabu Guru Lain');

        $invalidWeek = $this->actingAs($teacherUser)->get(route('teacher-schedule.weekly', ['week' => 'bukan-tanggal']));

        $invalidWeek->assertOk();
        $invalidWeek->assertSee('21/12/2026');
        $invalidWeek->assertSee('Mapel Senin Sendiri');
    }

    public function test_teacher_can_open_own_occurrence_but_not_other_teachers_occurrence(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('teacher', 'Pemilik');
        [, $otherTeacher] = $this->linkedTeacher('teacher', 'Bukan Pemilik');

        $ownOccurrence = $this->makeOccurrence(
            $teacher,
            'OWN',
            'Mapel Pemilik',
            'Kelas Pemilik',
            'Ruang Pemilik',
            '2026-12-25'
        );
        $otherOccurrence = $this->makeOccurrence(
            $otherTeacher,
            'OTHER',
            'Mapel Bukan Pemilik',
            'Kelas Bukan Pemilik',
            'Ruang Bukan Pemilik',
            '2026-12-25'
        );

        $response = $this->actingAs($teacherUser)->get(route('teacher-schedule.show', $ownOccurrence));

        $response->assertOk();
        $response->assertSee('Detail Sesi');
        $response->assertSee('Mapel Pemilik');
        $response->assertSee('Kelas Pemilik');
        $response->assertSee('Ruang Pemilik');
        $response->assertSee('07:45 - 08:25');
        $response->assertSee('Belum Diabsen');

        $this->actingAs($teacherUser)
            ->get(route('teacher-schedule.show', $otherOccurrence))
            ->assertForbidden();
    }

    public function test_unlinked_teacher_account_sees_empty_state_and_cannot_open_session(): void
    {
        $user = User::factory()->create();
        $user->assignRole('teacher');
        [, $otherTeacher] = $this->linkedTeacher('teacher', 'Tertaut');
        $occurrence = $this->makeOccurrence(
            $otherTeacher,
            'TAUT',
            'Mapel Guru Tertaut',
            'Kelas Guru Tertaut',
            'Ruang Guru Tertaut',
            '2026-12-25'
        );

        $this->actingAs($user)
            ->get(route('teacher-schedule.today'))
            ->assertOk()
            ->assertSee('belum tertaut ke data guru')
            ->assertDontSee('Mapel Guru Tertaut');

        $this->actingAs($user)
            ->get(route('teacher-schedule.weekly'))
            ->assertOk()
            ->assertSee('belum tertaut ke data guru')
            ->assertDontSee('Mapel Guru Tertaut');

        $this->actingAs($user)
            ->get(route('teacher-schedule.show', $occurrence))
            ->assertForbidden();
    }

    public function test_role_access_and_teacher_navigation_follow_schedule_permission(): void
    {
        [$teacherUser, $teacher] = $this->linkedTeacher('homeroom_teacher', 'Wali');
        $occurrence = $this->makeOccurrence(
            $teacher,
            'WALI',
            'Mapel Wali',
            'Kelas Wali',
            'Ruang Wali',
            '2026-12-25'
        );

        $this->actingAs($teacherUser)->get(route('teacher-schedule.today'))->assertOk()->assertSee('Mapel Wali');
        $this->actingAs($teacherUser)->get(route('teacher-schedule.weekly'))->assertOk();
        $this->actingAs($teacherUser)->get(route('teacher-schedule.show', $occurrence))->assertOk();

        $this->actingAs($teacherUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Absensi')
            ->assertSee('Jadwal Hari Ini')
            ->assertSee(route('teacher-schedule.today'), false);

        $this->actingAs($this->admin)->get(route('teacher-schedule.today'))->assertOk();
        $this->actingAs($this->admin)->get(route('teacher-schedule.weekly'))->assertOk();

        foreach (['principal', 'curriculum'] as $role) {
            $user = User::factory()->create();
            $user->assignRole($role);

            $this->actingAs($user)->get(route('teacher-schedule.today'))->assertForbidden();
            $this->actingAs($user)->get(route('teacher-schedule.weekly'))->assertForbidden();
            $this->actingAs($user)->get(route('teacher-schedule.show', $occurrence))->assertForbidden();
            $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertDontSee('Jadwal Hari Ini');
        }
    }

    public function test_teacher_seeder_creates_linked_demo_teacher_accounts(): void
    {
        $this->seed(TeacherSeeder::class);

        $teacherUser = User::query()->where('email', 'guru.a@example.test')->firstOrFail();
        $teacher = Teacher::query()->where('employee_number', 'PEG-0001')->firstOrFail();
        $homeroomUser = User::query()->where('email', 'wali.kelas@example.test')->firstOrFail();

        $this->assertSame($teacher->id, $teacherUser->teacher?->id);
        $this->assertTrue($teacherUser->hasRole('teacher'));
        $this->assertTrue($homeroomUser->hasRole('homeroom_teacher'));
        $this->assertNotNull($homeroomUser->teacher);

        $this->actingAs($teacherUser)
            ->get(route('teacher-schedule.today'))
            ->assertOk()
            ->assertSee($teacher->full_name);
    }
}
