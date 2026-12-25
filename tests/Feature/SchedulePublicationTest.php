<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AuditLog;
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

class SchedulePublicationTest extends TestCase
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
     * @return array{academicYear: AcademicYear, semester: Semester, config: ScheduleConfig}
     */
    private function context(string $name = 'Jadwal Pelajaran Reguler'): array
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

        return compact('academicYear', 'semester', 'config');
    }

    private function makeVersion(ScheduleConfig $config, string $status = 'draft', int $number = 1): ScheduleVersion
    {
        $factory = ScheduleVersion::factory();

        return match ($status) {
            'review' => $factory->review()->create([
                'schedule_config_id' => $config->id,
                'version_number' => $number,
            ]),
            'published' => $factory->published()->create([
                'schedule_config_id' => $config->id,
                'version_number' => $number,
            ]),
            'archived' => $factory->archived()->create([
                'schedule_config_id' => $config->id,
                'version_number' => $number,
            ]),
            default => $factory->create([
                'schedule_config_id' => $config->id,
                'version_number' => $number,
                'status' => 'draft',
            ]),
        };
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

    private function makeClassroom(string $name = 'Ruang Jadwal', int $capacity = 32, bool $status = true): Classroom
    {
        return Classroom::factory()->create([
            'name' => $name,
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
        int $startPeriod = 2,
        int $endPeriod = 2,
        int $dayOfWeek = 1,
        string $status = 'draft'
    ): array {
        return [
            'schedule_version_id' => $version->id,
            'teacher_assignment_id' => $assignment->id,
            'class_id' => $assignment->class_id,
            'teacher_id' => $assignment->teacher_id,
            'subject_id' => $assignment->subject_id,
            'classroom_id' => $classroom->id,
            'day_of_week' => $dayOfWeek,
            'start_period_slot_id' => $this->slot($startPeriod)->id,
            'end_period_slot_id' => $this->slot($endPeriod)->id,
            'status' => $status,
        ];
    }

    private function createSchedule(
        ScheduleVersion $version,
        TeacherAssignment $assignment,
        Classroom $classroom,
        int $startPeriod = 2,
        int $endPeriod = 2,
        int $dayOfWeek = 1,
        string $status = 'draft'
    ): Schedule {
        return Schedule::query()->create(
            $this->scheduleAttributes($version, $assignment, $classroom, $startPeriod, $endPeriod, $dayOfWeek, $status)
        );
    }

    /**
     * @return array{0: array{academicYear: AcademicYear, semester: Semester, config: ScheduleConfig}, 1: ScheduleVersion, 2: Schedule, 3: User}
     */
    private function validDraftScenario(string $status = 'draft', int $versionNumber = 1): array
    {
        $context = $this->context();
        $admin = $this->userWithRole('admin');
        $version = $this->makeVersion($context['config'], $status, $versionNumber);
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $schedule = $this->createSchedule($version, $assignment, $this->makeClassroom());

        return [$context, $version, $schedule, $admin];
    }

    public function test_guest_is_redirected_from_schedule_publication_routes(): void
    {
        [$context, $version, , $admin] = $this->validDraftScenario('published');
        $reviewVersion = $this->makeVersion($context['config'], 'review', 2);
        $draftVersion = $this->makeVersion($context['config'], 'draft', 3);
        $publishedVersion = $version;

        $this->get(route('schedule-versions.publish-confirm', $reviewVersion))->assertRedirect(route('login'));
        $this->post(route('schedule-versions.submit-review', $draftVersion))->assertRedirect(route('login'));
        $this->post(route('schedule-versions.return-to-draft', $reviewVersion))->assertRedirect(route('login'));
        $this->post(route('schedule-versions.publish', $reviewVersion))->assertRedirect(route('login'));
        $this->post(route('schedule-versions.archive', $publishedVersion))->assertRedirect(route('login'));

        $this->assertDatabaseHas('schedule_versions', ['id' => $draftVersion->id, 'status' => 'draft']);
        $this->assertDatabaseHas('schedule_versions', ['id' => $reviewVersion->id, 'status' => 'review']);
        $this->assertDatabaseHas('schedule_versions', ['id' => $publishedVersion->id, 'status' => 'published']);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_unauthorized_roles_cannot_review_publish_or_archive_schedule_versions(): void
    {
        [$context, $publishedVersion] = $this->validDraftScenario('published');
        $draftVersion = $this->makeVersion($context['config'], 'draft', 2);
        $reviewVersion = $this->makeVersion($context['config'], 'review', 3);

        foreach (['teacher', 'homeroom_teacher', 'principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->post(route('schedule-versions.submit-review', $draftVersion))
                ->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-versions.return-to-draft', $reviewVersion))
                ->assertForbidden();
            $this->actingAs($user)
                ->get(route('schedule-versions.publish-confirm', $reviewVersion))
                ->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-versions.publish', $reviewVersion))
                ->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-versions.archive', $publishedVersion))
                ->assertForbidden();
        }

        $this->assertDatabaseHas('schedule_versions', ['id' => $draftVersion->id, 'status' => 'draft']);
        $this->assertDatabaseHas('schedule_versions', ['id' => $reviewVersion->id, 'status' => 'review']);
        $this->assertDatabaseHas('schedule_versions', ['id' => $publishedVersion->id, 'status' => 'published']);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_admin_can_submit_version_for_review_and_return_it_to_draft(): void
    {
        [, $version, , $admin] = $this->validDraftScenario();

        $this->actingAs($admin)
            ->from(route('schedule-configs.show', $version->schedule_config_id))
            ->post(route('schedule-versions.submit-review', $version))
            ->assertRedirect(route('schedule-configs.show', $version->schedule_config_id))
            ->assertSessionHasNoErrors();

        $version->refresh();
        $this->assertSame('review', $version->status);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'schedule_version.submitted_review',
            'entity_type' => 'schedule_version',
            'entity_id' => $version->id,
        ]);

        $submitLog = AuditLog::query()->where('action', 'schedule_version.submitted_review')->firstOrFail();
        $this->assertSame('draft', $submitLog->old_values['status']);
        $this->assertSame('review', $submitLog->new_values['status']);

        $this->actingAs($admin)
            ->post(route('schedule-versions.submit-review', $version))
            ->assertSessionHasErrors('status');
        $this->assertSame('review', $version->fresh()->status);

        $this->actingAs($admin)
            ->from(route('schedule-configs.show', $version->schedule_config_id))
            ->post(route('schedule-versions.return-to-draft', $version))
            ->assertRedirect(route('schedule-configs.show', $version->schedule_config_id))
            ->assertSessionHasNoErrors();

        $version->refresh();
        $this->assertSame('draft', $version->status);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'schedule_version.returned_to_draft',
            'entity_type' => 'schedule_version',
            'entity_id' => $version->id,
        ]);
    }

    public function test_empty_draft_cannot_be_submitted_for_review_or_published(): void
    {
        $context = $this->context();
        $admin = $this->userWithRole('admin');
        $version = $this->makeVersion($context['config']);

        $this->actingAs($admin)
            ->from(route('schedule-configs.show', $context['config']->id))
            ->post(route('schedule-versions.submit-review', $version))
            ->assertRedirect(route('schedule-configs.show', $context['config']->id))
            ->assertSessionHasErrors('publication');
        $this->assertSame('draft', $version->fresh()->status);

        $this->actingAs($admin)
            ->post(route('schedule-versions.publish', $version))
            ->assertSessionHasErrors('status');
        $this->assertSame('draft', $version->fresh()->status);
        $this->assertNull($version->fresh()->published_at);
        $this->assertNull($version->fresh()->published_by);

        $this->actingAs($admin)
            ->get(route('schedule-versions.publish-confirm', $version))
            ->assertRedirect(route('schedule-configs.show', $context['config']->id))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_conflicting_draft_cannot_be_published_and_confirmation_shows_validation_errors(): void
    {
        $context = $this->context();
        $admin = $this->userWithRole('admin');
        $version = $this->makeVersion($context['config'], 'draft', 1);
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $room = $this->makeClassroom();

        $this->createSchedule($version, $assignment, $room, 2, 2, 1);
        $this->createSchedule($version, $assignment, $room, 2, 2, 1);

        $this->actingAs($admin)
            ->post(route('schedule-versions.submit-review', $version))
            ->assertSessionHasNoErrors();
        $this->assertSame('review', $version->fresh()->status);

        $this->actingAs($admin)
            ->get(route('schedule-versions.publish-confirm', $version))
            ->assertOk()
            ->assertSee('Konfirmasi Publikasi Jadwal')
            ->assertSee('v1')
            ->assertSee('belum dapat dipublikasikan')
            ->assertSee('Bentrok Guru')
            ->assertDontSee('Ya, Publikasikan v1');

        $this->actingAs($admin)
            ->from(route('schedule-configs.show', $context['config']->id))
            ->post(route('schedule-versions.publish', $version))
            ->assertRedirect(route('schedule-configs.show', $context['config']->id))
            ->assertSessionHasErrors('publication');

        $version->refresh();
        $this->assertSame('review', $version->status);
        $this->assertNull($version->published_by);
        $this->assertNull($version->published_at);
        $this->assertSame(0, $version->schedules()->where('status', 'published')->count());
        $this->assertDatabaseMissing('audit_logs', ['action' => 'schedule_version.published']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'schedule_version.submitted_review']);
    }

    public function test_schedule_with_structural_errors_cannot_be_published(): void
    {
        $context = $this->context();
        $admin = $this->userWithRole('admin');
        $room = $this->makeClassroom();

        $cases = [
            'inactive assignment' => function (int $versionNumber) use ($context, $room): ScheduleVersion {
                $version = $this->makeVersion($context['config'], 'review', $versionNumber);
                $assignment = $this->makeAssignment($context['academicYear'], $context['semester'], status: 'inactive');
                $this->createSchedule($version, $assignment, $room);

                return $version;
            },
            'classroom capacity' => function (int $versionNumber) use ($context): ScheduleVersion {
                $version = $this->makeVersion($context['config'], 'review', $versionNumber);
                $class = SchoolClass::factory()->create(['capacity' => 32]);
                $assignment = $this->makeAssignment($context['academicYear'], $context['semester'], schoolClass: $class);
                $this->createSchedule($version, $assignment, $this->makeClassroom('Ruang Kecil', 20));

                return $version;
            },
            'unavailable teacher' => function (int $versionNumber) use ($context, $room): ScheduleVersion {
                $version = $this->makeVersion($context['config'], 'review', $versionNumber);
                $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
                TeacherAvailability::query()->create([
                    'teacher_id' => $assignment->teacher_id,
                    'day_of_week' => 1,
                    'period_slot_id' => $this->slot(2)->id,
                    'is_available' => false,
                    'reason' => 'Rapat guru',
                ]);
                $this->createSchedule($version, $assignment, $room);

                return $version;
            },
            'break period slot' => function (int $versionNumber) use ($context, $room): ScheduleVersion {
                $version = $this->makeVersion($context['config'], 'review', $versionNumber);
                $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
                $this->createSchedule($version, $assignment, $room, 5, 5);

                return $version;
            },
        ];

        $versionNumber = 1;

        foreach ($cases as $label => $factory) {
            $version = $factory($versionNumber++);

            $this->actingAs($admin)
                ->from(route('schedule-configs.show', $context['config']->id))
                ->post(route('schedule-versions.publish', $version))
                ->assertRedirect(route('schedule-configs.show', $context['config']->id))
                ->assertSessionHasErrors('publication');

            $this->assertSame('review', $version->fresh()->status, $label.' should stay review');
            $this->assertNull($version->fresh()->published_at, $label.' should not be published');
        }

        $this->assertDatabaseMissing('audit_logs', ['action' => 'schedule_version.published']);
    }

    public function test_valid_reviewed_version_can_be_published_with_confirmation_and_audit_log(): void
    {
        [$context, $version, $schedule, $admin] = $this->validDraftScenario();
        $className = $schedule->schoolClass()->value('name');

        $this->actingAs($admin)
            ->post(route('schedule-versions.submit-review', $version))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->get(route('schedule-versions.publish-confirm', $version))
            ->assertOk()
            ->assertSee('Konfirmasi Publikasi Jadwal')
            ->assertSee('v1')
            ->assertSee($context['config']->name)
            ->assertSee('Kelas Terdampak')
            ->assertSee($className)
            ->assertSee('Validasi lolos')
            ->assertSee('Ya, Publikasikan v1');

        $this->actingAs($admin)
            ->withHeader('User-Agent', 'SIM-SMK-Test')
            ->post(route('schedule-versions.publish', $version))
            ->assertRedirect(route('schedule-configs.show', $context['config']->id))
            ->assertSessionHas('success', 'Versi v1 berhasil dipublikasikan.');

        $version->refresh();
        $this->assertSame('published', $version->status);
        $this->assertSame($admin->id, $version->published_by);
        $this->assertNotNull($version->published_at);
        $this->assertSame('published', $schedule->fresh()->status);

        $log = AuditLog::query()
            ->where('action', 'schedule_version.published')
            ->firstOrFail();

        $this->assertSame($admin->id, $log->user_id);
        $this->assertSame('schedule_version', $log->entity_type);
        $this->assertSame($version->id, $log->entity_id);
        $this->assertSame('review', $log->old_values['status']);
        $this->assertSame('published', $log->new_values['status']);
        $this->assertSame($context['config']->id, $log->new_values['schedule_config_id']);
        $this->assertSame(1, $log->new_values['version_number']);
        $this->assertSame(1, $log->new_values['schedule_count']);
        $this->assertSame([$className], $log->new_values['affected_classes']);
        $this->assertSame($admin->id, $log->new_values['published_by']);
        $this->assertNotNull($log->new_values['published_at']);
        $this->assertNotNull($log->ip_address);
        $this->assertSame('SIM-SMK-Test', $log->user_agent);
        $this->assertNotNull($log->created_at);

        $this->actingAs($admin)
            ->post(route('schedule-versions.publish', $version))
            ->assertSessionHasErrors('status');
    }

    public function test_publishing_new_version_auto_archives_previous_published_version(): void
    {
        [$context, $firstVersion, $firstSchedule, $admin] = $this->validDraftScenario();

        $this->actingAs($admin)->post(route('schedule-versions.submit-review', $firstVersion));
        $this->actingAs($admin)->post(route('schedule-versions.publish', $firstVersion));

        $secondVersion = $this->makeVersion($context['config'], 'draft', 2);
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $secondSchedule = $this->createSchedule($secondVersion, $assignment, $this->makeClassroom('Ruang Kedua'));

        $this->actingAs($admin)
            ->post(route('schedule-versions.submit-review', $secondVersion))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->get(route('schedule-versions.publish-confirm', $secondVersion))
            ->assertOk()
            ->assertSee('Versi publikasi sebelumnya akan otomatis diarsipkan')
            ->assertSee('v1')
            ->assertSee('Ya, Publikasikan v2');

        $this->actingAs($admin)
            ->post(route('schedule-versions.publish', $secondVersion))
            ->assertRedirect(route('schedule-configs.show', $context['config']->id))
            ->assertSessionHasNoErrors();

        $firstVersion->refresh();
        $secondVersion->refresh();

        $this->assertSame('archived', $firstVersion->status);
        $this->assertSame('archived', $firstSchedule->fresh()->status);
        $this->assertSame('published', $secondVersion->status);
        $this->assertSame('published', $secondSchedule->fresh()->status);
        $this->assertSame(1, ScheduleVersion::query()
            ->where('schedule_config_id', $context['config']->id)
            ->where('status', 'published')
            ->count());

        $archiveLog = AuditLog::query()
            ->where('action', 'schedule_version.archived')
            ->where('entity_id', $firstVersion->id)
            ->firstOrFail();

        $this->assertSame('published', $archiveLog->old_values['status']);
        $this->assertSame('archived', $archiveLog->new_values['status']);
        $this->assertSame($secondVersion->id, $archiveLog->new_values['auto_archived_by_version_id']);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'schedule_version.published',
            'entity_id' => $secondVersion->id,
            'user_id' => $admin->id,
        ]);
    }

    public function test_admin_can_archive_published_version_and_archive_requires_published_status(): void
    {
        [$context, $publishedVersion, $schedule, $admin] = $this->validDraftScenario('published');
        $schedule->update(['status' => 'published']);
        $draftVersion = $this->makeVersion($context['config'], 'draft', 2);

        $this->actingAs($admin)
            ->post(route('schedule-versions.archive', $publishedVersion))
            ->assertRedirect(route('schedule-configs.show', $context['config']->id))
            ->assertSessionHas('success', 'Versi v1 berhasil diarsipkan.');

        $this->assertSame('archived', $publishedVersion->fresh()->status);
        $this->assertSame('archived', $schedule->fresh()->status);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'schedule_version.archived',
            'entity_type' => 'schedule_version',
            'entity_id' => $publishedVersion->id,
        ]);

        $this->actingAs($admin)
            ->post(route('schedule-versions.archive', $draftVersion))
            ->assertSessionHasErrors('status');
        $this->assertSame('draft', $draftVersion->fresh()->status);
    }

    public function test_published_and_archived_versions_and_their_schedules_are_read_only(): void
    {
        $context = $this->context();
        $admin = $this->userWithRole('admin');
        $assignment = $this->makeAssignment($context['academicYear'], $context['semester']);
        $room = $this->makeClassroom();

        $publishedVersion = $this->makeVersion($context['config'], 'published', 1);
        $publishedSchedule = $this->createSchedule($publishedVersion, $assignment, $room, 2, 2, 1, 'published');
        $archivedVersion = $this->makeVersion($context['config'], 'archived', 2);
        $archivedSchedule = $this->createSchedule($archivedVersion, $assignment, $room, 3, 3, 1, 'archived');

        foreach ([
            [$publishedVersion, $publishedSchedule, 'published'],
            [$archivedVersion, $archivedSchedule, 'archived'],
        ] as [$version, $schedule, $label]) {
            $this->actingAs($admin)
                ->get(route('schedule-versions.edit', $version))
                ->assertRedirect(route('schedule-configs.show', $context['config']->id))
                ->assertSessionHasErrors('schedule_version');

            $this->actingAs($admin)
                ->from(route('schedule-configs.show', $context['config']->id))
                ->put(route('schedule-versions.update', $version), [
                    'version_number' => $version->version_number,
                    'notes' => 'Catatan diubah '.$label,
                ])
                ->assertRedirect(route('schedule-configs.show', $context['config']->id))
                ->assertSessionHasErrors('schedule_version');
            $this->assertNotSame('Catatan diubah '.$label, $version->fresh()->notes);

            $this->actingAs($admin)
                ->from(route('schedule-configs.show', $context['config']->id))
                ->delete(route('schedule-versions.destroy', $version))
                ->assertRedirect(route('schedule-configs.show', $context['config']->id))
                ->assertSessionHasErrors('schedule_version');
            $this->assertDatabaseHas('schedule_versions', ['id' => $version->id]);

            $this->actingAs($admin)
                ->from(route('schedules.index', ['schedule_version_id' => $version->id]))
                ->post(route('schedules.store'), [
                    'schedule_version_id' => $version->id,
                    'teacher_assignment_id' => $assignment->id,
                    'classroom_id' => $room->id,
                    'day_of_week' => 2,
                    'start_period_slot_id' => $this->slot(2)->id,
                    'end_period_slot_id' => $this->slot(2)->id,
                ])
                ->assertSessionHasErrors('schedule_version_id');

            $this->actingAs($admin)
                ->get(route('schedules.edit', $schedule))
                ->assertRedirect(route('schedules.index', ['schedule_version_id' => $version->id]))
                ->assertSessionHasErrors('schedule_version');

            $this->actingAs($admin)
                ->from(route('schedules.index', ['schedule_version_id' => $version->id]))
                ->put(route('schedules.update', $schedule), [
                    'teacher_assignment_id' => $assignment->id,
                    'classroom_id' => $room->id,
                    'day_of_week' => 4,
                    'start_period_slot_id' => $this->slot(3)->id,
                    'end_period_slot_id' => $this->slot(3)->id,
                ])
                ->assertSessionHasErrors('schedule_version');

            $this->actingAs($admin)
                ->from(route('schedules.index', ['schedule_version_id' => $version->id]))
                ->delete(route('schedules.destroy', $schedule))
                ->assertSessionHasErrors('schedule_version');
            $this->assertDatabaseHas('schedules', ['id' => $schedule->id]);
        }

        $this->assertSame(2, Schedule::query()->count());

        $this->actingAs($admin)
            ->get(route('schedules.index', ['schedule_version_id' => $publishedVersion->id]))
            ->assertOk()
            ->assertSee('bersifat hanya-baca')
            ->assertDontSee(route('schedules.edit', $publishedSchedule));
    }

    public function test_schedule_config_show_displays_distinct_statuses_validation_and_affected_classes(): void
    {
        $context = $this->context();
        $admin = $this->userWithRole('admin');
        $publishedVersion = $this->makeVersion($context['config'], 'published', 1);
        $publishedAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            schoolClass: SchoolClass::factory()->create(['name' => 'X RPL 1', 'capacity' => 32])
        );
        $publishedSchedule = $this->createSchedule(
            $publishedVersion,
            $publishedAssignment,
            $this->makeClassroom(),
            2,
            2,
            1,
            'published'
        );

        $draftVersion = $this->makeVersion($context['config'], 'draft', 2);
        $draftAssignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            schoolClass: SchoolClass::factory()->create(['name' => 'XI TKJ 2', 'capacity' => 32])
        );
        $this->createSchedule($draftVersion, $draftAssignment, $this->makeClassroom('Ruang Draft'), 3, 3, 2);

        $this->assertSame([], app(SchedulePublicationService::class)->publicationErrors($publishedVersion));
        $this->assertSame([], app(ScheduleValidator::class)->detectConflicts($publishedVersion->id));
        $this->assertSame($publishedSchedule->schoolClass->name, $publishedSchedule->schoolClass()->value('name'));

        $this->actingAs($admin)
            ->get(route('schedule-configs.show', $context['config']))
            ->assertOk()
            ->assertSee('Daftar Versi Jadwal')
            ->assertSee('v1')
            ->assertSee('v2')
            ->assertSee('Dipublikasikan')
            ->assertSee('Draft')
            ->assertSee('table-success', false)
            ->assertSee('table-warning', false)
            ->assertSee('X RPL 1')
            ->assertSee('XI TKJ 2')
            ->assertSee('1 entri jadwal')
            ->assertSee('Valid')
            ->assertSee('Ajukan Review')
            ->assertSee('Arsipkan');
    }
}
