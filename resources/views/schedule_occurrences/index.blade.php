@extends('layouts.adminlte')

@section('title', 'Sesi Aktual')
@section('page_heading', 'Sesi Aktual')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="card-title mb-0">Sesi Aktual Jadwal</h3>
        <div class="d-flex flex-wrap gap-2">
            @can('generate.schedule-occurrences')
                <a href="{{ route('schedule-occurrences.create', $scheduleVersionId ? ['schedule_version_id' => $scheduleVersionId] : []) }}" class="btn btn-primary btn-sm">Generate Sesi</a>
            @endcan
            @can('view.schedules')
                <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary btn-sm">Jadwal Mingguan</a>
            @endcan
        </div>
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('schedule-occurrences.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-xl-3">
                <label for="schedule_version_id" class="form-label">Versi Jadwal</label>
                <select id="schedule_version_id" name="schedule_version_id" class="form-select">
                    <option value="">Semua versi</option>
                    @foreach ($scheduleVersions as $version)
                        <option value="{{ $version->id }}" @selected((string) $scheduleVersionId === (string) $version->id)>
                            {{ $version->scheduleConfig?->name ?? '-' }} - {{ $version->scheduleConfig?->academicYear?->name ?? '-' }} / {{ $version->scheduleConfig?->semester?->name ?? '-' }} (v{{ $version->version_number }}, {{ \App\Models\ScheduleVersion::STATUS_LABELS[$version->status] ?? ucfirst($version->status) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-xl-2">
                <label for="date_from" class="form-label">Dari Tanggal</label>
                <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}" class="form-control">
            </div>
            <div class="col-md-6 col-xl-2">
                <label for="date_to" class="form-label">Sampai Tanggal</label>
                <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}" class="form-control">
            </div>
            <div class="col-md-6 col-xl-2">
                <label for="class_id" class="form-label">Kelas</label>
                <select id="class_id" name="class_id" class="form-select">
                    <option value="">Semua kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((string) $classId === (string) $class->id)>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-xl-1">
                <label for="teacher_id" class="form-label">Guru</label>
                <select id="teacher_id" name="teacher_id" class="form-select">
                    <option value="">Semua guru</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((string) $teacherId === (string) $teacher->id)>{{ $teacher->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-xl-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="q" class="form-label">Cari</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="Mapel / guru / kelas / ruang">
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Terapkan</button>
                <a href="{{ route('schedule-occurrences.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Kelas / Mapel</th>
                    <th>Guru / Ruang</th>
                    <th>Sumber Jadwal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($scheduleOccurrences as $occurrence)
                    @php
                        $statusClass = match ($occurrence->status) {
                            'scheduled' => 'text-bg-info',
                            'completed' => 'text-bg-success',
                            'cancelled' => 'text-bg-danger',
                            default => 'text-bg-secondary',
                        };
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $occurrence->dayName() }}, {{ $occurrence->session_date?->format('d/m/Y') ?? '-' }}</div>
                            <div class="small text-muted">{{ $occurrence->session_date?->format('Y-m-d') ?? '-' }}</div>
                        </td>
                        <td class="font-monospace">{{ $occurrence->timeRangeLabel() }}</td>
                        <td>
                            <div class="fw-semibold">{{ $occurrence->schoolClass?->name ?? '-' }}</div>
                            <div class="small text-muted">{{ $occurrence->subject?->name ?? '-' }}</div>
                        </td>
                        <td>
                            <div>{{ $occurrence->teacher?->full_name ?? '-' }}</div>
                            <div class="small text-muted">{{ $occurrence->classroom?->name ?? '-' }}</div>
                        </td>
                        <td>
                            <div>{{ $occurrence->schedule?->scheduleVersion?->scheduleConfig?->name ?? '-' }}</div>
                            <div class="small text-muted">
                                {{ $occurrence->schedule?->scheduleVersion ? 'v'.$occurrence->schedule->scheduleVersion->version_number : '-' }}
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $statusClass }}">{{ $occurrence->statusLabel() }}</span>
                            @if ($occurrence->status === 'cancelled')
                                <div class="small text-muted mt-1">{{ $occurrence->cancellation_reason ?: '-' }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            @if ($occurrence->status === 'scheduled')
                                @can('cancel.schedule-occurrences')
                                    <form method="POST" action="{{ route('schedule-occurrences.cancel', $occurrence) }}" class="d-flex flex-column align-items-end gap-1" onsubmit="return confirm('Batalkan sesi aktual ini?')">
                                        @csrf
                                        <input type="text" name="reason" class="form-control form-control-sm" style="min-width: 180px;" placeholder="Alasan pembatalan" maxlength="500" required>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                    </form>
                                @endcan
                            @else
                                <span class="small text-muted">Tidak ada aksi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada sesi aktual yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($scheduleOccurrences->hasPages())
        <div class="card-footer">
            {{ $scheduleOccurrences->links() }}
        </div>
    @endif
</div>
@endsection
