@extends('layouts.adminlte')

@section('title', 'Guru')
@section('page_heading', 'Guru')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Guru</h3>
        @can('create.teachers')
            <a href="{{ route('teachers.create') }}" class="btn btn-primary btn-sm">Tambah Guru</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('teachers.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label">Cari Nomor Pegawai / Nama</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: PEG-0001 atau Budi">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Teacher::STATUSES as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('teachers.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor Pegawai</th>
                    <th>Nama</th>
                    <th>NUPTK</th>
                    <th>Kontak</th>
                    <th>Akun</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teachers as $teacher)
                    <tr>
                        <td class="font-monospace">{{ $teacher->employee_number ?: '-' }}</td>
                        <td class="fw-semibold">{{ $teacher->full_name }}</td>
                        <td class="font-monospace">{{ $teacher->nuptk ?: '-' }}</td>
                        <td class="small">
                            <div>{{ $teacher->phone ?: '-' }}</div>
                            <div class="text-muted">{{ $teacher->email ?: '-' }}</div>
                        </td>
                        <td>
                            @if ($teacher->user)
                                <span class="badge text-bg-light border">{{ $teacher->user->email }}</span>
                            @else
                                <span class="text-muted small">Belum terhubung</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $teacher->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ ucfirst($teacher->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            @can('view.teachers')
                                <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @endcan
                            @can('update.teachers')
                                <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada guru yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($teachers->hasPages())
        <div class="card-footer">
            {{ $teachers->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection