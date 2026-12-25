@extends('layouts.adminlte')

@section('title', 'Detail Konfigurasi Jadwal')
@section('page_heading', 'Detail Konfigurasi Jadwal')

@section('content')
@php
    $statusClass = match ($scheduleConfig->status) {
        'active' => 'text-bg-success',
        'archived' => 'text-bg-secondary',
        default => 'text-bg-warning',
    };
@endphp

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Konfigurasi Jadwal</h3>
        <div class="d-flex gap-2">
            @can('update.schedule-configs')
                <a href="{{ route('schedule-configs.edit', $scheduleConfig) }}" class="btn btn-primary btn-sm">Ubah Konfigurasi</a>
            @endcan
            <a href="{{ route('schedule-configs.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama Konfigurasi</dt>
            <dd class="col-sm-9 fw-semibold">{{ $scheduleConfig->name }}</dd>

            <dt class="col-sm-3">Tahun Ajaran</dt>
            <dd class="col-sm-9">{{ $scheduleConfig->academicYear?->name ?? '-' }}</dd>

            <dt class="col-sm-3">Semester</dt>
            <dd class="col-sm-9">{{ $scheduleConfig->semester?->name ?? '-' }}</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">
                <span class="badge {{ $statusClass }}">{{ \App\Models\ScheduleConfig::STATUS_LABELS[$scheduleConfig->status] ?? ucfirst($scheduleConfig->status) }}</span>
            </dd>

            <dt class="col-sm-3">Jumlah Versi</dt>
            <dd class="col-sm-9">{{ $versions->count() }} versi</dd>
        </dl>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Versi Jadwal</h3>
        @can('create.schedule-versions')
            <a href="{{ route('schedule-versions.create', ['schedule_config_id' => $scheduleConfig->id]) }}" class="btn btn-primary btn-sm">Tambah Versi Draft</a>
        @endcan
    </div>
    <div class="card-body border-bottom py-2">
        <div class="small text-muted">
            Alur publikasi: <span class="badge text-bg-warning">Draft</span>
            &rarr; <span class="badge text-bg-info">Review</span>
            &rarr; <span class="badge text-bg-success">Dipublikasikan</span>
            &rarr; <span class="badge text-bg-secondary">Diarsipkan</span>.
            Hanya versi Review yang lolos validasi yang dapat dipublikasikan; versi Dipublikasikan dan Diarsipkan bersifat hanya-baca.
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor Versi</th>
                    <th>Status</th>
                    <th>Dibuat Oleh</th>
                    <th>Catatan</th>
                    <th>Validasi &amp; Kelas Terdampak</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($versions as $version)
                    @php
                        $meta = $versionMeta[$version->id] ?? [
                            'schedule_count' => 0,
                            'conflicts' => [],
                            'affected_classes' => [],
                        ];
                        $versionStatusClass = match ($version->status) {
                            'published' => 'text-bg-success',
                            'review' => 'text-bg-info',
                            'archived' => 'text-bg-secondary',
                            default => 'text-bg-warning',
                        };
                    @endphp
                    <tr class="{{ $version->status === 'published' ? 'table-success' : ($version->status === 'draft' ? 'table-warning' : '') }}">
                        <td class="fw-semibold font-monospace">
                            v{{ $version->version_number }}
                            <div class="small text-muted fw-normal">{{ $version->created_at?->format('d/m/Y H:i') ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $versionStatusClass }}">{{ \App\Models\ScheduleVersion::STATUS_LABELS[$version->status] ?? ucfirst($version->status) }}</span>
                            @if ($version->published_at)
                                <div class="small text-muted mt-1">
                                    {{ $version->publisher?->name ?? '-' }}
                                    &middot; {{ $version->published_at->format('d/m/Y H:i') }}
                                </div>
                            @endif
                        </td>
                        <td>{{ $version->creator?->name ?? '-' }}</td>
                        <td>{{ $version->notes ?: '-' }}</td>
                        <td>
                            <div class="small mb-1">{{ $meta['schedule_count'] }} entri jadwal</div>
                            @if ($meta['schedule_count'] === 0)
                                <span class="badge text-bg-secondary">Belum ada entri</span>
                            @elseif (count($meta['conflicts']) > 0)
                                <span class="badge text-bg-danger">{{ count($meta['conflicts']) }} konflik</span>
                            @else
                                <span class="badge text-bg-success">Valid</span>
                            @endif
                            @if ($meta['affected_classes'] !== [])
                                <div class="mt-1 d-flex flex-wrap gap-1">
                                    @foreach ($meta['affected_classes'] as $className)
                                        <span class="badge text-bg-light border">{{ $className }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="text-end">
                            @include('schedule_versions._actions', ['version' => $version])
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada versi untuk konfigurasi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
