@extends('layouts.adminlte')

@section('title', 'Versi dan Publikasi')
@section('page_heading', 'Versi dan Publikasi')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Konfigurasi Jadwal</h3>
        <div class="d-flex gap-2">
            @can('view.schedule-versions')
                <a href="{{ route('schedule-versions.index') }}" class="btn btn-outline-secondary btn-sm">Kelola Versi</a>
            @endcan
            @can('create.schedule-configs')
                <a href="{{ route('schedule-configs.create') }}" class="btn btn-primary btn-sm">Tambah Konfigurasi</a>
            @endcan
        </div>
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('schedule-configs.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-xl-3">
                <label for="q" class="form-label">Cari Konfigurasi</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Reguler atau 2026/2027">
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                <select id="academic_year_id" name="academic_year_id" class="form-select">
                    <option value="">Semua tahun ajaran</option>
                    @foreach ($academicYears as $academicYear)
                        <option value="{{ $academicYear->id }}" @selected((string) $academicYearId === (string) $academicYear->id)>{{ $academicYear->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="semester_id" class="form-label">Semester</label>
                <select id="semester_id" name="semester_id" class="form-select">
                    <option value="">Semua semester</option>
                    @foreach ($semesters as $semester)
                        <option value="{{ $semester->id }}" @selected((string) $semesterId === (string) $semester->id)>
                            {{ $semester->name }} - {{ $semester->academicYear?->name ?? '-' }}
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
                <a href="{{ route('schedule-configs.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Konfigurasi</th>
                    <th>Tahun Ajaran / Semester</th>
                    <th>Status</th>
                    <th>Versi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($scheduleConfigs as $scheduleConfig)
                    <tr>
                        <td class="fw-semibold">{{ $scheduleConfig->name }}</td>
                        <td>
                            {{ $scheduleConfig->academicYear?->name ?? '-' }}
                            <div class="small text-muted">{{ $scheduleConfig->semester?->name ?? '-' }}</div>
                        </td>
                        <td>
                            @php
                                $statusClass = match ($scheduleConfig->status) {
                                    'active' => 'text-bg-success',
                                    'archived' => 'text-bg-secondary',
                                    default => 'text-bg-warning',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ $statuses[$scheduleConfig->status] ?? ucfirst($scheduleConfig->status) }}</span>
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $scheduleConfig->schedule_versions_count }} versi</span>
                            @if ($scheduleConfig->schedule_versions_max_version_number)
                                <div class="small text-muted">Terbaru: v{{ $scheduleConfig->schedule_versions_max_version_number }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            @can('view.schedule-configs')
                                <a href="{{ route('schedule-configs.show', $scheduleConfig) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @endcan
                            @can('update.schedule-configs')
                                <a href="{{ route('schedule-configs.edit', $scheduleConfig) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.schedule-configs')
                                <form method="POST" action="{{ route('schedule-configs.destroy', $scheduleConfig) }}" class="d-inline" onsubmit="return confirm('Hapus konfigurasi jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada konfigurasi jadwal yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
