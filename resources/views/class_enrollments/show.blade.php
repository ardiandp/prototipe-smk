@extends('layouts.adminlte')

@section('title', 'Detail Enrollment Siswa')
@section('page_heading', 'Detail Enrollment Siswa')

@section('content')
@php
    $statusClass = match ($classEnrollment->status) {
        'active' => 'text-bg-success',
        'completed' => 'text-bg-primary',
        'transferred' => 'text-bg-warning',
        default => 'text-bg-secondary',
    };
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Enrollment {{ $classEnrollment->student?->full_name ?? '-' }}</h3>
                <div class="d-flex gap-2">
                    @can('update.class-enrollments')
                        @if ($classEnrollment->status === 'active')
                            <a href="{{ route('class-enrollments.transfer', $classEnrollment) }}" class="btn btn-warning btn-sm">Transfer</a>
                        @endif
                        <a href="{{ route('class-enrollments.edit', $classEnrollment) }}" class="btn btn-primary btn-sm">Ubah Data</a>
                    @endcan
                    @can('delete.class-enrollments')
                        <form method="POST" action="{{ route('class-enrollments.destroy', $classEnrollment) }}" class="d-inline" onsubmit="return confirm('Hapus enrollment siswa ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Siswa</dt>
                    <dd class="col-sm-9">
                        @can('view.students')
                            <a href="{{ route('students.show', $classEnrollment->student_id) }}" class="fw-semibold">
                                {{ $classEnrollment->student?->full_name ?? '-' }}
                            </a>
                        @else
                            <span class="fw-semibold">{{ $classEnrollment->student?->full_name ?? '-' }}</span>
                        @endcan
                        <div class="small text-muted font-monospace">{{ $classEnrollment->student?->nis ?? '-' }}</div>
                    </dd>

                    <dt class="col-sm-3">Kelas / Rombel</dt>
                    <dd class="col-sm-9">
                        <div class="fw-semibold">{{ $classEnrollment->schoolClass?->name ?? '-' }}</div>
                        <div class="small text-muted">
                            {{ $classEnrollment->schoolClass?->competency?->name ?? '-' }}
                            &middot;
                            {{ $classEnrollment->schoolClass?->educationLevel?->name ?? '-' }}
                        </div>
                    </dd>

                    <dt class="col-sm-3">Tahun Ajaran</dt>
                    <dd class="col-sm-9">{{ $classEnrollment->academicYear?->name ?? '-' }}</dd>

                    <dt class="col-sm-3">Semester</dt>
                    <dd class="col-sm-9">{{ $classEnrollment->semester?->name ?? '-' }}</dd>

                    <dt class="col-sm-3">Periode</dt>
                    <dd class="col-sm-9">
                        {{ $classEnrollment->start_date?->format('d/m/Y') ?? '-' }}
                        <span class="text-muted">s.d.</span>
                        {{ $classEnrollment->end_date?->format('d/m/Y') ?? 'sekarang' }}
                    </dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9"><span class="badge {{ $statusClass }}">{{ ucfirst($classEnrollment->status) }}</span></dd>

                    <dt class="col-sm-3">Catatan</dt>
                    <dd class="col-sm-9">{{ $classEnrollment->notes ?: '-' }}</dd>
                </dl>
            </div>
            <div class="card-footer">
                <a href="{{ route('class-enrollments.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Daftar</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Informasi</h3>
            </div>
            <div class="card-body">
                <p class="mb-2">Perpindahan kelas dilakukan melalui aksi <strong>Transfer</strong>. Sistem akan mengakhiri enrollment lama dan membuat enrollment baru tanpa menimpa riwayat sebelumnya.</p>
                <p class="mb-0 text-muted small">Enrollment aktif yang tanggalnya beririsan untuk siswa yang sama pada tahun ajaran yang sama akan ditolak.</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat Enrollment Siswa</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Tahun Ajaran</th>
                    <th>Semester</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Catatan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($history as $item)
                    <tr @if ($item->id === $classEnrollment->id) class="table-active" @endif>
                        <td class="fw-semibold">{{ $item->schoolClass?->name ?? '-' }}</td>
                        <td>{{ $item->academicYear?->name ?? '-' }}</td>
                        <td>{{ $item->semester?->name ?? '-' }}</td>
                        <td>
                            {{ $item->start_date?->format('d/m/Y') ?? '-' }}
                            <span class="text-muted">s.d.</span>
                            {{ $item->end_date?->format('d/m/Y') ?? 'sekarang' }}
                        </td>
                        <td>
                            @php
                                $historyStatusClass = match ($item->status) {
                                    'active' => 'text-bg-success',
                                    'completed' => 'text-bg-primary',
                                    'transferred' => 'text-bg-warning',
                                    default => 'text-bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $historyStatusClass }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td>{{ $item->notes ?: '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('class-enrollments.show', $item) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat enrollment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
