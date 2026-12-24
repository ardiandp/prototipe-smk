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
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor Versi</th>
                    <th>Status</th>
                    <th>Dibuat Oleh</th>
                    <th>Dibuat Pada</th>
                    <th>Catatan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($versions as $version)
                    <tr>
                        <td class="fw-semibold font-monospace">v{{ $version->version_number }}</td>
                        <td>
                            @php
                                $versionStatusClass = match ($version->status) {
                                    'published' => 'text-bg-success',
                                    'review' => 'text-bg-info',
                                    'archived' => 'text-bg-secondary',
                                    default => 'text-bg-warning',
                                };
                            @endphp
                            <span class="badge {{ $versionStatusClass }}">{{ \App\Models\ScheduleVersion::STATUS_LABELS[$version->status] ?? ucfirst($version->status) }}</span>
                        </td>
                        <td>{{ $version->creator?->name ?? '-' }}</td>
                        <td>{{ $version->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>{{ $version->notes ?: '-' }}</td>
                        <td class="text-end">
                            @can('update.schedule-versions')
                                <a href="{{ route('schedule-versions.edit', $version) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.schedule-versions')
                                <form method="POST" action="{{ route('schedule-versions.destroy', $version) }}" class="d-inline" onsubmit="return confirm('Hapus versi jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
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
