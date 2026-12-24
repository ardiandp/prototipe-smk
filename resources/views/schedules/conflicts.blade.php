@extends('layouts.adminlte')

@section('title', 'Validasi Konflik Jadwal')
@section('page_heading', 'Validasi Konflik Jadwal')

@section('content')
@php
    $selectedVersionLabel = $selectedVersion
        ? ($selectedVersion->scheduleConfig?->name ?? '-')
            .' - '.($selectedVersion->scheduleConfig?->academicYear?->name ?? '-')
            .' / '.($selectedVersion->scheduleConfig?->semester?->name ?? '-')
            .' (v'.$selectedVersion->version_number.')'
        : null;
    $typeClasses = [
        'teacher' => 'text-bg-danger',
        'class' => 'text-bg-warning',
        'room' => 'text-bg-primary',
        'availability' => 'text-bg-info',
    ];
@endphp

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="card-title mb-0">Validasi Konflik Jadwal</h3>
        <a href="{{ route('schedules.index', $selectedVersionId ? ['schedule_version_id' => $selectedVersionId] : []) }}" class="btn btn-outline-secondary btn-sm">Kembali ke Jadwal Mingguan</a>
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('schedules.conflicts') }}" class="row g-2 align-items-end">
            <div class="col-md-8 col-xl-6">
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
            <div class="col-md-4 col-xl-3">
                <button type="submit" class="btn btn-outline-primary">Periksa Konflik</button>
            </div>
        </form>
    </div>
    <div class="card-body">
        @if (! $selectedVersion)
            <div class="alert alert-info mb-0">Belum ada versi jadwal yang dapat diperiksa.</div>
        @else
            <div class="alert alert-light border d-flex flex-wrap align-items-center gap-2">
                <span class="fw-semibold">{{ $selectedVersionLabel }}</span>
                <span class="badge {{ $conflicts === [] ? 'text-bg-success' : 'text-bg-danger' }}">
                    {{ $conflicts === [] ? 'Tidak ada konflik' : count($conflicts).' konflik ditemukan' }}
                </span>
            </div>

            @if ($conflicts === [])
                <div class="alert alert-success mb-0">
                    Tidak ditemukan bentrok guru, kelas, ruang, maupun guru yang tidak tersedia pada versi jadwal ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 90px;">No</th>
                                <th style="width: 170px;">Hari</th>
                                <th style="width: 190px;">Jenis Konflik</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($conflicts as $conflict)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $conflict['day_name'] ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $typeClasses[$conflict['type'] ?? ''] ?? 'text-bg-secondary' }}">
                                            {{ $conflict['label'] ?? ucfirst((string) ($conflict['type'] ?? 'Konflik')) }}
                                        </span>
                                    </td>
                                    <td>{{ $conflict['message'] ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
