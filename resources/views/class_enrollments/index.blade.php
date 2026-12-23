@extends('layouts.adminlte')

@section('title', 'Enrollment Siswa')
@section('page_heading', 'Enrollment Siswa')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Enrollment Siswa</h3>
        @can('create.class-enrollments')
            <a href="{{ route('class-enrollments.create') }}" class="btn btn-primary btn-sm">Tambah Enrollment</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('class-enrollments.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4 col-xl-2">
                <label for="q" class="form-label">Cari Siswa / Kelas</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Budi atau X RPL 1">
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                <select id="academic_year_id" name="academic_year_id" class="form-select">
                    <option value="">Semua tahun</option>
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
                            {{ $semester->academicYear?->name ?? '-' }} - {{ $semester->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="class_id" class="form-label">Kelas</label>
                <select id="class_id" name="class_id" class="form-select">
                    <option value="">Semua kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((string) $classId === (string) $class->id)>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="student_id" class="form-label">Siswa</label>
                <select id="student_id" name="student_id" class="form-select">
                    <option value="">Semua siswa</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected((string) $studentId === (string) $student->id)>{{ $student->nis }} - {{ $student->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\ClassEnrollment::STATUSES as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('class-enrollments.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Tahun Ajaran</th>
                    <th>Semester</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $enrollment->student?->full_name ?? '-' }}</div>
                            <div class="small text-muted font-monospace">{{ $enrollment->student?->nis ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $enrollment->schoolClass?->name ?? '-' }}</div>
                            <div class="small text-muted">{{ $enrollment->schoolClass?->competency?->name ?? '-' }}</div>
                        </td>
                        <td>{{ $enrollment->academicYear?->name ?? '-' }}</td>
                        <td>{{ $enrollment->semester?->name ?? '-' }}</td>
                        <td>
                            {{ $enrollment->start_date?->format('d/m/Y') ?? '-' }}
                            <span class="text-muted">s.d.</span>
                            {{ $enrollment->end_date?->format('d/m/Y') ?? 'sekarang' }}
                        </td>
                        <td>
                            @php
                                $statusClass = match ($enrollment->status) {
                                    'active' => 'text-bg-success',
                                    'completed' => 'text-bg-primary',
                                    'transferred' => 'text-bg-warning',
                                    default => 'text-bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($enrollment->status) }}</span>
                        </td>
                        <td class="text-end">
                            @can('view.class-enrollments')
                                <a href="{{ route('class-enrollments.show', $enrollment) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @endcan
                            @can('update.class-enrollments')
                                <a href="{{ route('class-enrollments.edit', $enrollment) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                @if ($enrollment->status === 'active')
                                    <a href="{{ route('class-enrollments.transfer', $enrollment) }}" class="btn btn-sm btn-outline-warning">Transfer</a>
                                @endif
                            @endcan
                            @can('delete.class-enrollments')
                                <form method="POST" action="{{ route('class-enrollments.destroy', $enrollment) }}" class="d-inline" onsubmit="return confirm('Hapus enrollment siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada enrollment siswa yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
