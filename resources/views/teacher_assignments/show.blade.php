@extends('layouts.adminlte')

@section('title', 'Detail Penugasan Guru')
@section('page_heading', 'Detail Penugasan Guru')

@section('content')
@php
    $statusClass = $assignment->status === 'active' ? 'text-bg-success' : 'text-bg-secondary';
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Penugasan Guru</h3>
                <div class="d-flex gap-2">
                    @can('update.teacher-assignments')
                        <a href="{{ route('teacher-assignments.edit', $assignment) }}" class="btn btn-primary btn-sm">Ubah Data</a>
                    @endcan
                    @can('delete.teacher-assignments')
                        <form method="POST" action="{{ route('teacher-assignments.destroy', $assignment) }}" class="d-inline" onsubmit="return confirm('Hapus penugasan guru ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Guru</dt>
                    <dd class="col-sm-9">
                        <div class="fw-semibold">{{ $assignment->teacher?->full_name ?? '-' }}</div>
                        <div class="small text-muted font-monospace">{{ $assignment->teacher?->employee_number ?? '-' }}</div>
                    </dd>

                    <dt class="col-sm-3">Mata Pelajaran</dt>
                    <dd class="col-sm-9">
                        <div class="fw-semibold">{{ $assignment->subject?->name ?? '-' }}</div>
                        <div class="small text-muted font-monospace">{{ $assignment->subject?->code ?? '-' }}</div>
                    </dd>

                    <dt class="col-sm-3">Kelas / Rombel</dt>
                    <dd class="col-sm-9">
                        <div class="fw-semibold">{{ $assignment->schoolClass?->name ?? '-' }}</div>
                        <div class="small text-muted">
                            {{ $assignment->schoolClass?->competency?->name ?? '-' }}
                            &middot;
                            {{ $assignment->schoolClass?->educationLevel?->name ?? '-' }}
                        </div>
                    </dd>

                    <dt class="col-sm-3">Tahun Ajaran / Semester</dt>
                    <dd class="col-sm-9">
                        {{ $assignment->academicYear?->name ?? '-' }}
                        &middot;
                        {{ $assignment->semester?->name ?? '-' }}
                    </dd>

                    <dt class="col-sm-3">Jam per Minggu</dt>
                    <dd class="col-sm-9">{{ $assignment->allocated_hours }} jam</dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9"><span class="badge {{ $statusClass }}">{{ ucfirst($assignment->status) }}</span></dd>
                </dl>
            </div>
            <div class="card-footer">
                <a href="{{ route('teacher-assignments.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Daftar</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Penugasan Aktif Guru Ini</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Tahun Ajaran / Semester</th>
                            <th class="text-center">Jam/Minggu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activeAssignments as $item)
                            <tr @if ($item->id === $assignment->id) class="table-active" @endif>
                                <td>
                                    <div class="fw-semibold">{{ $item->subject?->name ?? '-' }}</div>
                                    <div class="small text-muted font-monospace">{{ $item->subject?->code ?? '-' }}</div>
                                </td>
                                <td>{{ $item->schoolClass?->name ?? '-' }}</td>
                                <td>
                                    {{ $item->academicYear?->name ?? '-' }}
                                    <span class="text-muted">&middot;</span>
                                    {{ $item->semester?->name ?? '-' }}
                                </td>
                                <td class="text-center">{{ $item->allocated_hours }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Guru ini belum memiliki penugasan aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Ringkasan Beban Guru</h3>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span>Penugasan aktif periode ini</span>
                    <span class="fw-semibold">{{ $periodWorkloadCount }}</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span>Jam/Minggu periode ini</span>
                    <span class="fw-semibold">{{ $periodWorkloadHours }} jam</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Total jam aktif semua periode</span>
                    <span class="fw-semibold">{{ $totalActiveWorkloadHours }} jam</span>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title">Informasi</h3>
            </div>
            <div class="card-body">
                <p class="mb-2">Guru, mata pelajaran, dan kelas harus berstatus aktif.</p>
                <p class="mb-2">Semester harus sesuai dengan tahun ajaran yang dipilih.</p>
                <p class="mb-0 text-muted small">Penugasan aktif yang sama untuk guru, mata pelajaran, kelas, dan periode yang sama tidak dapat diduplikasi.</p>
            </div>
        </div>
    </div>
</div>
@endsection
