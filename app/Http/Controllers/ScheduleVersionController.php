<?php

namespace App\Http\Controllers;

use App\Models\ScheduleConfig;
use App\Models\ScheduleVersion;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleVersionController extends Controller
{
    /** Display a searchable, filterable list of schedule versions. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.schedule-versions'), 403);

        $search = trim((string) $request->query('q'));
        $scheduleConfigId = $request->query('schedule_config_id');
        $status = $request->query('status');

        $scheduleVersions = ScheduleVersion::query()
            ->with(['scheduleConfig.academicYear', 'scheduleConfig.semester', 'creator'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('scheduleConfig', function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('academicYear', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('semester', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(filled($scheduleConfigId), fn ($query) => $query->where('schedule_config_id', $scheduleConfigId))
            ->when(in_array($status, ScheduleVersion::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->orderByDesc('schedule_config_id')
            ->orderByDesc('version_number')
            ->get();

        return view('schedule_versions.index', [
            'scheduleVersions' => $scheduleVersions,
            'scheduleConfigs' => ScheduleConfig::query()
                ->with(['academicYear', 'semester'])
                ->orderBy('name')
                ->get(),
            'statuses' => ScheduleVersion::STATUS_LABELS,
            'search' => $search,
            'scheduleConfigId' => $scheduleConfigId,
            'status' => $status,
        ]);
    }

    /** Show the create form. */
    public function create(Request $request): View
    {
        abort_unless(Gate::allows('create.schedule-versions'), 403);

        $selectedConfigId = old('schedule_config_id', $request->query('schedule_config_id'));

        return view('schedule_versions.create', [
            'scheduleConfigs' => $this->scheduleConfigs(),
            'selectedConfigId' => $selectedConfigId,
            'suggestedVersionNumber' => $this->nextVersionNumber($selectedConfigId),
        ]);
    }

    /** Store a new draft schedule version. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.schedule-versions'), 403);

        $validated = $this->validateVersion($request);
        $scheduleVersion = ScheduleVersion::query()->create([
            'schedule_config_id' => $validated['schedule_config_id'],
            'version_number' => $validated['version_number'],
            'status' => 'draft',
            'created_by' => $request->user()->getKey(),
            'notes' => $this->normalizeNotes($validated['notes'] ?? null),
        ]);

        return redirect()->route('schedule-configs.show', $scheduleVersion->schedule_config_id)
            ->with('success', 'Versi draft '.$scheduleVersion->version_number.' berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(ScheduleVersion $scheduleVersion): View
    {
        abort_unless(Gate::allows('update.schedule-versions'), 403);

        $scheduleVersion->load('scheduleConfig.academicYear', 'scheduleConfig.semester');

        return view('schedule_versions.edit', [
            'scheduleVersion' => $scheduleVersion,
        ]);
    }

    /** Update the specified draft schedule version. */
    public function update(Request $request, ScheduleVersion $scheduleVersion): RedirectResponse
    {
        abort_unless(Gate::allows('update.schedule-versions'), 403);

        $validated = $this->validateVersion($request, $scheduleVersion);
        $data = ['version_number' => $validated['version_number']];

        if (array_key_exists('notes', $validated)) {
            $data['notes'] = $this->normalizeNotes($validated['notes']);
        }

        $scheduleVersion->update($data);

        return redirect()->route('schedule-configs.show', $scheduleVersion->schedule_config_id)
            ->with('success', 'Versi draft berhasil diperbarui.');
    }

    /** Remove the specified schedule version. */
    public function destroy(ScheduleVersion $scheduleVersion): RedirectResponse
    {
        abort_unless(Gate::allows('delete.schedule-versions'), 403);

        if ($scheduleVersion->schedules()->exists()) {
            return back()->withErrors([
                'schedule_version' => 'Versi jadwal masih memiliki jadwal mingguan dan tidak dapat dihapus. Hapus entri jadwal terlebih dahulu.',
            ]);
        }

        $scheduleConfigId = $scheduleVersion->schedule_config_id;
        $scheduleVersion->delete();

        return redirect()->route('schedule-configs.show', $scheduleConfigId)
            ->with('success', 'Versi jadwal berhasil dihapus.');
    }

    /**
     * Validate a schedule version payload and enforce unique numbers per config.
     *
     * @return array<string, mixed>
     */
    private function validateVersion(Request $request, ?ScheduleVersion $scheduleVersion = null): array
    {
        $scheduleConfigId = $scheduleVersion?->schedule_config_id ?? $request->input('schedule_config_id');
        $rules = [
            'version_number' => [
                'required',
                'integer',
                'min:1',
                'max:9999',
                Rule::unique('schedule_versions', 'version_number')
                    ->where(fn ($query) => $query->where('schedule_config_id', $scheduleConfigId))
                    ->ignore($scheduleVersion?->getKey()),
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];

        if ($scheduleVersion === null) {
            $rules['schedule_config_id'] = ['required', 'integer', 'exists:schedule_configs,id'];
        }

        return $request->validate($rules, [
            'version_number.unique' => 'Nomor versi sudah digunakan pada konfigurasi jadwal ini.',
        ]);
    }

    /** @return Collection<int, ScheduleConfig> */
    private function scheduleConfigs()
    {
        return ScheduleConfig::query()
            ->with(['academicYear', 'semester'])
            ->orderBy('name')
            ->get();
    }

    /** Suggest the next version number for the selected configuration. */
    private function nextVersionNumber(mixed $scheduleConfigId): int
    {
        if (! filled($scheduleConfigId)) {
            return 1;
        }

        $latest = ScheduleVersion::query()
            ->where('schedule_config_id', $scheduleConfigId)
            ->max('version_number');

        return ((int) $latest) + 1;
    }

    /** Normalize optional notes to null when blank. */
    private function normalizeNotes(?string $notes): ?string
    {
        $trimmed = trim((string) $notes);

        return $trimmed === '' ? null : $trimmed;
    }
}
