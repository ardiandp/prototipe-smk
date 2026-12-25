@extends('layouts.adminlte')

@section('title', 'Jadwal Mingguan')
@section('page_heading', 'Jadwal Mingguan')

@section('content')
@php
    $selectedVersionLabel = $selectedVersion
        ? ($selectedVersion->scheduleConfig?->name ?? '-')
            .' - '.($selectedVersion->scheduleConfig?->academicYear?->name ?? '-')
            .' / '.($selectedVersion->scheduleConfig?->semester?->name ?? '-')
            .' (v'.$selectedVersion->version_number.')'
        : null;
    $selectedVersionStatusClass = $selectedVersion ? match ($selectedVersion->status) {
        'published' => 'text-bg-success',
        'review' => 'text-bg-info',
        'archived' => 'text-bg-secondary',
        default => 'text-bg-warning',
    } : 'text-bg-light';
@endphp

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="card-title mb-0">Jadwal Pelajaran Mingguan</h3>
        <div class="d-flex flex-wrap gap-2">
            @can('view.schedules')
                <a href="{{ route('schedules.conflicts', $selectedVersionId ? ['schedule_version_id' => $selectedVersionId] : []) }}" class="btn btn-outline-info btn-sm">Validasi Konflik</a>
            @endcan
            @if ($selectedVersion && $selectedVersion->status === 'published')
                @can('view.schedule-occurrences')
                    <a href="{{ route('schedule-occurrences.index', ['schedule_version_id' => $selectedVersion->id]) }}" class="btn btn-outline-success btn-sm">Sesi Aktual</a>
                @endcan
                @can('generate.schedule-occurrences')
                    <a href="{{ route('schedule-occurrences.create', ['schedule_version_id' => $selectedVersion->id]) }}" class="btn btn-outline-primary btn-sm">Generate Sesi</a>
                @endcan
            @endif
            @if (! $selectedVersion || $selectedVersion->status === 'draft')
                @can('create.schedules')
                    <a href="{{ route('schedules.create', $selectedVersionId ? ['schedule_version_id' => $selectedVersionId] : []) }}" class="btn btn-primary btn-sm">Tambah Jadwal</a>
                @endcan
            @endif
        </div>
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('schedules.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-xl-3">
                <label for="schedule_version_id" class="form-label">Versi Jadwal</label>
                <select id="schedule_version_id" name="schedule_version_id" class="form-select">
                    @forelse ($scheduleVersions as $version)
                        <option value="{{ $version->id }}" @selected((string) $selectedVersionId === (string) $version->id)>
                            {{ $version->scheduleConfig?->name ?? '-' }} - {{ $version->scheduleConfig?->academicYear?->name ?? '-' }} / {{ $version->scheduleConfig?->semester?->name ?? '-' }} (v{{ $version->version_number }}, {{ \App\Models\ScheduleVersion::STATUS_LABELS[$version->status] ?? ucfirst($version->status) }})
                        </option>
                    @empty
                        <option value="">Belum ada versi jadwal</option>
                    @endforelse
                </select>
            </div>
            <div class="col-md-6 col-xl-2">
                <label for="day_of_week" class="form-label">Hari</label>
                <select id="day_of_week" name="day_of_week" class="form-select">
                    <option value="">Semua hari</option>
                    @foreach ($days as $value => $label)
                        <option value="{{ $value }}" @selected((string) $dayOfWeek === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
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
            <div class="col-md-6 col-xl-2">
                <label for="teacher_id" class="form-label">Guru</label>
                <select id="teacher_id" name="teacher_id" class="form-select">
                    <option value="">Semua guru</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((string) $teacherId === (string) $teacher->id)>{{ $teacher->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-xl-2">
                <label for="classroom_id" class="form-label">Ruang</label>
                <select id="classroom_id" name="classroom_id" class="form-select">
                    <option value="">Semua ruang</option>
                    @foreach ($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) $classroomId === (string) $classroom->id)>{{ $classroom->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 col-xl-1">
                <label for="q" class="form-label">Cari</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="Mapel / guru">
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Terapkan</button>
                <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    @if ($selectedVersion)
        <div class="card-body border-bottom py-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="fw-semibold">{{ $selectedVersionLabel }}</span>
                <span class="badge {{ $selectedVersionStatusClass }}">{{ \App\Models\ScheduleVersion::STATUS_LABELS[$selectedVersion->status] ?? ucfirst($selectedVersion->status) }}</span>
                <span class="text-muted small">{{ $schedules->count() }} entri jadwal ditampilkan</span>
                @can('view.schedule-configs')
                    <a href="{{ route('schedule-configs.show', $selectedVersion->schedule_config_id) }}" class="btn btn-sm btn-outline-secondary ms-auto">Detail Versi</a>
                @endcan
            </div>
            @if ($selectedVersion->status !== 'draft')
                <div class="alert alert-info mt-2 mb-0 py-2 small">
                    Versi berstatus
                    <span class="badge text-bg-info">{{ \App\Models\ScheduleVersion::STATUS_LABELS[$selectedVersion->status] ?? ucfirst($selectedVersion->status) }}</span>
                    bersifat hanya-baca. Hanya versi berstatus Draft yang dapat diubah.
                </div>
            @endif
        </div>
    @endif
    <div class="card-body">
        @if (! $selectedVersion)
            <div class="alert alert-info mb-0">Belum ada versi jadwal yang dapat ditampilkan. Buat konfigurasi dan versi jadwal terlebih dahulu.</div>
        @else
            @if ($schedules->isEmpty())
                <div class="alert alert-info">Belum ada entri jadwal yang cocok dengan filter pada versi ini.</div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width: 170px;">Slot Jam Pelajaran</th>
                            @foreach ($days as $dayValue => $dayName)
                                <th class="text-center" style="min-width: 190px;">{{ $dayName }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($periodSlots as $periodSlot)
                            <tr class="{{ $periodSlot->slot_type !== 'lesson' ? 'table-light' : '' }}">
                                <td>
                                    <div class="fw-semibold">#{{ $periodSlot->period_number }} {{ $periodSlot->name }}</div>
                                    <div class="small text-muted">{{ $periodSlot->startTimeLabel() }} - {{ $periodSlot->endTimeLabel() }}</div>
                                    <span class="badge {{ $periodSlot->slot_type === 'lesson' ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                        {{ $periodSlot->slotTypeLabel() }}
                                    </span>
                                </td>
                                @foreach ($days as $dayValue => $dayName)
                                    @php
                                        $cellSchedules = $schedulesByCell->get($dayValue.'-'.$periodSlot->period_number, collect());
                                    @endphp
                                    <td class="align-top">
                                        @foreach ($cellSchedules as $schedule)
                                            <div class="border rounded p-2 mb-2 bg-light">
                                                <div class="fw-semibold">{{ $schedule->subject?->name ?? '-' }}</div>
                                                <div class="small fw-semibold">{{ $schedule->schoolClass?->name ?? '-' }}</div>
                                                <div class="small text-muted">{{ $schedule->teacher?->full_name ?? '-' }}</div>
                                                <div class="small text-muted">{{ $schedule->classroom?->name ?? '-' }}</div>
                                                <div class="small text-muted">
                                                    {{ $schedule->periodRangeLabel() }}
                                                    ({{ $schedule->startPeriodSlot?->startTimeLabel() ?? '-' }}-{{ $schedule->endPeriodSlot?->endTimeLabel() ?? '-' }})
                                                </div>
                                                <div class="small mt-1">
                                                    <span class="badge {{ $schedule->status === 'draft' ? 'text-bg-warning' : ($schedule->status === 'published' ? 'text-bg-success' : 'text-bg-secondary') }}">
                                                        {{ \App\Models\Schedule::STATUS_LABELS[$schedule->status] ?? ucfirst($schedule->status) }}
                                                    </span>
                                                </div>
                                                @if ($selectedVersion->status === 'draft' && $schedule->status === 'draft')
                                                    <div class="d-flex gap-1 mt-2">
                                                        @can('update.schedules')
                                                            <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-outline-primary btn-sm py-0 px-1">Ubah</a>
                                                        @endcan
                                                        @can('delete.schedules')
                                                            <form method="POST" action="{{ route('schedules.destroy', $schedule) }}" class="d-inline" onsubmit="return confirm('Hapus entri jadwal mingguan ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-1">Hapus</button>
                                                            </form>
                                                        @endcan
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($days) + 1 }}" class="text-center text-muted py-4">Belum ada slot jam pelajaran aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
