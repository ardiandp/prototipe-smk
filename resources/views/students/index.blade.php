@extends('layouts.adminlte')

@section('title', 'Siswa')
@section('page_heading', 'Siswa')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Siswa</h3>
        @can('create.students')
            <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">Tambah Siswa</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label">Cari NIS / NISN / Nama</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: 24001 atau Budi">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Student::STATUSES as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>NISN</th>
                    <th>Nama</th>
                    <th>Wali</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td class="font-monospace">{{ $student->nis }}</td>
                        <td class="font-monospace">{{ $student->nisn ?: '-' }}</td>
                        <td class="fw-semibold">{{ $student->full_name }}</td>
                        <td>
                            @forelse ($student->guardians as $guardian)
                                <span class="badge text-bg-light border">{{ $guardian->pivot->relationship }}</span>
                            @empty
                                <span class="text-muted">-</span>
                            @endforelse
                        </td>
                        <td>
                            @php
                                $statusClass = match ($student->status) {
                                    'active' => 'text-bg-success',
                                    'graduated' => 'text-bg-primary',
                                    'transferred' => 'text-bg-warning',
                                    default => 'text-bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($student->status) }}</span>
                        </td>
                        <td class="text-end">
                            @can('view.students')
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @endcan
                            @can('update.students')
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada siswa yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($students->hasPages())
        <div class="card-footer">
            {{ $students->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection