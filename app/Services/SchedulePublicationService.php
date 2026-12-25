<?php

namespace App\Services;

use App\Models\ScheduleVersion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SchedulePublicationService
{
    public function __construct(
        private readonly ScheduleValidator $scheduleValidator,
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Validate a version before it can be published: entries must exist and
     * every entry must pass slot, room capacity, availability and overlap rules.
     *
     * @return array<int, string>
     */
    public function publicationErrors(ScheduleVersion $version): array
    {
        $version->loadMissing(['scheduleConfig', 'schedules.teacherAssignment']);

        if ($version->schedules->isEmpty()) {
            return ['Versi jadwal belum memiliki entri jadwal.'];
        }

        $errors = [];
        $config = $version->scheduleConfig;

        foreach ($version->schedules as $schedule) {
            $label = 'Entri jadwal #'.$schedule->id.' ('.$schedule->dayName().', '.$schedule->periodRangeLabel().')';
            $assignment = $schedule->teacherAssignment;

            if (! $config) {
                $errors[] = $label.': konfigurasi jadwal tidak ditemukan.';
            }

            if (! $assignment) {
                $errors[] = $label.': penugasan guru tidak ditemukan.';
            } else {
                if ($assignment->status !== 'active') {
                    $errors[] = $label.': penugasan guru tidak aktif.';
                }

                if ((int) $schedule->class_id !== (int) $assignment->class_id
                    || (int) $schedule->teacher_id !== (int) $assignment->teacher_id
                    || (int) $schedule->subject_id !== (int) $assignment->subject_id) {
                    $errors[] = $label.': data kelas, guru, atau mata pelajaran tidak sesuai penugasan guru.';
                }

                if ($config && ((int) $assignment->academic_year_id !== (int) $config->academic_year_id
                    || (int) $assignment->semester_id !== (int) $config->semester_id)) {
                    $errors[] = $label.': penugasan guru tidak sesuai tahun ajaran atau semester versi.';
                }
            }

            $scheduleData = [
                'schedule_version_id' => $schedule->schedule_version_id,
                'teacher_assignment_id' => $schedule->teacher_assignment_id,
                'class_id' => $schedule->class_id,
                'teacher_id' => $schedule->teacher_id,
                'subject_id' => $schedule->subject_id,
                'classroom_id' => $schedule->classroom_id,
                'day_of_week' => $schedule->day_of_week,
                'start_period_slot_id' => $schedule->start_period_slot_id,
                'end_period_slot_id' => $schedule->end_period_slot_id,
            ];

            foreach ($this->scheduleValidator->validateSchedule($scheduleData, null, false) as $message) {
                $errors[] = $label.': '.$message;
            }
        }

        foreach ($this->scheduleValidator->detectConflicts($version->id) as $conflict) {
            if (in_array($conflict['type'] ?? null, ['teacher', 'class', 'room'], true)) {
                $errors[] = ($conflict['label'] ?? 'Konflik').': '.$conflict['message'];
            }
        }

        return array_values(array_unique($errors));
    }

    /** Move a draft version into review after checking it has entries. */
    public function submitForReview(ScheduleVersion $version, User $actor, ?Request $request = null): ScheduleVersion
    {
        return DB::transaction(function () use ($version, $actor, $request): ScheduleVersion {
            $version = ScheduleVersion::query()->findOrFail($version->getKey());

            if ($version->status !== 'draft') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya versi berstatus Draft yang dapat diajukan untuk review.',
                ]);
            }

            $scheduleCount = $version->schedules()->count();

            if ($scheduleCount === 0) {
                throw ValidationException::withMessages([
                    'publication' => 'Versi jadwal belum memiliki entri jadwal untuk diajukan review.',
                ]);
            }

            $version->update(['status' => 'review']);

            $this->auditLogger->log(
                $actor,
                'schedule_version.submitted_review',
                'schedule_version',
                $version->id,
                ['status' => 'draft'],
                [
                    'status' => 'review',
                    'schedule_config_id' => $version->schedule_config_id,
                    'version_number' => $version->version_number,
                    'schedule_count' => $scheduleCount,
                ],
                $request
            );

            return $version->refresh();
        });
    }

    /** Return a version in review back to draft for further editing. */
    public function returnToDraft(ScheduleVersion $version, User $actor, ?Request $request = null): ScheduleVersion
    {
        return DB::transaction(function () use ($version, $actor, $request): ScheduleVersion {
            $version = ScheduleVersion::query()->findOrFail($version->getKey());

            if ($version->status !== 'review') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya versi berstatus Review yang dapat dikembalikan ke Draft.',
                ]);
            }

            $version->update(['status' => 'draft']);

            $this->auditLogger->log(
                $actor,
                'schedule_version.returned_to_draft',
                'schedule_version',
                $version->id,
                ['status' => 'review'],
                [
                    'status' => 'draft',
                    'schedule_config_id' => $version->schedule_config_id,
                    'version_number' => $version->version_number,
                ],
                $request
            );

            return $version->refresh();
        });
    }

    /** Publish a reviewed, valid version and archive any previously published version of the config. */
    public function publish(ScheduleVersion $version, User $actor, ?Request $request = null): ScheduleVersion
    {
        return DB::transaction(function () use ($version, $actor, $request): ScheduleVersion {
            $version = ScheduleVersion::query()
                ->with(['scheduleConfig', 'schedules.teacherAssignment'])
                ->findOrFail($version->getKey());

            if ($version->status !== 'review') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya versi berstatus Review yang dapat dipublikasikan. Ajukan versi ke review terlebih dahulu.',
                ]);
            }

            $errors = $this->publicationErrors($version);

            if ($errors !== []) {
                throw ValidationException::withMessages(['publication' => $errors]);
            }

            $previouslyPublished = ScheduleVersion::query()
                ->where('schedule_config_id', $version->schedule_config_id)
                ->where('status', 'published')
                ->whereKeyNot($version->getKey())
                ->get();

            foreach ($previouslyPublished as $previous) {
                $affectedClasses = $this->affectedClasses($previous);
                $scheduleCount = $previous->schedules()->count();

                $previous->schedules()->update(['status' => 'archived']);
                $previous->update(['status' => 'archived']);

                $this->auditLogger->log(
                    $actor,
                    'schedule_version.archived',
                    'schedule_version',
                    $previous->id,
                    ['status' => 'published', 'schedule_status' => 'published'],
                    [
                        'status' => 'archived',
                        'schedule_status' => 'archived',
                        'auto_archived_by_version_id' => $version->id,
                        'schedule_config_id' => $previous->schedule_config_id,
                        'version_number' => $previous->version_number,
                        'schedule_count' => $scheduleCount,
                        'affected_classes' => $affectedClasses,
                    ],
                    $request
                );
            }

            $affectedClasses = $this->affectedClasses($version);
            $scheduleCount = $version->schedules()->count();
            $publishedAt = now();

            $version->update([
                'status' => 'published',
                'published_by' => $actor->getKey(),
                'published_at' => $publishedAt,
            ]);
            $version->schedules()->update(['status' => 'published']);

            $this->auditLogger->log(
                $actor,
                'schedule_version.published',
                'schedule_version',
                $version->id,
                [
                    'status' => 'review',
                    'published_by' => null,
                    'published_at' => null,
                    'schedule_status' => 'draft',
                ],
                [
                    'status' => 'published',
                    'published_by' => $actor->getKey(),
                    'published_at' => $publishedAt->toIso8601String(),
                    'schedule_config_id' => $version->schedule_config_id,
                    'version_number' => $version->version_number,
                    'schedule_count' => $scheduleCount,
                    'affected_classes' => $affectedClasses,
                ],
                $request
            );

            return $version->refresh();
        });
    }

    /** Archive an already published version and all of its schedule entries. */
    public function archive(ScheduleVersion $version, User $actor, ?Request $request = null): ScheduleVersion
    {
        return DB::transaction(function () use ($version, $actor, $request): ScheduleVersion {
            $version = ScheduleVersion::query()->findOrFail($version->getKey());

            if ($version->status !== 'published') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya versi berstatus Dipublikasikan yang dapat diarsipkan.',
                ]);
            }

            $affectedClasses = $this->affectedClasses($version);
            $scheduleCount = $version->schedules()->count();

            $version->schedules()->update(['status' => 'archived']);
            $version->update(['status' => 'archived']);

            $this->auditLogger->log(
                $actor,
                'schedule_version.archived',
                'schedule_version',
                $version->id,
                ['status' => 'published', 'schedule_status' => 'published'],
                [
                    'status' => 'archived',
                    'schedule_status' => 'archived',
                    'schedule_config_id' => $version->schedule_config_id,
                    'version_number' => $version->version_number,
                    'schedule_count' => $scheduleCount,
                    'affected_classes' => $affectedClasses,
                ],
                $request
            );

            return $version->refresh();
        });
    }

    /**
     * Return sorted distinct class names affected by a version's schedule entries.
     *
     * @return array<int, string>
     */
    public function affectedClasses(ScheduleVersion $version): array
    {
        return $version->schedules()
            ->with('schoolClass:id,name')
            ->get()
            ->pluck('schoolClass.name')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();
    }
}
