@extends('layouts.adminlte')

@section('title', 'Daftar Versi Jadwal')
@section('page_heading', 'Daftar Versi Jadwal')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Versi Jadwal</h3>
        <div class="d-flex gap-2">
            @can('view.schedule-configs')
                <a href="{{ route('schedule-configs.index') }}" class="btn btn-outline-secondary btn-sm">Konfigurasi Jadwal</a>
            @endcan
            @can('create.schedule-versions')
                <a href="{{ route('schedule-versions.create') }}" class="btn btn-primary btn-sm">Tambah Versi Draft</a>
            @endcan
        </div>
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('schedule-versions.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-xl-4">
                <label for="q" class="form-label">Cari Konfigurasi</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Reguler atau 2026/2027">
            </div>
            <div class="col-md-6 col-xl-4">
                <label for="schedule_config_id" class="form-label">Konfigurasi</label>
                <select id="schedule_config_id" name="schedule_config_id" class="form-select">
                    <option value="">Semua konfigurasi</option>
                    @foreach ($scheduleConfigs as $scheduleConfig)
                        <option value="{{ $scheduleConfig->id }}" @selected((string) $scheduleConfigId === (string) $scheduleConfig->id)>
                            {{ $scheduleConfig->name }} - {{ $scheduleConfig->academicYear?->name ?? '-' }} / {{ $scheduleConfig->semester?->name ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('schedule-versions.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Konfigurasi</th>
                    <th class="text-center">Versi</th>
                    <th>Status</th>
                    <th>Dibuat Oleh</th>
                    <th>Catatan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($scheduleVersions as $version)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $version->scheduleConfig?->name ?? '-' }}</div>
                            <div class="small text-muted">
                                {{ $version->scheduleConfig?->academicYear?->name ?? '-' }}
                                &middot;
                                {{ $version->scheduleConfig?->semester?->name ?? '-' }}
                            </div>
                        </td>
                        <td class="text-center fw-semibold font-monospace">v{{ $version->version_number }}</td>
                        <td>
                            @php
                                $statusClass = match ($version->status) {
                                    'published' => 'text-bg-success',
                                    'review' => 'text-bg-info',
                                    'archived' => 'text-bg-secondary',
                                    default => 'text-bg-warning',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ $statuses[$version->status] ?? ucfirst($version->status) }}</span>
                        </td>
                        <td>{{ $version->creator?->name ?? '-' }}</td>
                        <td>{{ $version->notes ?: '-' }}</td>
                        <td class="text-end">
                            @if ($version->scheduleConfig)
                                <a href="{{ route('schedule-configs.show', $version->scheduleConfig) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @endif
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
                        <td colspan="6" class="text-center text-muted py-4">Belum ada versi jadwal yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
