<?php

namespace App\Http\Controllers;

use App\Models\ScheduleOccurrence;
use App\Models\ScheduleVersion;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Services\ScheduleOccurrenceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ScheduleOccurrenceController extends Controller
{
    public function __construct(private readonly ScheduleOccurrenceService $occurrenceService) {}

    /** Display a filterable list of actual schedule occurrences. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.schedule-occurrences'), 403);

        $filters = [
            'search' => trim((string) $request->query('q')),
            'schedule_version_id' => $request->query('schedule_version_id'),
            'status' => $request->query('status'),
            'date_from' => $this->validDate($request->query('date_from')),
            'date_to' => $this->validDate($request->query('date_to')),
            'class_id' => $request->query('class_id'),
            'teacher_id' => $request->query('teacher_id'),
        ];

        $scheduleOccurrences = ScheduleOccurrence::query()
            ->with([
                'schedule.scheduleVersion.scheduleConfig',
                'schoolClass',
                'teacher',
                'subject',
                'classroom',
            ])
            ->when(
                filled($filters['schedule_version_id']),
                fn ($query) => $query->whereHas(
                    'schedule',
                    fn ($query) => $query->where('schedule_version_id', $filters['schedule_version_id'])
                )
            )
            ->when(
                in_array($filters['status'], ScheduleOccurrence::STATUSES, true),
                fn ($query) => $query->where('status', $filters['status'])
            )
            ->when($filters['date_from'] !== null, fn ($query) => $query->whereDate('session_date', '>=', $filters['date_from']))
            ->when($filters['date_to'] !== null, fn ($query) => $query->whereDate('session_date', '<=', $filters['date_to']))
            ->when(filled($filters['class_id']), fn ($query) => $query->where('class_id', $filters['class_id']))
            ->when(filled($filters['teacher_id']), fn ($query) => $query->where('teacher_id', $filters['teacher_id']))
            ->when($filters['search'] !== '', function ($query) use ($filters): void {
                $search = $filters['search'];

                $query->where(function ($query) use ($search): void {
                    $query->whereHas('subject', function ($query) use ($search): void {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    })->orWhereHas('schoolClass', fn ($query) => $query->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('teacher', function ($query) use ($search): void {
                            $query->where('full_name', 'like', "%{$search}%")
                                ->orWhere('employee_number', 'like', "%{$search}%");
                        })
                        ->orWhereHas('classroom', function ($query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('session_date')
            ->orderBy('start_at')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('schedule_occurrences.index', [
            'scheduleOccurrences' => $scheduleOccurrences,
            'statuses' => ScheduleOccurrence::STATUS_LABELS,
            'scheduleVersions' => ScheduleVersion::query()
                ->with(['scheduleConfig.academicYear', 'scheduleConfig.semester'])
                ->orderByDesc('schedule_config_id')
                ->orderByDesc('version_number')
                ->get(),
            'classes' => SchoolClass::query()->orderBy('name')->get(),
            'teachers' => Teacher::query()->orderBy('full_name')->get(),
            'search' => $filters['search'],
            'scheduleVersionId' => $filters['schedule_version_id'],
            'status' => $filters['status'],
            'dateFrom' => $filters['date_from'],
            'dateTo' => $filters['date_to'],
            'classId' => $filters['class_id'],
            'teacherId' => $filters['teacher_id'],
        ]);
    }

    /** Show the occurrence generator form for published schedule versions. */
    public function create(Request $request): View
    {
        abort_unless(Gate::allows('generate.schedule-occurrences'), 403);

        $publishedVersions = ScheduleVersion::query()
            ->where('status', 'published')
            ->with(['scheduleConfig.academicYear', 'scheduleConfig.semester'])
            ->withCount('schedules as schedule_count')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $selectedVersionId = old(
            'schedule_version_id',
            $request->query('schedule_version_id', $publishedVersions->first()?->id)
        );

        return view('schedule_occurrences.create', [
            'publishedVersions' => $publishedVersions,
            'selectedVersionId' => $selectedVersionId,
            'startDate' => old('start_date', now()->startOfWeek()->toDateString()),
            'endDate' => old('end_date', now()->startOfWeek()->addDays(13)->toDateString()),
        ]);
    }

    /** Generate occurrences for the selected published version and date range. */
    public function generate(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('generate.schedule-occurrences'), 403);

        $validated = $request->validate([
            'schedule_version_id' => ['required', 'integer', 'exists:schedule_versions,id'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal awal.',
        ]);

        $scheduleVersion = ScheduleVersion::query()->findOrFail($validated['schedule_version_id']);
        $summary = $this->occurrenceService->generate(
            $scheduleVersion,
            $validated['start_date'],
            $validated['end_date'],
            $request->user(),
            $request
        );

        return redirect()
            ->route('schedule-occurrences.index', [
                'schedule_version_id' => $scheduleVersion->id,
                'date_from' => $validated['start_date'],
                'date_to' => $validated['end_date'],
            ])
            ->with(
                'success',
                'Generate sesi selesai: '.$summary['created'].' sesi dibuat, '.$summary['skipped'].' sesi dilewati.'
            );
    }

    /** Cancel a scheduled occurrence with a mandatory reason. */
    public function cancel(Request $request, ScheduleOccurrence $scheduleOccurrence): RedirectResponse
    {
        abort_unless(Gate::allows('cancel.schedule-occurrences'), 403);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'reason.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        $this->occurrenceService->cancel(
            $scheduleOccurrence,
            $request->user(),
            $validated['reason'],
            $request
        );

        return back()->with('success', 'Sesi aktual berhasil dibatalkan.');
    }

    /** Return the date string only when it matches YYYY-MM-DD. */
    private function validDate(mixed $value): ?string
    {
        if (! is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            return null;
        }

        return $value;
    }
}
