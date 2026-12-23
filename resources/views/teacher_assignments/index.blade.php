@extends('layouts.adminlte')

@section('title', 'Penugasan Guru')
@section('page_heading', 'Penugasan Guru')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Penugasan Guru</h3>
        @can('create.teacher-assignments')
            <a href="{{ route('teacher-assignments.create') }}" class="btn btn-primary btn-sm">Tambah Penugasan</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('teacher-assignments.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4 col-xl-2">
                <label for="q" class="form-label">Cari Guru / Mapel / Kelas</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Guru Demo 1, MTK, X RPL 1">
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
                            {{ $semester->name }} - {{ $semester->academicYear?->name ?? '-' }}
                        </option>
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
                <label for="class_id" class="form-label">Kelas</label>
                <select id="class_id" name="class_id" class="form-select">
                    <option value="">Semua kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((string) $classId === (string) $class->id)>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="subject_id" class="form-label">Mata Pelajaran</label>
                <select id="subject_id" name="subject_id" class="form-select">
                    <option value="">Semua mapel</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((string) $subjectId === (string) $subject->id)>{{ $subject->code }} - {{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\TeacherAssignment::STATUSES as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('teacher-assignments.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Guru</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Tahun Ajaran / Semester</th>
                    <th class="text-center">Jam/Minggu</th>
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
                            <div class="font-monospace small text-muted">{{ $assignment->subject?->code ?? '-' }}</div>
                            <div>{{ $assignment->subject?->name ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $assignment->schoolClass?->name ?? '-' }}</div>
                            <div class="small text-muted">{{ $assignment->schoolClass?->competency?->name ?? '-' }}</div>
                        </td>
                        <td>
                            {{ $assignment->academicYear?->name ?? '-' }}
                            <div class="small text-muted">{{ $assignment->semester?->name ?? '-' }}</div>
                        </td>
                        <td class="text-center">{{ $assignment->allocated_hours }}</td>
                        <td>
                            <span class="badge {{ $assignment->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ ucfirst($assignment->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            @can('view.teacher-assignments')
                                <a href="{{ route('teacher-assignments.show', $assignment) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @endcan
                            @can('update.teacher-assignments')
                                <a href="{{ route('teacher-assignments.edit', $assignment) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.teacher-assignments')
                                <form method="POST" action="{{ route('teacher-assignments.destroy', $assignment) }}" class="d-inline" onsubmit="return confirm('Hapus penugasan guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada penugasan guru yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title">Ringkasan Beban Mengajar Guru (Aktif)</h3>
    </div>
    <div class="card-body">
        @include('teacher_assignments._workload_summary')
    </div>
</div>
@endsection
