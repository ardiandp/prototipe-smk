@extends('layouts.adminlte')

@section('title', 'Detail Siswa')
@section('page_heading', 'Detail Siswa')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">{{ $student->full_name }}</h3>
                @can('update.students')
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-primary btn-sm">Ubah Data</a>
                @endcan
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">NIS</dt>
                    <dd class="col-sm-9 font-monospace">{{ $student->nis }}</dd>

                    <dt class="col-sm-3">NISN</dt>
                    <dd class="col-sm-9 font-monospace">{{ $student->nisn ?: '-' }}</dd>

                    <dt class="col-sm-3">Jenis Kelamin</dt>
                    <dd class="col-sm-9">
                        {{ $student->gender === 'L' ? 'Laki-laki' : ($student->gender === 'P' ? 'Perempuan' : '-') }}
                    </dd>

                    <dt class="col-sm-3">Tempat/Tanggal Lahir</dt>
                    <dd class="col-sm-9">
                        {{ $student->birth_place ?: '-' }}
                        @if ($student->birth_date)
                            , {{ $student->birth_date->format('d/m/Y') }}
                        @endif
                    </dd>

                    <dt class="col-sm-3">Alamat</dt>
                    <dd class="col-sm-9">{{ $student->address ?: '-' }}</dd>

                    <dt class="col-sm-3">Telepon</dt>
                    <dd class="col-sm-9">{{ $student->phone ?: '-' }}</dd>

                    <dt class="col-sm-3">Tahun Masuk</dt>
                    <dd class="col-sm-9">{{ $student->admission_year ?: '-' }}</dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">{{ ucfirst($student->status) }}</dd>

                    <dt class="col-sm-3">Akun Login</dt>
                    <dd class="col-sm-9">{{ $student->user?->email ?? 'Belum terhubung' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Wali Terhubung</h3>
            </div>
            <div class="card-body">
                @forelse ($student->guardians as $guardian)
                    <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                        <div>
                            <div class="fw-semibold">{{ $guardian->full_name }}</div>
                            <div class="small text-muted">{{ $guardian->pivot->relationship }}</div>
                            <div class="small text-muted">{{ $guardian->phone ?: '-' }}</div>
                        </div>
                        @if ($guardian->pivot->is_primary)
                            <span class="badge text-bg-primary">Utama</span>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada wali terhubung.</p>
                @endforelse
            </div>
        </div>

        @can('update.students')
            @if ($student->status !== 'inactive')
                <div class="card card-outline card-warning">
                    <div class="card-body">
                        <p class="mb-2">Nonaktifkan siswa tanpa menghapus riwayat datanya.</p>
                        <form method="POST" action="{{ route('students.deactivate', $student) }}" onsubmit="return confirm('Nonaktifkan siswa ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-warning btn-sm">Nonaktifkan Siswa</button>
                        </form>
                    </div>
                </div>
            @endif
        @endcan
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Riwayat Enrollment</h3>
        @can('create.class-enrollments')
            @if ($student->status === 'active')
                <a href="{{ route('class-enrollments.create', ['student_id' => $student->id]) }}" class="btn btn-primary btn-sm">Tambah Enrollment</a>
            @endif
        @endcan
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
                @forelse ($student->enrollments as $enrollment)
                    <tr>
                        <td class="fw-semibold">{{ $enrollment->schoolClass?->name ?? '-' }}</td>
                        <td>{{ $enrollment->academicYear?->name ?? '-' }}</td>
                        <td>{{ $enrollment->semester?->name ?? '-' }}</td>
                        <td>
                            {{ $enrollment->start_date?->format('d/m/Y') ?? '-' }}
                            <span class="text-muted">s.d.</span>
                            {{ $enrollment->end_date?->format('d/m/Y') ?? 'sekarang' }}
                        </td>
                        <td>
                            @php
                                $enrollmentStatusClass = match ($enrollment->status) {
                                    'active' => 'text-bg-success',
                                    'completed' => 'text-bg-primary',
                                    'transferred' => 'text-bg-warning',
                                    default => 'text-bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $enrollmentStatusClass }}">{{ ucfirst($enrollment->status) }}</span>
                        </td>
                        <td>{{ $enrollment->notes ?: '-' }}</td>
                        <td class="text-end">
                            @can('view.class-enrollments')
                                <a href="{{ route('class-enrollments.show', $enrollment) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @endcan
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