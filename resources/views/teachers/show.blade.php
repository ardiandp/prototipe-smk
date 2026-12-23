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
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Ringkasan Penugasan</h3>
                <div class="small text-muted">
                    Penugasan aktif: <span class="fw-semibold">{{ $activeAssignmentCount }}</span>
                    &middot;
                    Total jam/minggu: <span class="fw-semibold">{{ $activeAllocatedHours }}</span>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Tahun Ajaran / Semester</th>
                            <th class="text-center">Jam/Minggu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teacher->teacherAssignments as $assignment)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $assignment->subject?->name ?? '-' }}</div>
                                    <div class="small text-muted font-monospace">{{ $assignment->subject?->code ?? '-' }}</div>
                                </td>
                                <td>{{ $assignment->schoolClass?->name ?? '-' }}</td>
                                <td>
                                    {{ $assignment->academicYear?->name ?? '-' }}
                                    <span class="text-muted">&middot;</span>
                                    {{ $assignment->semester?->name ?? '-' }}
                                </td>
                                <td class="text-center">{{ $assignment->allocated_hours }}</td>
                                <td>
                                    <span class="badge {{ $assignment->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ ucfirst($assignment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada penugasan mengajar untuk guru ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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