@extends('layouts.adminlte')

@section('title', 'Wali Kelas')
@section('page_heading', 'Wali Kelas')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Penugasan Wali Kelas</h3>
        @can('create.homeroom-assignments')
            <a href="{{ route('homeroom-assignments.create') }}" class="btn btn-primary btn-sm">Tambah Penugasan</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('homeroom-assignments.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4 col-xl-2">
                <label for="q" class="form-label">Cari Guru / Kelas</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Guru Demo 1 atau X RPL 1">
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
                <label for="class_id" class="form-label">Kelas</label>
                <select id="class_id" name="class_id" class="form-select">
                    <option value="">Semua kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((string) $classId === (string) $class->id)>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="teacher_id" class="form-label">Guru</label>
                <select id="teacher_id" name="teacher_id" class="form-select">
                    <option value="">Semua guru</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((string) $teacherId === (string) $teacher->id)>{{ $teacher->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\ClassHomeroomAssignment::STATUSES as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('homeroom-assignments.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Guru</th>
                    <th>Kelas</th>
                    <th>Tahun Ajaran</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($assignments as $assignment)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $assignment->teacher?->full_name ?? '-' }}</div>
                            <div class="small text-muted font-monospace">{{ $assignment->teacher?->employee_number ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $assignment->schoolClass?->name ?? '-' }}</div>
                            <div class="small text-muted">{{ $assignment->schoolClass?->competency?->name ?? '-' }}</div>
                        </td>
                        <td>{{ $assignment->academicYear?->name ?? '-' }}</td>
                        <td>
                            {{ $assignment->start_date?->format('d/m/Y') ?? '-' }}
                            <span class="text-muted">s.d.</span>
                            {{ $assignment->end_date?->format('d/m/Y') ?? 'sekarang' }}
                        </td>
                        <td>
                            @php
                                $statusClass = match ($assignment->status) {
                                    'active' => 'text-bg-success',
                                    'completed' => 'text-bg-primary',
                                    default => 'text-bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($assignment->status) }}</span>
                        </td>
                        <td class="text-end">
                            @can('view.homeroom-assignments')
                                <a href="{{ route('homeroom-assignments.show', $assignment) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @endcan
                            @can('update.homeroom-assignments')
                                <a href="{{ route('homeroom-assignments.edit', $assignment) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.homeroom-assignments')
                                <form method="POST" action="{{ route('homeroom-assignments.destroy', $assignment) }}" class="d-inline" onsubmit="return confirm('Hapus penugasan wali kelas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada penugasan wali kelas yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
