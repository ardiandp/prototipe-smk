<?php

namespace App\Http\Controllers;

use App\Models\ScheduleOccurrence;
use App\Models\SchoolDay;
use App\Models\Teacher;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TeacherScheduleController extends Controller
{
    /** Display the linked teacher's sessions for today. */
    public function today(Request $request): View
    {
        abort_unless(Gate::allows('view.teacher-schedule'), 403);

        $teacher = $this->linkedTeacher($request);
        $today = CarbonImmutable::now()->startOfDay();

        return view('teacher_schedule.today', [
            'teacher' => $teacher,
            'date' => $today,
            'occurrences' => $this->occurrencesFor($teacher, $today, $today),
        ]);
    }

    /** Display the linked teacher's sessions for a selected week. */
    public function weekly(Request $request): View
    {
        abort_unless(Gate::allows('view.teacher-schedule'), 403);

        $teacher = $this->linkedTeacher($request);
        $weekStart = $this->weekStart($request->query('week'));
        $weekEnd = $weekStart->addDays(6);
        $occurrences = $this->occurrencesFor($teacher, $weekStart, $weekEnd);

        $days = collect(range(0, 6))->map(function (int $offset) use ($weekStart, $occurrences): array {
            $date = $weekStart->addDays($offset);
            $dateString = $date->toDateString();

            return [
                'date' => $date,
                'dayName' => SchoolDay::DAY_NAMES[$date->dayOfWeekIso] ?? $date->format('l'),
                'occurrences' => $occurrences
                    ->filter(fn (ScheduleOccurrence $occurrence): bool => $occurrence->session_date?->toDateString() === $dateString)
                    ->values(),
            ];
        });

        return view('teacher_schedule.weekly', [
            'teacher' => $teacher,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'days' => $days,
            'previousWeek' => $weekStart->subWeek()->toDateString(),
            'nextWeek' => $weekStart->addWeek()->toDateString(),
        ]);
    }

    /** Show an occurrence that is assigned to the linked teacher. */
    public function show(Request $request, ScheduleOccurrence $scheduleOccurrence): View
    {
        abort_unless(Gate::allows('view.teacher-schedule'), 403);

        $teacher = $this->linkedTeacher($request);

        abort_unless($teacher !== null && (int) $scheduleOccurrence->teacher_id === (int) $teacher->id, 403);

        $scheduleOccurrence->load($this->relations());

        return view('teacher_schedule.show', [
            'teacher' => $teacher,
            'occurrence' => $scheduleOccurrence,
            'weekStart' => $scheduleOccurrence->session_date
                ?->toImmutable()
                ->startOfWeek(CarbonImmutable::MONDAY)
                ->toDateString(),
        ]);
    }

    /** Get the teacher record linked to the authenticated user account. */
    private function linkedTeacher(Request $request): ?Teacher
    {
        return $request->user()?->teacher;
    }

    /**
     * Get the linked teacher's occurrences within a date range.
     *
     * @return Collection<int, ScheduleOccurrence>
     */
    private function occurrencesFor(?Teacher $teacher, CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        if ($teacher === null) {
            return collect();
        }

        return ScheduleOccurrence::query()
            ->with($this->relations())
            ->where('teacher_id', $teacher->id)
            ->whereDate('session_date', '>=', $start->toDateString())
            ->whereDate('session_date', '<=', $end->toDateString())
            ->orderBy('session_date')
            ->orderBy('start_at')
            ->orderBy('id')
            ->get();
    }

    /**
     * Get the relations needed to render teacher schedule sessions.
     *
     * @return array<int, string>
     */
    private function relations(): array
    {
        return [
            'schoolClass',
            'subject',
            'classroom',
            'teacher',
            'schedule.scheduleVersion.scheduleConfig',
        ];
    }

    /** Resolve the Monday of the requested week, falling back to the current week. */
    private function weekStart(mixed $value): CarbonImmutable
    {
        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1) {
            try {
                $date = CarbonImmutable::createFromFormat('Y-m-d', $value);
            } catch (\Throwable) {
                $date = null;
            }

            if ($date !== null && $date->format('Y-m-d') === $value) {
                return $date->startOfWeek(CarbonImmutable::MONDAY);
            }
        }

        return CarbonImmutable::now()->startOfWeek(CarbonImmutable::MONDAY);
    }
}
