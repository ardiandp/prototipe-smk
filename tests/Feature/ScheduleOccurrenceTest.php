<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AuditLog;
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
use App\Services\ScheduleOccurrenceService;
use Carbon\Carbon;
use Database\Seeders\AcademicYearSeeder;
use Database\Seeders\ClassroomSeeder;
use Database\Seeders\CompetencySeeder;
use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\EducationLevelSeeder;
use Database\Seeders\PeriodSlotSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\ScheduleConfigSeeder;
use Database\Seeders\ScheduleSeeder;
use Database\Seeders\SchoolClassSeeder;
use Database\Seeders\SchoolDaySeeder;
use Database\Seeders\SemesterSeeder;
use Database\Seeders\SubjectSeeder;
use Database\Seeders\TeacherAssignmentSeeder;
use Database\Seeders\TeacherAvailabilitySeeder;
use Database\Seeders\TeacherSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleOccurrenceTest extends TestCase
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

    private function makeVersion(ScheduleConfig $config, string $status =
        'published', int $number = 1): ScheduleVersion
    {
        $factory = ScheduleVersion::factory();

        return match ($status) {
            'review' => $factory->review()->create([
                'schedule_config_id' => $config->id,
                'version_number' => $number,
            ]),
            'archived' => $factory->archived()->create([
                'schedule_config_id' => $config->id,
                'version_number' => $number,
            ]),
            'draft' => $factory->create([
                'schedule_config_id' => $config->id,
                'version_number' => $number,
                'status' => 'draft',
            ]),
            default => $factory->published()->create([
                'schedule_config_id' => $config->id,
                'version_number' => $number,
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

    private function createSchedule(
        ScheduleVersion $version,
        TeacherAssignment $assignment,
        Classroom $classroom,
        int $dayOfWeek = 1,
        int $startPeriod = 2,
        int $endPeriod = 2,
        string $status = 'published'
    ): Schedule {
        return Schedule::query()->create([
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
        ]);
    }

    /**
     * @return array{
     *     context: array{academicYear: AcademicYear, semester: Semester, config: ScheduleConfig},
     *     version: ScheduleVersion,
     *     schedule: Schedule,
     *     assignment: TeacherAssignment,
     *     classroom: Classroom,
     *     teacher: Teacher,
     *     subject: Subject,
     *     schoolClass: SchoolClass,
     *     admin: User
     * }
     */
    private function publishedScenario(string $suffix = 'A'): array
    {
        $context = $this->context();
        $admin = $this->userWithRole('admin');
        $version = $this->makeVersion($context['config'], 'published');
        $teacher = Teacher::factory()->create(['full_name' => 'Guru Sesi '.$suffix]);
        $subject = Subject::factory()->create([
            'name' => 'Mapel Sesi '.$suffix,
            'code' => 'MS-'.$suffix,
        ]);
        $schoolClass = SchoolClass::factory()->create([
            'name' => 'Kelas Sesi '.$suffix,
            'capacity' => 32,
        ]);
        $classroom = Classroom::factory()->create([
            'name' => 'Ruang Sesi '.$suffix,
            'capacity' => 32,
        ]);
        $assignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            $teacher,
            $schoolClass,
            $subject
        );
        $schedule = $this->createSchedule($version, $assignment, $classroom, 1, 2, 3);

        return compact(
            'context',
            'version',
            'schedule',
            'assignment',
            'classroom',
            'teacher',
            'subject',
            'schoolClass',
            'admin'
        );
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function generatePayload(ScheduleVersion $version, array $overrides = []): array
    {
        return array_merge([
            'schedule_version_id' => $version->id,
            'start_date' => '2026-12-07',
            'end_date' => '2026-12-20',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_occurrence_routes(): void
    {
        $scenario = $this->publishedScenario();
        app(ScheduleOccurrenceService::class)->generate(
            $scenario['version'],
            '2026-12-07',
            '2026-12-07',
            $scenario['admin']
        );
        $occurrence = ScheduleOccurrence::query()->firstOrFail();

        $this->get(route('schedule-occurrences.index'))->assertRedirect(route('login'));
        $this->get(route('schedule-occurrences.create'))->assertRedirect(route('login'));
        $this->post(route('schedule-occurrences.generate'), $this->generatePayload($scenario['version']))
            ->assertRedirect(route('login'));
        $this->post(route('schedule-occurrences.cancel', $occurrence), ['reason' => 'Uji tamu'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('schedule_occurrences', 1);
        $this->assertDatabaseHas('schedule_occurrences', [
            'id' => $occurrence->id,
            'status' => 'scheduled',
        ]);
    }

    public function test_unauthorized_roles_cannot_generate_or_cancel_occurrences(): void
    {
        $scenario = $this->publishedScenario();
        app(ScheduleOccurrenceService::class)->generate(
            $scenario['version'],
            '2026-12-07',
            '2026-12-07',
            $scenario['admin']
        );
        $occurrence = ScheduleOccurrence::query()->firstOrFail();

        foreach (['teacher', 'homeroom_teacher'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)->get(route('schedule-occurrences.index'))->assertForbidden();
            $this->actingAs($user)->get(route('schedule-occurrences.create'))->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-occurrences.generate'), $this->generatePayload($scenario['version']))
                ->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-occurrences.cancel', $occurrence), ['reason' => 'Tidak berwenang'])
                ->assertForbidden();
        }

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->get(route('schedule-occurrences.index'))
                ->assertOk()
                ->assertSee('Sesi Aktual Jadwal');
            $this->actingAs($user)->get(route('schedule-occurrences.create'))->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-occurrences.generate'), $this->generatePayload($scenario['version']))
                ->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-occurrences.cancel', $occurrence), ['reason' => 'Tidak berwenang'])
                ->assertForbidden();
        }

        $this->assertDatabaseCount('schedule_occurrences', 1);
        $this->assertDatabaseHas('schedule_occurrences', [
            'id' => $occurrence->id,
            'status' => 'scheduled',
            'cancellation_reason' => null,
        ]);
    }

    public function test_admin_sees_occurrence_navigation_and_generator_page_lists_published_versions_only(): void
    {
        $publishedContext = $this->context('Konfigurasi Terbit');
        $admin = $this->userWithRole('admin');
        $publishedVersion = $this->makeVersion($publishedContext['config'], 'published');

        $draftContext = $this->context('Konfigurasi Draft');
        $this->makeVersion($draftContext['config'], 'draft');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Sesi Aktual');

        $this->actingAs($this->userWithRole('teacher'))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Sesi Aktual');

        $this->actingAs($admin)
            ->get(route('schedule-occurrences.create'))
            ->assertOk()
            ->assertSee('Generate Sesi Aktual')
            ->assertSee('Konfigurasi Terbit')
            ->assertDontSee('Konfigurasi Draft');

        $this->actingAs($admin)
            ->get(route('schedule-occurrences.create', ['schedule_version_id' => $publishedVersion->id]))
            ->assertOk()
            ->assertSee('v1');
    }

    public function test_generator_creates_occurrences_for_selected_date_range_with_template_snapshot(): void
    {
        $scenario = $this->publishedScenario();

        $this->actingAs($scenario['admin'])
            ->withHeader('User-Agent', 'SIM-SMK-Test')
            ->post(route('schedule-occurrences.generate'), $this->generatePayload($scenario['version'], [
                'start_date' => '2026-12-07',
                'end_date' => '2026-12-20',
            ]))
            ->assertRedirect(route('schedule-occurrences.index', [
                'schedule_version_id' => $scenario['version']->id,
                'date_from' => '2026-12-07',
                'date_to' => '2026-12-20',
            ]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Generate sesi selesai: 2 sesi dibuat, 0 sesi dilewati.');

        $occurrences = ScheduleOccurrence::query()
            ->orderBy('session_date')
            ->get();

        $this->assertCount(2, $occurrences);
        $this->assertSame(['2026-12-07', '2026-12-14'], $occurrences
            ->map(fn (ScheduleOccurrence $occurrence): string => $occurrence->session_date->toDateString())
            ->all());

        foreach ($occurrences as $occurrence) {
            $this->assertSame($scenario['schedule']->id, $occurrence->schedule_id);
            $this->assertSame('07:45:00', $occurrence->start_at);
            $this->assertSame('09:05:00', $occurrence->end_at);
            $this->assertSame($scenario['teacher']->id, $occurrence->teacher_id);
            $this->assertSame($scenario['schoolClass']->id, $occurrence->class_id);
            $this->assertSame($scenario['subject']->id, $occurrence->subject_id);
            $this->assertSame($scenario['classroom']->id, $occurrence->classroom_id);
            $this->assertSame('scheduled', $occurrence->status);
            $this->assertNull($occurrence->cancellation_reason);
            $this->assertSame('07:45 - 09:05', $occurrence->timeRangeLabel());
            $this->assertSame('Senin', $occurrence->dayName());
        }

        $log = AuditLog::query()
            ->where('action', 'schedule_occurrences.generated')
            ->firstOrFail();

        $this->assertSame($scenario['admin']->id, $log->user_id);
        $this->assertSame('schedule_version', $log->entity_type);
        $this->assertSame($scenario['version']->id, $log->entity_id);
        $this->assertSame(0, $log->old_values['occurrence_count']);
        $this->assertSame(2, $log->new_values['created']);
        $this->assertSame(0, $log->new_values['skipped']);
        $this->assertSame(2, $log->new_values['total']);
        $this->assertSame('2026-12-07', $log->new_values['start_date']);
        $this->assertSame('2026-12-20', $log->new_values['end_date']);
        $this->assertSame('SIM-SMK-Test', $log->user_agent);
        $this->assertNotNull($log->created_at);
    }

    public function test_generator_is_idempotent_and_does_not_create_duplicate_occurrences(): void
    {
        $scenario = $this->publishedScenario();

        $this->actingAs($scenario['admin'])
            ->post(route('schedule-occurrences.generate'), $this->generatePayload($scenario['version']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Generate sesi selesai: 2 sesi dibuat, 0 sesi dilewati.');

        $firstSnapshot = ScheduleOccurrence::query()
            ->orderBy('id')
            ->get(['id', 'schedule_id', 'session_date', 'status', 'updated_at'])
            ->toArray();

        $this->actingAs($scenario['admin'])
            ->post(route('schedule-occurrences.generate'), $this->generatePayload($scenario['version']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Generate sesi selesai: 0 sesi dibuat, 2 sesi dilewati.');

        $this->assertDatabaseCount('schedule_occurrences', 2);
        $this->assertSame(
            $firstSnapshot,
            ScheduleOccurrence::query()
                ->orderBy('id')
                ->get(['id', 'schedule_id', 'session_date', 'status', 'updated_at'])
                ->toArray()
        );
        $this->assertSame(2, AuditLog::query()
            ->where('action', 'schedule_occurrences.generated')
            ->count());
    }

    public function test_database_unique_constraint_prevents_duplicate_schedule_and_date_occurrence(): void
    {
        $scenario = $this->publishedScenario();
        $occurrence = ScheduleOccurrence::factory()->create([
            'schedule_id' => $scenario['schedule']->id,
            'session_date' => '2026-12-07',
            'teacher_id' => $scenario['teacher']->id,
            'class_id' => $scenario['schoolClass']->id,
            'subject_id' => $scenario['subject']->id,
            'classroom_id' => $scenario['classroom']->id,
        ]);

        $this->expectException(QueryException::class);

        ScheduleOccurrence::query()->create([
            'schedule_id' => $scenario['schedule']->id,
            'session_date' => '2026-12-07',
            'start_at' => $occurrence->start_at,
            'end_at' => $occurrence->end_at,
            'teacher_id' => $scenario['teacher']->id,
            'class_id' => $scenario['schoolClass']->id,
            'subject_id' => $scenario['subject']->id,
            'classroom_id' => $scenario['classroom']->id,
            'status' => 'scheduled',
        ]);
    }

    public function test_generator_rejects_non_published_versions_and_invalid_ranges(): void
    {
        $context = $this->context();
        $admin = $this->userWithRole('admin');
        $teacher = Teacher::factory()->create();
        $subject = Subject::factory()->create();
        $schoolClass = SchoolClass::factory()->create(['capacity' => 32]);
        $room = Classroom::factory()->create(['capacity' => 32]);
        $assignment = $this->makeAssignment(
            $context['academicYear'],
            $context['semester'],
            $teacher,
            $schoolClass,
            $subject
        );

        foreach (['draft', 'review', 'archived'] as $index => $status) {
            $version = $this->makeVersion($context['config'], $status, $index + 1);
            $this->createSchedule($version, $assignment, $room, 1, 2, 2, $status);

            $this->actingAs($admin)
                ->from(route('schedule-occurrences.create'))
                ->post(route('schedule-occurrences.generate'), $this->generatePayload($version))
                ->assertRedirect(route('schedule-occurrences.create'))
                ->assertSessionHasErrors('schedule_version_id');
        }

        $emptyPublished = $this->makeVersion($context['config'], 'published', 4);

        $this->actingAs($admin)
            ->from(route('schedule-occurrences.create'))
            ->post(route('schedule-occurrences.generate'), $this->generatePayload($emptyPublished))
            ->assertRedirect(route('schedule-occurrences.create'))
            ->assertSessionHasErrors('schedule_version_id');

        $published = $this->makeVersion($context['config'], 'published', 5);
        $this->createSchedule($published, $assignment, $room, 1, 2, 2);

        $this->actingAs($admin)
            ->from(route('schedule-occurrences.create'))
            ->post(route('schedule-occurrences.generate'), $this->generatePayload($published, [
                'start_date' => '2026-12-20',
                'end_date' => '2026-12-07',
            ]))
            ->assertRedirect(route('schedule-occurrences.create'))
            ->assertSessionHasErrors('end_date');

        $this->actingAs($admin)
            ->from(route('schedule-occurrences.create'))
            ->post(route('schedule-occurrences.generate'), [])
            ->assertRedirect(route('schedule-occurrences.create'))
            ->assertSessionHasErrors(['schedule_version_id', 'start_date', 'end_date']);

        $this->assertDatabaseCount('schedule_occurrences', 0);
    }

    public function test_past_occurrence_is_not_rewritten_by_schedule_revision(): void
    {
        $scenario = $this->publishedScenario('Lama');

        $this->actingAs($scenario['admin'])
            ->post(route('schedule-occurrences.generate'), $this->generatePayload($scenario['version'], [
                'start_date' => '2026-12-07',
                'end_date' => '2026-12-07',
            ]))
            ->assertSessionHasNoErrors();

        $past = ScheduleOccurrence::query()->firstOrFail();
        $pastSnapshot = $past->only([
            'id',
            'schedule_id',
            'start_at',
            'end_at',
            'teacher_id',
            'class_id',
            'subject_id',
            'classroom_id',
            'status',
            'cancellation_reason',
        ]);
        $pastSnapshot['session_date'] = $past->session_date->toDateString();

        $revision = $this->makeVersion($scenario['context']['config'], 'published', 2);
        $newTeacher = Teacher::factory()->create(['full_name' => 'Guru Revisi']);
        $newSubject = Subject::factory()->create(['name' => 'Mapel Revisi', 'code' => 'MR-1']);
        $newRoom = Classroom::factory()->create(['name' => 'Ruang Revisi', 'capacity' => 32]);
        $revisionAssignment = $this->makeAssignment(
            $scenario['context']['academicYear'],
            $scenario['context']['semester'],
            $newTeacher,
            $scenario['schoolClass'],
            $newSubject
        );
        $this->createSchedule($revision, $revisionAssignment, $newRoom, 1, 2, 3, 'published');

        $this->actingAs($scenario['admin'])
            ->post(route('schedule-occurrences.generate'), $this->generatePayload($revision, [
                'start_date' => '2026-12-07',
                'end_date' => '2026-12-14',
            ]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Generate sesi selesai: 1 sesi dibuat, 1 sesi dilewati.');

        $past = ScheduleOccurrence::query()->findOrFail($pastSnapshot['id']);
        $currentPast = $past->only(array_keys($pastSnapshot));
        $currentPast['session_date'] = $past->session_date->toDateString();
        $this->assertSame($pastSnapshot, $currentPast);
        $this->assertDatabaseCount('schedule_occurrences', 2);

        $future = ScheduleOccurrence::query()
            ->where('schedule_id', '!=', $pastSnapshot['schedule_id'])
            ->firstOrFail();

        $this->assertSame('2026-12-14', $future->session_date->toDateString());
        $this->assertSame($newTeacher->id, $future->teacher_id);
        $this->assertSame($newRoom->id, $future->classroom_id);
        $this->assertSame($newSubject->id, $future->subject_id);
        $this->assertSame($revision->id, $future->schedule->schedule_version_id);
    }

    public function test_admin_can_cancel_scheduled_occurrence_with_reason_and_audit_log(): void
    {
        $scenario = $this->publishedScenario();
        app(ScheduleOccurrenceService::class)->generate(
            $scenario['version'],
            '2026-12-07',
            '2026-12-07',
            $scenario['admin']
        );
        $occurrence = ScheduleOccurrence::query()->firstOrFail();

        $this->actingAs($scenario['admin'])
            ->withHeader('User-Agent', 'SIM-SMK-Test')
            ->from(route('schedule-occurrences.index'))
            ->post(route('schedule-occurrences.cancel', $occurrence), [
                'reason' => 'Rapat evaluasi guru',
            ])
            ->assertRedirect(route('schedule-occurrences.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Sesi aktual berhasil dibatalkan.');

        $occurrence->refresh();

        $this->assertSame('cancelled', $occurrence->status);
        $this->assertSame('Rapat evaluasi guru', $occurrence->cancellation_reason);

        $log = AuditLog::query()
            ->where('action', 'schedule_occurrence.cancelled')
            ->firstOrFail();

        $this->assertSame($scenario['admin']->id, $log->user_id);
        $this->assertSame('schedule_occurrence', $log->entity_type);
        $this->assertSame($occurrence->id, $log->entity_id);
        $this->assertSame('scheduled', $log->old_values['status']);
        $this->assertNull($log->old_values['cancellation_reason']);
        $this->assertSame('cancelled', $log->new_values['status']);
        $this->assertSame('Rapat evaluasi guru', $log->new_values['cancellation_reason']);
        $this->assertSame('2026-12-07', $log->new_values['session_date']);
        $this->assertSame('SIM-SMK-Test', $log->user_agent);

        $this->actingAs($scenario['admin'])
            ->from(route('schedule-occurrences.index'))
            ->post(route('schedule-occurrences.cancel', $occurrence), [
                'reason' => 'Pembatalan ulang',
            ])
            ->assertRedirect(route('schedule-occurrences.index'))
            ->assertSessionHasErrors('status');

        $occurrence->refresh();
        $this->assertSame('cancelled', $occurrence->status);
        $this->assertSame('Rapat evaluasi guru', $occurrence->cancellation_reason);
        $this->assertSame(1, AuditLog::query()
            ->where('action', 'schedule_occurrence.cancelled')
            ->count());
    }

    public function test_cancel_requires_reason_and_only_scheduled_occurrences_can_be_cancelled(): void
    {
        $scenario = $this->publishedScenario();
        $occurrence = ScheduleOccurrence::factory()->create([
            'schedule_id' => $scenario['schedule']->id,
            'session_date' => '2026-12-07',
            'teacher_id' => $scenario['teacher']->id,
            'class_id' => $scenario['schoolClass']->id,
            'subject_id' => $scenario['subject']->id,
            'classroom_id' => $scenario['classroom']->id,
        ]);

        $this->actingAs($scenario['admin'])
            ->from(route('schedule-occurrences.index'))
            ->post(route('schedule-occurrences.cancel', $occurrence), ['reason' => '   '])
            ->assertRedirect(route('schedule-occurrences.index'))
            ->assertSessionHasErrors('reason');

        $occurrence->refresh();
        $this->assertSame('scheduled', $occurrence->status);

        $completed = ScheduleOccurrence::factory()->completed()->create([
            'schedule_id' => $scenario['schedule']->id,
            'session_date' => '2026-12-08',
        ]);

        $this->actingAs($scenario['admin'])
            ->from(route('schedule-occurrences.index'))
            ->post(route('schedule-occurrences.cancel', $completed), ['reason' => 'Sudah selesai'])
            ->assertRedirect(route('schedule-occurrences.index'))
            ->assertSessionHasErrors('status');

        $completed->refresh();
        $this->assertSame('completed', $completed->status);
        $this->assertNull($completed->cancellation_reason);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_occurrence_index_filters_by_version_date_status_class_teacher_and_search(): void
    {
        $scenario = $this->publishedScenario('Filter A');
        $secondTeacher = Teacher::factory()->create(['full_name' => 'Guru Filter B']);
        $secondSubject = Subject::factory()->create(['name' => 'Matematika Filter B', 'code' => 'MFB-2']);
        $secondClass = SchoolClass::factory()->create(['name' => 'Kelas Filter B', 'capacity' => 32]);
        $secondRoom = Classroom::factory()->create(['name' => 'Ruang Filter B', 'capacity' => 32]);
        $secondAssignment = $this->makeAssignment(
            $scenario['context']['academicYear'],
            $scenario['context']['semester'],
            $secondTeacher,
            $secondClass,
            $secondSubject
        );
        $secondSchedule = $this->createSchedule(
            $scenario['version'],
            $secondAssignment,
            $secondRoom,
            2,
            3,
            3
        );

        $this->actingAs($scenario['admin'])
            ->post(route('schedule-occurrences.generate'), $this->generatePayload($scenario['version'], [
                'start_date' => '2026-12-07',
                'end_date' => '2026-12-08',
            ]))
            ->assertSessionHasNoErrors();

        $secondOccurrence = ScheduleOccurrence::query()
            ->where('schedule_id', $secondSchedule->id)
            ->firstOrFail();

        $this->actingAs($scenario['admin'])
            ->withHeader('User-Agent', 'SIM-SMK-Test')
            ->post(route('schedule-occurrences.cancel', $secondOccurrence), [
                'reason' => 'Kegiatan sekolah',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($scenario['admin'])
            ->get(route('schedule-occurrences.index'))
            ->assertOk()
            ->assertSee('Mapel Sesi Filter A')
            ->assertSee('Matematika Filter B')
            ->assertSee('Dibatalkan')
            ->assertSee('Kegiatan sekolah');

        $this->actingAs($scenario['admin'])
            ->get(route('schedule-occurrences.index', ['q' => 'MFB-2']))
            ->assertOk()
            ->assertSee('Matematika Filter B')
            ->assertDontSee('Mapel Sesi Filter A');

        $this->actingAs($scenario['admin'])
            ->get(route('schedule-occurrences.index', ['class_id' => $secondClass->id]))
            ->assertOk()
            ->assertSee('Kelas Filter B')
            ->assertDontSee('Mapel Sesi Filter A');

        $this->actingAs($scenario['admin'])
            ->get(route('schedule-occurrences.index', ['teacher_id' => $scenario['teacher']->id]))
            ->assertOk()
            ->assertSee('Guru Sesi Filter A')
            ->assertDontSee('Matematika Filter B');

        $this->actingAs($scenario['admin'])
            ->get(route('schedule-occurrences.index', ['status' => 'cancelled']))
            ->assertOk()
            ->assertSee('Matematika Filter B')
            ->assertDontSee('Mapel Sesi Filter A');

        $this->actingAs($scenario['admin'])
            ->get(route('schedule-occurrences.index', [
                'date_from' => '2026-12-08',
                'date_to' => '2026-12-08',
            ]))
            ->assertOk()
            ->assertSee('Matematika Filter B')
            ->assertDontSee('Mapel Sesi Filter A');

        $draftVersion = $this->makeVersion($scenario['context']['config'], 'draft', 2);

        $this->actingAs($scenario['admin'])
            ->get(route('schedule-occurrences.index', ['schedule_version_id' => $draftVersion->id]))
            ->assertOk()
            ->assertSee('Belum ada sesi aktual yang cocok dengan filter.')
            ->assertDontSee('Mapel Sesi Filter A');
    }

    public function test_schedule_seeder_generates_at_least_two_weeks_of_occurrences_from_published_version(): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        $this->seed([
            AcademicYearSeeder::class,
            SemesterSeeder::class,
            ScheduleConfigSeeder::class,
            SchoolDaySeeder::class,
            PeriodSlotSeeder::class,
            DepartmentSeeder::class,
            CompetencySeeder::class,
            EducationLevelSeeder::class,
            ClassroomSeeder::class,
            SchoolClassSeeder::class,
            SubjectSeeder::class,
            CurriculumSeeder::class,
            TeacherSeeder::class,
            TeacherAvailabilitySeeder::class,
            TeacherAssignmentSeeder::class,
            ScheduleSeeder::class,
        ]);

        $occurrences = ScheduleOccurrence::query()
            ->with('schedule.scheduleVersion')
            ->get();

        $this->assertGreaterThan(0, $occurrences->count());
        $this->assertSame('scheduled', $occurrences->pluck('status')->unique()->sole());

        $weeks = $occurrences
            ->map(fn (ScheduleOccurrence $occurrence): string => $occurrence->session_date->format('o-W'))
            ->unique();
        $this->assertGreaterThanOrEqual(2, $weeks->count());

        $dateSpan = Carbon::parse($occurrences->min('session_date'))->diffInDays(
            Carbon::parse($occurrences->max('session_date'))
        );
        $this->assertGreaterThanOrEqual(7, $dateSpan);

        foreach ($occurrences as $occurrence) {
            $this->assertSame('published', $occurrence->schedule->scheduleVersion->status);
        }

        $uniquePairs = $occurrences
            ->map(fn (ScheduleOccurrence $occurrence): string => $occurrence->schedule_id.'|'.$occurrence->session_date->toDateString())
            ->unique();
        $this->assertSame($occurrences->count(), $uniquePairs->count());

        $this->assertSame(0, ScheduleOccurrence::query()
            ->whereHas('schedule.scheduleVersion', fn ($query) => $query->where('status', '!=', 'published'))
            ->count());
    }
}
