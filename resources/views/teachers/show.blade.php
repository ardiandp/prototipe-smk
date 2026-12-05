@extends('layouts.adminlte')

@section('title', 'Detail Guru')
@section('page_heading', 'Detail Guru')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">{{ $teacher->full_name }}</h3>
                @can('update.teachers')
                    <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-primary btn-sm">Ubah Data</a>
                @endcan
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Nomor Pegawai</dt>
                    <dd class="col-sm-9 font-monospace">{{ $teacher->employee_number ?: '-' }}</dd>

                    <dt class="col-sm-3">NUPTK</dt>
                    <dd class="col-sm-9 font-monospace">{{ $teacher->nuptk ?: '-' }}</dd>

                    <dt class="col-sm-3">Telepon</dt>
                    <dd class="col-sm-9">{{ $teacher->phone ?: '-' }}</dd>

                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $teacher->email ?: '-' }}</dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">
                        <span class="badge {{ $teacher->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ ucfirst($teacher->status) }}
                        </span>
                    </dd>

                    <dt class="col-sm-3">Akun Login</dt>
                    <dd class="col-sm-9">{{ $teacher->user?->email ?? 'Belum terhubung' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Ringkasan Penugasan</h3>
            </div>
            <div class="card-body">
                <p class="text-muted mb-0">
                    Penugasan mengajar akan tampil di sini setelah modul penugasan guru (P1-014) tersedia.
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @can('update.teachers')
            @if ($teacher->status === 'active')
                <div class="card card-outline card-warning">
                    <div class="card-body">
                        <p class="mb-2">Guru nonaktif tidak dapat menerima penugasan mengajar baru.</p>
                        <form method="POST" action="{{ route('teachers.deactivate', $teacher) }}" onsubmit="return confirm('Nonaktifkan guru ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-warning btn-sm">Nonaktifkan Guru</button>
                        </form>
                    </div>
                </div>
            @endif
        @endcan
    </div>
</div>
@endsection