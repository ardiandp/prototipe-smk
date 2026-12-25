<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\PeriodSlot;
use App\Models\Schedule;
use App\Models\ScheduleConfig;
use App\Models\ScheduleVersion;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\TeacherAvailability;
use App\Models\User;
use App\Services\SchedulePublicationService;
use App\Services\ScheduleValidator;
use Database\Seeders\PeriodSlotSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SchoolDaySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManualScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(SchoolDaySeeder::class);
        $this->seed(PeriodSlotSeeder::class);
    }

    private function userWithRole(string $roleName): User
    {
        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }

    /**
     * @return array{academicYear: AcademicYear, semester: Semester, config: ScheduleConfig, version: ScheduleVersion}
     */
    private function scheduleContext(string $name = 'Jadwal Pelajaran Reguler'): array
    {
        $academicYear = AcademicYear::factory()->create(['status' => 'active']);
        $semester = Semester::factory()->create([
            'academic_year_id' => $academicYear->id,
            'status' => 'active',
        ]);
        $config = ScheduleConfig::factory()->active()->create([
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'name' => $name,
        ]);
        $version = ScheduleVersion::factory()->create([
            'schedule_config_id' => $config->id,
            'version_number' => 1,
            'status' => 'draft',
        ]);

        return compact('academicYear', 'semester', 'config', 'version');
    }

    private function slot(int $periodNumber): PeriodSlot
    {
        return PeriodSlot::query()
            ->where('period_number', $periodNumber)
            ->firstOrFail();
    }

    private function makeAssignment(
        AcademicYear $academicYear,
        Semester $semester,
        ?Teacher $teacher = null,
        ?SchoolClass $schoolClass = null,
        ?Subject $subject = null,
        string $status = 'active'
    ): TeacherAssignment {
        return TeacherAssignment::query()->create([
            'teacher_id' => ($teacher ?? Teacher::factory()->create())->id,
            'subject_id' => ($subject ?? Subject::factory()->create())->id,
            'class_id' => ($schoolClass ?? SchoolClass::factory()->create(['capacity' => 32]))->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'allocated_hours' => 4,
            'status' => $status,
        ]);
    }

    private function makeClassroom(int $capacity = 32, bool $status = true): Classroom
    {
        return Classroom::factory()->create([
            'capacity' => $capacity,
            'status' => $status,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function scheduleAttributes(
        ScheduleVersion $version,
        TeacherAssignment $assignment,
        Classroom $classroom,
        int $startPeriod,
        int $endPeriod,
        int $dayOfWeek = 1
    ): array {
        $startSlot = $this->slot($startPeriod);
        $endSlot = $this->slot($endPeriod);

        return [
            'schedule_version_id' => $version->id,
            'teacher_assignment_id' => $assignment->id,
            'class_id' => $assignment->class_id,
            'teacher_id' => $assignment->teacher_id,
            'subject_id' => $assignment->subject_id,
            'classroom_id' => $classroom->id,
            'day_of_week' => $dayOfWeek,
            'start_period_slot_id' => $startSlot->id,
            'end_period_slot_id' => $endSlot->id,
            'status' => 'draft',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(
        ScheduleVersion $version,
        TeacherAssignment $assignment,
        Classroom $classroom,
        int $startPeriod,
        int $endPeriod,
        int $dayOfWeek = 1
    ): array {
        $attributes = $this->scheduleAttributes($version, $assignment, $classroom, $startPeriod, $endPeriod, $dayOfWeek);

        return [
            'schedule_version_id' => $attributes['schedule_version_id'],
            'teacher_assignment_id' => $attributes['teacher_assignment_id'],
            'classroom_id' => $attributes['classroom_id'],
            'day_of_week' => $attributes['day_of_week'],
            'start_period_slot_id' => $attributes['start_period_slot_id'],
            'end_period_slot_id' => $attributes['end_period_slot_id'],
        ];
    }

    public function test_guest_is_redirected_from_schedule_pages(): void
    {
        $context = $this->scheduleContext();
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $classroom = $this->makeClassroom();
        $schedule = Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $assignment, $classroom, 2, 2)
        );
        $payload = $this->payload($context['version'], $assignment, $classroom, 3, 3);

        $this->get(route('schedules.index'))->assertRedirect(route('login'));
        $this->get(route('schedules.conflicts'))->assertRedirect(route('login'));
        $this->get(route('schedules.create'))->assertRedirect(route('login'));
        $this->get(route('schedules.edit', $schedule))->assertRedirect(route('login'));
        $this->post(route('schedules.store'), $payload)->assertRedirect(route('login'));
        $this->put(route('schedules.update', $schedule), $payload)->assertRedirect(route('login'));
        $this->delete(route('schedules.destroy', $schedule))->assertRedirect(route('login'));

        $this->assertDatabaseCount('schedules', 1);
    }

    public function test_teacher_and_homeroom_teacher_cannot_access_or_mutate_schedules(): void
    {
        $context = $this->scheduleContext();
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $classroom = $this->makeClassroom();
        $schedule = Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $assignment, $classroom, 2, 2)
        );

        foreach (['teacher', 'homeroom_teacher'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)->get(route('schedules.index'))->assertForbidden();
            $this->actingAs($user)->get(route('schedules.conflicts'))->assertForbidden();
            $this->actingAs($user)->get(route('schedules.create'))->assertForbidden();
            $this->actingAs($user)->get(route('schedules.edit', $schedule))->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $classroom, 3, 3))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('schedules.update', $schedule), $this->payload($context['version'], $assignment, $classroom, 4, 4))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('schedules.destroy', $schedule))->assertForbidden();
        }

        $this->assertDatabaseCount('schedules', 1);
        $this->assertDatabaseHas('schedules', [
            'id' => $schedule->id,
            'start_period_slot_id' => $this->slot(2)->id,
        ]);
    }

    public function test_principal_and_curriculum_can_view_schedules_but_cannot_mutate_them(): void
    {
        $context = $this->scheduleContext();
        $teacher = Teacher::factory()->create(['full_name' => 'Guru Jadwal Pandang']);
        $subject = Subject::factory()->create(['name' => 'Matematika Pandang']);
        $class = SchoolClass::factory()->create(['name' => 'X RPL Pandang', 'capacity' => 32]);
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester'], $teacher, $class, $subject);
        $classroom = $this->makeClassroom();
        $classroom->update(['name' => 'Ruang Pandang']);
        $schedule = Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $assignment, $classroom, 2, 2)
        );

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->get(route('schedules.index', ['schedule_version_id' => $context['version']->id]))
                ->assertOk()
                ->assertSee('Guru Jadwal Pandang')
                ->assertSee('Matematika Pandang')
                ->assertSee('X RPL Pandang')
                ->assertSee('Ruang Pandang');

            $this->actingAs($user)
                ->get(route('schedules.conflicts', ['schedule_version_id' => $context['version']->id]))
                ->assertOk()
                ->assertSee('Validasi Konflik Jadwal');

            $this->actingAs($user)->get(route('schedules.create'))->assertForbidden();
            $this->actingAs($user)->get(route('schedules.edit', $schedule))->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $classroom, 3, 3))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('schedules.update', $schedule), $this->payload($context['version'], $assignment, $classroom, 4, 4))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('schedules.destroy', $schedule))->assertForbidden();
        }

        $this->assertDatabaseCount('schedules', 1);
        $this->assertDatabaseHas('schedules', [
            'id' => $schedule->id,
            'start_period_slot_id' => $this->slot(2)->id,
        ]);
    }

    public function test_admin_can_create_view_update_and_delete_weekly_schedule(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $teacher = Teacher::factory()->create(['full_name' => 'Guru Jadwal Admin']);
        $subject = Subject::factory()->create(['name' => 'Informatika Admin', 'code' => 'INF-ADM']);
        $class = SchoolClass::factory()->create(['name' => 'XI RPL Admin', 'capacity' => 32]);
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester'], $teacher, $class, $subject);
        $classroom = $this->makeClassroom(32);
        $classroom->update(['name' => 'Ruang Admin']);
        $otherRoom = $this->makeClassroom(32);
        $otherRoom->update(['name' => 'Ruang Kedua Admin']);

        $this->actingAs($admin)
            ->get(route('schedules.create', ['schedule_version_id' => $context['version']->id]))
            ->assertOk()
            ->assertSee('Tambah Jadwal Mingguan')
            ->assertSee('Guru Jadwal Admin')
            ->assertSee('Informatika Admin')
            ->assertSee('Ruang Admin');

        $this->actingAs($admin)
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $classroom, 2, 3, 1))
            ->assertRedirect(route('schedules.index', ['schedule_version_id' => $context['version']->id]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Jadwal mingguan berhasil ditambahkan.');

        $schedule = Schedule::query()->firstOrFail();

        $this->assertDatabaseHas('schedules', [
            'id' => $schedule->id,
            'schedule_version_id' => $context['version']->id,
            'teacher_assignment_id' => $assignment->id,
            'class_id' => $class->id,
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'classroom_id' => $classroom->id,
            'day_of_week' => 1,
            'start_period_slot_id' => $this->slot(2)->id,
            'end_period_slot_id' => $this->slot(3)->id,
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->get(route('schedules.index', ['schedule_version_id' => $context['version']->id]))
            ->assertOk()
            ->assertSee('Jadwal Mingguan')
            ->assertSee('Senin')
            ->assertSee('Informatika Admin')
            ->assertSee('XI RPL Admin')
            ->assertSee('Guru Jadwal Admin')
            ->assertSee('Ruang Admin')
            ->assertSee('Jam ke-2-3')
            ->assertSee('Draft');

        $this->actingAs($admin)
            ->get(route('schedules.edit', $schedule))
            ->assertOk()
            ->assertSee('Ubah Jadwal Mingguan')
            ->assertSee('Guru Jadwal Admin')
            ->assertSee('Ruang Kedua Admin');

        $this->actingAs($admin)
            ->put(route('schedules.update', $schedule), $this->payload($context['version'], $assignment, $otherRoom, 2, 3, 2))
            ->assertRedirect(route('schedules.index', ['schedule_version_id' => $context['version']->id]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Jadwal mingguan berhasil diperbarui.');

        $schedule->refresh();
        $this->assertSame(2, $schedule->day_of_week);
        $this->assertSame($otherRoom->id, $schedule->classroom_id);
        $this->assertSame($assignment->teacher_id, $schedule->teacher_id);

        $this->actingAs($admin)
            ->delete(route('schedules.destroy', $schedule))
            ->assertRedirect(route('schedules.index', ['schedule_version_id' => $context['version']->id]))
            ->assertSessionHas('success', 'Jadwal mingguan berhasil dihapus.');

        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }

    public function test_schedule_payload_rejects_invalid_references_inactive_records_and_insufficient_room_capacity(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $room = $this->makeClassroom(32);

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), [])
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors([
                'schedule_version_id',
                'teacher_assignment_id',
                'classroom_id',
                'day_of_week',
                'start_period_slot_id',
                'end_period_slot_id',
            ]);

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 2, 2, 8))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('day_of_week');

        $smallRoom = $this->makeClassroom(24);
        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $smallRoom, 2, 2))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('classroom_id');

        $inactiveRoom = $this->makeClassroom(32, false);
        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $inactiveRoom, 2, 2))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('classroom_id');

        $inactiveAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            status: 'inactive'
        );
        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $inactiveAssignment, $room, 2, 2))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('teacher_assignment_id');

        $otherYear = AcademicYear::factory()->create(['name' => '2025/2026', 'status' => 'closed']);
        $otherSemester = Semester::factory()->create([
            'academic_year_id' => $otherYear->id,
            'name' => 'Ganjil',
        ]);
        $otherPeriodAssignment = $this->makeAssignment($otherYear, $otherSemester);
        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $otherPeriodAssignment, $room, 2, 2))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('teacher_assignment_id');

        $this->assertDatabaseCount('schedules', 0);
    }

    public function test_schedule_rejects_inverted_break_spanning_and_inactive_slots(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $room = $this->makeClassroom(32);

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 4, 2))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('end_period_slot_id');

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 5, 5))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('start_period_slot_id');

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 2, 5))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('end_period_slot_id');

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 4, 6))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('end_period_slot_id');

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 1, 1))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('start_period_slot_id');

        $this->slot(3)->update(['is_active' => false]);
        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 3, 3))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('start_period_slot_id');

        $this->assertDatabaseCount('schedules', 0);
    }

    public function test_teacher_overlap_is_rejected_across_classes_and_rooms(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $teacher = Teacher::factory()->create();
        $firstAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            $teacher,
            SchoolClass::factory()->create(['capacity' => 32]),
            Subject::factory()->create()
        );
        $secondAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            $teacher,
            SchoolClass::factory()->create(['capacity' => 32]),
            Subject::factory()->create()
        );
        $firstRoom = $this->makeClassroom(32);
        $secondRoom = $this->makeClassroom(32);

        Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $firstAssignment, $firstRoom, 2, 3, 1)
        );

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $secondAssignment, $secondRoom, 3, 4, 1))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('teacher_assignment_id');

        $this->assertDatabaseCount('schedules', 1);
    }

    public function test_class_overlap_is_rejected(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $class = SchoolClass::factory()->create(['capacity' => 32]);
        $firstAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            Teacher::factory()->create(),
            $class,
            Subject::factory()->create()
        );
        $secondAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            Teacher::factory()->create(),
            $class,
            Subject::factory()->create()
        );
        $firstRoom = $this->makeClassroom(32);
        $secondRoom = $this->makeClassroom(32);

        Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $firstAssignment, $firstRoom, 2, 3, 1)
        );

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $secondAssignment, $secondRoom, 3, 4, 1))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('class_id');

        $this->assertDatabaseCount('schedules', 1);
    }

    public function test_room_overlap_is_rejected(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $firstAssignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $secondAssignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $room = $this->makeClassroom(32);

        Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $firstAssignment, $room, 2, 3, 1)
        );

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $secondAssignment, $room, 3, 4, 1))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('classroom_id');

        $this->assertDatabaseCount('schedules', 1);
    }

    public function test_adjacent_slots_and_other_schedule_versions_are_allowed(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $room = $this->makeClassroom(32);

        Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $assignment, $room, 2, 3, 1)
        );

        $this->actingAs($admin)
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 4, 4, 1))
            ->assertRedirect(route('schedules.index', ['schedule_version_id' => $context['version']->id]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 2, 3, 2))
            ->assertRedirect(route('schedules.index', ['schedule_version_id' => $context['version']->id]))
            ->assertSessionHasNoErrors();

        $secondVersion = ScheduleVersion::factory()->create([
            'schedule_config_id' => $context['config']->id,
            'version_number' => 2,
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->post(route('schedules.store'), $this->payload($secondVersion, $assignment, $room, 2, 3, 1))
            ->assertRedirect(route('schedules.index', ['schedule_version_id' => $secondVersion->id]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('schedules', 4);
        $this->assertDatabaseHas('schedules', [
            'schedule_version_id' => $secondVersion->id,
            'teacher_assignment_id' => $assignment->id,
            'day_of_week' => 1,
            'start_period_slot_id' => $this->slot(2)->id,
            'end_period_slot_id' => $this->slot(3)->id,
        ]);
    }

    public function test_update_excludes_itself_from_overlap_and_rejects_conflicts_with_other_entries(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $firstAssignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $secondAssignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $firstRoom = $this->makeClassroom(32);
        $secondRoom = $this->makeClassroom(32);

        $first = Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $firstAssignment, $firstRoom, 2, 2, 1)
        );
        $second = Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $secondAssignment, $secondRoom, 4, 4, 1)
        );

        $this->actingAs($admin)
            ->put(route('schedules.update', $first), $this->payload($context['version'], $firstAssignment, $firstRoom, 2, 3, 1))
            ->assertRedirect(route('schedules.index', ['schedule_version_id' => $context['version']->id]))
            ->assertSessionHasNoErrors();

        $first->refresh();
        $this->assertSame($this->slot(3)->id, $first->end_period_slot_id);

        $this->actingAs($admin)
            ->from(route('schedules.edit', $first))
            ->put(route('schedules.update', $first), $this->payload($context['version'], $secondAssignment, $firstRoom, 4, 4, 1))
            ->assertRedirect(route('schedules.edit', $first))
            ->assertSessionHasErrors(['teacher_assignment_id', 'class_id']);

        $first->refresh();
        $this->assertSame($firstAssignment->id, $first->teacher_assignment_id);
        $this->assertSame($this->slot(2)->id, $first->start_period_slot_id);
        $this->assertSame($this->slot(3)->id, $first->end_period_slot_id);
        $this->assertDatabaseCount('schedules', 2);
        $this->assertDatabaseHas('schedules', ['id' => $second->id]);
    }

    public function test_unavailable_teacher_slot_is_rejected_anywhere_in_schedule_range(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $room = $this->makeClassroom(32);

        TeacherAvailability::query()->create([
            'teacher_id' => $assignment->teacher_id,
            'day_of_week' => 1,
            'period_slot_id' => $this->slot(3)->id,
            'is_available' => false,
            'reason' => 'Rapat dinas',
        ]);

        $this->actingAs($admin)
            ->from(route('schedules.create'))
            ->post(route('schedules.store'), $this->payload($context['version'], $assignment, $room, 2, 4, 1))
            ->assertRedirect(route('schedules.create'))
            ->assertSessionHasErrors('teacher_assignment_id');

        $this->assertDatabaseCount('schedules', 0);
    }

    public function test_conflict_page_and_detector_report_overlaps_without_validating_direct_inserts(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $teacher = Teacher::factory()->create(['full_name' => 'Guru Bentrok']);
        $firstAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            $teacher,
            SchoolClass::factory()->create(['name' => 'Kelas Bentrok A', 'capacity' => 32]),
            Subject::factory()->create()
        );
        $secondAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            Teacher::factory()->create(),
            SchoolClass::factory()->create(['name' => 'Kelas Bentrok B', 'capacity' => 32]),
            Subject::factory()->create()
        );
        $thirdAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            $teacher,
            SchoolClass::factory()->create(['name' => 'Kelas Bentrok C', 'capacity' => 32]),
            Subject::factory()->create()
        );
        $sharedRoom = $this->makeClassroom(32);
        $sharedRoom->update(['name' => 'Ruang Bentrok']);
        $otherRoom = $this->makeClassroom(32);

        Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $firstAssignment, $sharedRoom, 2, 3, 1)
        );
        Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $secondAssignment, $sharedRoom, 3, 4, 1)
        );
        Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $thirdAssignment, $otherRoom, 2, 2, 1)
        );

        $conflicts = app(ScheduleValidator::class)->detectConflicts($context['version']->id);
        $types = array_column($conflicts, 'type');

        $this->assertContains('teacher', $types);
        $this->assertContains('room', $types);

        $this->actingAs($admin)
            ->get(route('schedules.conflicts', ['schedule_version_id' => $context['version']->id]))
            ->assertOk()
            ->assertSee('Bentrok Guru')
            ->assertSee('Bentrok Ruang')
            ->assertSee('Guru Bentrok')
            ->assertSee('Ruang Bentrok');

        $cleanVersion = ScheduleVersion::factory()->create([
            'schedule_config_id' => $context['config']->id,
            'version_number' => 2,
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->get(route('schedules.conflicts', ['schedule_version_id' => $cleanVersion->id]))
            ->assertOk()
            ->assertSee('Tidak ditemukan bentrok');
    }

    public function test_referenced_schedule_records_cannot_be_deleted(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $classroom = $this->makeClassroom(32);
        $schedule = Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $assignment, $classroom, 2, 3, 1)
        );

        $this->actingAs($admin)
            ->from(route('schedule-configs.show', $context['config']))
            ->delete(route('schedule-versions.destroy', $context['version']))
            ->assertRedirect(route('schedule-configs.show', $context['config']))
            ->assertSessionHasErrors('schedule_version');
        $this->assertDatabaseHas('schedule_versions', ['id' => $context['version']->id]);

        $this->actingAs($admin)
            ->from(route('teacher-assignments.index'))
            ->delete(route('teacher-assignments.destroy', $assignment))
            ->assertRedirect(route('teacher-assignments.index'))
            ->assertSessionHasErrors('teacher_assignment');
        $this->assertDatabaseHas('teacher_assignments', ['id' => $assignment->id]);

        $this->actingAs($admin)
            ->from(route('classes.index'))
            ->delete(route('classes.destroy', $assignment->schoolClass))
            ->assertRedirect(route('classes.index'))
            ->assertSessionHasErrors('class');
        $this->assertDatabaseHas('classes', ['id' => $assignment->class_id]);

        $this->actingAs($admin)
            ->from(route('classrooms.index'))
            ->delete(route('classrooms.destroy', $classroom))
            ->assertRedirect(route('classrooms.index'))
            ->assertSessionHasErrors('classroom');
        $this->assertDatabaseHas('classrooms', ['id' => $classroom->id]);

        $this->actingAs($admin)
            ->from(route('period-slots.index'))
            ->delete(route('period-slots.destroy', $this->slot(2)))
            ->assertRedirect(route('period-slots.index'))
            ->assertSessionHasErrors('period_slot');
        $this->assertDatabaseHas('period_slots', ['id' => $this->slot(2)->id]);

        $this->actingAs($admin)
            ->from(route('subjects.index'))
            ->delete(route('subjects.destroy', $assignment->subject))
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHasErrors('subject');
        $this->assertDatabaseHas('subjects', ['id' => $assignment->subject_id]);

        $this->assertDatabaseHas('schedules', ['id' => $schedule->id]);
    }

    public function test_weekly_index_filters_and_scopes_entries_by_schedule_version(): void
    {
        $admin = $this->userWithRole('admin');
        $context = $this->scheduleContext();
        $firstAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            Teacher::factory()->create(['full_name' => 'Guru Filter Satu']),
            SchoolClass::factory()->create(['name' => 'Kelas Filter Satu', 'capacity' => 32]),
            Subject::factory()->create(['name' => 'Mapel Filter Satu', 'code' => 'MFS-1'])
        );
        $secondAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            Teacher::factory()->create(['full_name' => 'Guru Filter Dua']),
            SchoolClass::factory()->create(['name' => 'Kelas Filter Dua', 'capacity' => 32]),
            Subject::factory()->create(['name' => 'Mapel Filter Dua', 'code' => 'MFD-2'])
        );
        $firstRoom = $this->makeClassroom(32);
        $secondRoom = $this->makeClassroom(32);

        Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $firstAssignment, $firstRoom, 2, 2, 1)
        );
        Schedule::query()->create(
            $this->scheduleAttributes($context['version'], $secondAssignment, $secondRoom, 3, 3, 2)
        );

        $secondVersion = ScheduleVersion::factory()->create([
            'schedule_config_id' => $context['config']->id,
            'version_number' => 2,
            'status' => 'draft',
        ]);
        Schedule::query()->create(
            $this->scheduleAttributes($secondVersion, $firstAssignment, $firstRoom, 4, 4, 3)
        );

        $this->actingAs($admin)
            ->get(route('schedules.index', ['schedule_version_id' => $context['version']->id]))
            ->assertOk()
            ->assertSee('Mapel Filter Satu')
            ->assertSee('Mapel Filter Dua')
            ->assertSee('2 entri jadwal ditampilkan');

        $this->actingAs($admin)
            ->get(route('schedules.index', [
                'schedule_version_id' => $context['version']->id,
                'class_id' => $firstAssignment->class_id,
            ]))
            ->assertOk()
            ->assertSee('Mapel Filter Satu')
            ->assertDontSee('Mapel Filter Dua');

        $this->actingAs($admin)
            ->get(route('schedules.index', [
                'schedule_version_id' => $context['version']->id,
                'day_of_week' => 2,
            ]))
            ->assertOk()
            ->assertSee('Mapel Filter Dua')
            ->assertDontSee('Mapel Filter Satu');

        $this->actingAs($admin)
            ->get(route('schedules.index', [
                'schedule_version_id' => $context['version']->id,
                'teacher_id' => $firstAssignment->teacher_id,
            ]))
            ->assertOk()
            ->assertSee('Mapel Filter Satu')
            ->assertDontSee('Mapel Filter Dua');

        $this->actingAs($admin)
            ->get(route('schedules.index', [
                'schedule_version_id' => $context['version']->id,
                'classroom_id' => $secondRoom->id,
            ]))
            ->assertOk()
            ->assertSee('Mapel Filter Dua')
            ->assertDontSee('Mapel Filter Satu');

        $this->actingAs($admin)
            ->get(route('schedules.index', [
                'schedule_version_id' => $context['version']->id,
                'q' => 'MFD-2',
            ]))
            ->assertOk()
            ->assertSee('Mapel Filter Dua')
            ->assertDontSee('Mapel Filter Satu');

        $this->actingAs($admin)
            ->get(route('schedules.index', ['schedule_version_id' => $secondVersion->id]))
            ->assertOk()
            ->assertSee('Mapel Filter Satu')
            ->assertDontSee('Mapel Filter Dua');
    }

    public function test_schedule_seeder_creates_published_valid_and_conflicting_draft_entries(): void
    {
        $this->seed();

        $publishedVersion = ScheduleVersion::query()
            ->where('status', 'published')
            ->whereHas('schedules')
            ->firstOrFail();
        $draftVersion = ScheduleVersion::query()
            ->where('status', 'draft')
            ->whereHas('schedules')
            ->firstOrFail();

        $this->assertGreaterThan(0, $publishedVersion->schedules()->count());
        $this->assertSame(0, $publishedVersion->schedules()->where('status', '!=', 'published')->count());
        $this->assertSame([], app(ScheduleValidator::class)->detectConflicts($publishedVersion->id));
        $this->assertSame([], app(SchedulePublicationService::class)->publicationErrors($publishedVersion));

        $this->assertGreaterThan(0, $draftVersion->schedules()->count());
        $this->assertSame(0, $draftVersion->schedules()->where('status', '!=', 'draft')->count());
        $this->assertNotSame([], app(ScheduleValidator::class)->detectConflicts($draftVersion->id));
        $this->assertNotSame([], app(SchedulePublicationService::class)->publicationErrors($draftVersion));
        $this->assertDatabaseHas('schedule_versions', [
            'id' => $draftVersion->id,
            'status' => 'draft',
            'published_by' => null,
            'published_at' => null,
        ]);
    }
}
