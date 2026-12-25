@extends('layouts.adminlte')

@section('title', 'Konfirmasi Publikasi Jadwal')
@section('page_heading', 'Konfirmasi Publikasi Jadwal')

@section('content')
@php
    $config = $scheduleVersion->scheduleConfig;
    $otherPublished = \App\Models\ScheduleVersion::query()
        ->where('schedule_config_id', $scheduleVersion->schedule_config_id)
        ->where('status', 'published')
        ->whereKeyNot($scheduleVersion->getKey())
        ->orderByDesc('version_number')
        ->get();
@endphp

<div class="row">
    <div class="col-lg-10">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h3 class="card-title mb-0">Konfirmasi Publikasi Versi v{{ $scheduleVersion->version_number }}</h3>
            </div>
            <div class="card-body">
                @if ($publicationErrors !== [])
                    <div class="alert alert-danger">
                        <div class="fw-semibold mb-1">Versi ini belum dapat dipublikasikan:</div>
                        <ul class="mb-0">
                            @foreach ($publicationErrors as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="alert alert-success">
                        Validasi lolos: tidak ditemukan bentrok guru, kelas, ruang, maupun pelanggaran slot/kapasitas pada versi ini.
                    </div>
                @endif

                @if ($otherPublished->isNotEmpty())
                    <div class="alert alert-warning">
                        Versi publikasi sebelumnya akan otomatis diarsipkan saat versi ini dipublikasikan:
                        @foreach ($otherPublished as $previous)
                            <span class="badge text-bg-secondary">v{{ $previous->version_number }}</span>
                        @endforeach
                    </div>
                @endif

                <dl class="row mb-0">
                    <dt class="col-sm-3">Konfigurasi</dt>
                    <dd class="col-sm-9 fw-semibold">{{ $config?->name ?? '-' }}</dd>

                    <dt class="col-sm-3">Versi yang Dipublikasikan</dt>
                    <dd class="col-sm-9">
                        <span class="fw-semibold font-monospace">v{{ $scheduleVersion->version_number }}</span>
                        <span class="badge text-bg-info ms-1">{{ \App\Models\ScheduleVersion::STATUS_LABELS[$scheduleVersion->status] ?? ucfirst($scheduleVersion->status) }}</span>
                    </dd>

                    <dt class="col-sm-3">Tahun Ajaran / Semester</dt>
                    <dd class="col-sm-9">
                        {{ $config?->academicYear?->name ?? '-' }} &middot; {{ $config?->semester?->name ?? '-' }}
                    </dd>

                    <dt class="col-sm-3">Jumlah Entri Jadwal</dt>
                    <dd class="col-sm-9">{{ $scheduleCount }} entri</dd>

                    <dt class="col-sm-3">Kelas Terdampak</dt>
                    <dd class="col-sm-9">
                        @forelse ($affectedClasses as $className)
                            <span class="badge text-bg-primary me-1">{{ $className }}</span>
                        @empty
                            <span class="text-muted">Belum ada kelas terdampak.</span>
                        @endforelse
                    </dd>

                    <dt class="col-sm-3">Catatan Versi</dt>
                    <dd class="col-sm-9">{{ $scheduleVersion->notes ?: '-' }}</dd>
                </dl>
            </div>
            <div class="card-footer d-flex flex-wrap gap-2">
                @if ($publicationErrors === [])
                    @can('publish.schedule-versions')
                        <form method="POST" action="{{ route('schedule-versions.publish', $scheduleVersion) }}">
                            @csrf
                            <button type="submit" class="btn btn-success">Ya, Publikasikan v{{ $scheduleVersion->version_number }}</button>
                        </form>
                    @endcan
                @else
                    <a href="{{ route('schedules.conflicts', ['schedule_version_id' => $scheduleVersion->id]) }}" class="btn btn-outline-info">Lihat Validasi Konflik</a>
                    <a href="{{ route('schedules.index', ['schedule_version_id' => $scheduleVersion->id]) }}" class="btn btn-outline-primary">Perbaiki Jadwal</a>
                @endif
                <a href="{{ route('schedule-configs.show', $scheduleVersion->schedule_config_id) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</div>
@endsection
