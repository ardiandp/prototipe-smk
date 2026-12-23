@extends('layouts.adminlte')

@section('title', 'Detail Kelas')
@section('page_heading', 'Detail Kelas')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">{{ $schoolClass->name }}</h3>
                @can('update.classes')
                    <a href="{{ route('classes.edit', $schoolClass) }}" class="btn btn-primary btn-sm">Ubah Data</a>
                @endcan
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Nama Kelas</dt>
                    <dd class="col-sm-9">{{ $schoolClass->name }}</dd>

                    <dt class="col-sm-3">Kompetensi</dt>
                    <dd class="col-sm-9">{{ $schoolClass->competency?->name ?? '-' }}</dd>

                    <dt class="col-sm-3">Tingkat</dt>
                    <dd class="col-sm-9">{{ $schoolClass->educationLevel?->name ?? '-' }}</dd>

                    <dt class="col-sm-3">Kapasitas</dt>
                    <dd class="col-sm-9">{{ $schoolClass->capacity }}</dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">
                        <span class="badge {{ $schoolClass->status ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $schoolClass->status ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Enrollment dan Penugasan</h3>
            </div>
            <div class="card-body">
                <p class="text-muted mb-0">
                    Enrollment siswa dan penugasan guru untuk kelas ini akan tampil setelah modul P1-012 dan P1-014 tersedia.
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @can('update.classes')
            @if ($schoolClass->status)
                <div class="card card-outline card-warning">
                    <div class="card-body">
                        <p class="mb-2">Kelas nonaktif tidak dapat dipakai untuk enrollment atau penugasan baru.</p>
                        <form method="POST" action="{{ route('classes.deactivate', $schoolClass) }}" onsubmit="return confirm('Nonaktifkan kelas ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-warning btn-sm">Nonaktifkan Kelas</button>
                        </form>
                    </div>
                </div>
            @endif
        @endcan
    </div>
</div>
@endsection
