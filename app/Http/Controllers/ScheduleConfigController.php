<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ScheduleConfig;
use App\Models\ScheduleVersion;
use App\Models\Semester;
use App\Services\SchedulePublicationService;
use App\Services\ScheduleValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ScheduleConfigController extends Controller
{
    public function __construct(
        private readonly ScheduleValidator $scheduleValidator,
        private readonly SchedulePublicationService $schedulePublicationService,
    ) {}

    /** Display a searchable, filterable list of schedule configurations. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.schedule-configs'), 403);

        $filters = [
            'search' => trim((string) $request->query('q')),
            'academic_year_id' => $request->query('academic_year_id'),
            'semester_id' => $request->query('semester_id'),
            'status' => $request->query('status'),
        ];

        $scheduleConfigs = ScheduleConfig::query()
            ->with(['academicYear', 'semester'])
            ->withCount('scheduleVersions')
            ->withMax('scheduleVersions', 'version_number')
            ->when($filters['search'] !== '', function ($query) use ($filters): void {
                $search = $filters['search'];

                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('academicYear', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('semester', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(filled($filters['academic_year_id']), fn ($query) => $query->where('academic_year_id', $filters['academic_year_id']))
            ->when(filled($filters['semester_id']), fn ($query) => $query->where('semester_id', $filters['semester_id']))
            ->when(in_array($filters['status'], ScheduleConfig::STATUSES, true), fn ($query) => $query->where('status', $filters['status']))
            ->orderByDesc('academic_year_id')
            ->orderBy('name')
            ->get();

        return view('schedule_configs.index', $this->formOptions() + [
            'scheduleConfigs' => $scheduleConfigs,
            'search' => $filters['search'],
            'academicYearId' => $filters['academic_year_id'],
            'semesterId' => $filters['semester_id'],
            'status' => $filters['status'],
        ]);
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.schedule-configs'), 403);

        return view('schedule_configs.create', $this->formOptions());
    }

    /** Store a schedule configuration together with its initial draft version. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.schedule-configs'), 403);

        $validated = $this->validateConfig($request);

        DB::transaction(function () use ($request, $validated): void {
            $scheduleConfig = ScheduleConfig::query()->create($validated);

            ScheduleVersion::query()->create([
                'schedule_config_id' => $scheduleConfig->id,
                'version_number' => 1,
                'status' => 'draft',
                'created_by' => $request->user()->getKey(),
                'notes' => 'Draft awal konfigurasi jadwal.',
            ]);
        });

        return redirect()->route('schedule-configs.index')
            ->with('success', 'Konfigurasi jadwal dan versi draft 1 berhasil dibuat.');
    }

    /** Show the specified configuration and its versions. */
    public function show(ScheduleConfig $scheduleConfig): View
    {
        abort_unless(Gate::allows('view.schedule-configs'), 403);

        $scheduleConfig->load(['academicYear', 'semester']);

        $versions = $scheduleConfig->scheduleVersions()
            ->with(['scheduleConfig.academicYear', 'scheduleConfig.semester', 'creator', 'publisher'])
            ->withCount('schedules as schedule_count')
            ->orderByDesc('version_number')
            ->get();

        $versionMeta = [];

        foreach ($versions as $version) {
            $versionMeta[$version->id] = [
                'schedule_count' => (int) $version->schedule_count,
                'conflicts' => $this->scheduleValidator->detectConflicts($version->id),
                'affected_classes' => $this->schedulePublicationService->affectedClasses($version),
            ];
        }

        return view('schedule_configs.show', compact('scheduleConfig', 'versions', 'versionMeta'));
    }

    /** Show the edit form. */
    public function edit(ScheduleConfig $scheduleConfig): View
    {
        abort_unless(Gate::allows('update.schedule-configs'), 403);

        return view('schedule_configs.edit', $this->formOptions() + [
            'scheduleConfig' => $scheduleConfig,
        ]);
    }

    /** Update the specified schedule configuration. */
    public function update(Request $request, ScheduleConfig $scheduleConfig): RedirectResponse
    {
        abort_unless(Gate::allows('update.schedule-configs'), 403);

        $scheduleConfig->update($this->validateConfig($request));

        return redirect()->route('schedule-configs.index')
            ->with('success', 'Konfigurasi jadwal berhasil diperbarui.');
    }

    /** Remove the specified schedule configuration when it has no versions. */
    public function destroy(ScheduleConfig $scheduleConfig): RedirectResponse
    {
        abort_unless(Gate::allows('delete.schedule-configs'), 403);

        if ($scheduleConfig->scheduleVersions()->exists()) {
            return back()->withErrors([
                'schedule_config' => 'Konfigurasi jadwal masih memiliki versi. Hapus seluruh versi terlebih dahulu sebelum menghapus konfigurasi.',
            ]);
        }

        $scheduleConfig->delete();

        return redirect()->route('schedule-configs.index')
            ->with('success', 'Konfigurasi jadwal berhasil dihapus.');
    }

    /**
     * Build shared form and filter options.
     *
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'academicYears' => AcademicYear::query()->orderByDesc('start_date')->get(),
            'semesters' => Semester::query()->with('academicYear')->orderByDesc('start_date')->get(),
            'statuses' => ScheduleConfig::STATUS_LABELS,
        ];
    }

    /**
     * Validate a schedule configuration payload and period consistency.
     *
     * @return array<string, mixed>
     */
    private function validateConfig(Request $request): array
    {
        $validated = $request->validate([
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'semester_id' => ['required', 'integer', 'exists:semesters,id'],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', Rule::in(ScheduleConfig::STATUSES)],
        ]);

        $semester = Semester::query()->find($validated['semester_id']);

        if (! $semester || (int) $semester->academic_year_id !== (int) $validated['academic_year_id']) {
            throw ValidationException::withMessages([
                'semester_id' => 'Semester yang dipilih tidak sesuai dengan tahun ajaran yang dipilih.',
            ]);
        }

        return $validated;
    }
}
