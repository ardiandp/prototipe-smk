@extends('layouts.adminlte')

@section('title', 'Jurusan')
@section('page_heading', 'Jurusan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Jurusan</h3>
        @can('create.departments')
            <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm">Tambah Jurusan</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('departments.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label">Cari Kode / Nama</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: TI atau Teknologi">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="1" @selected($status === '1')>Aktif</option>
                    <option value="0" @selected($status === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Kompetensi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $department)
                    <tr>
                        <td class="font-monospace">{{ $department->code }}</td>
                        <td class="fw-semibold">{{ $department->name }}</td>
                        <td class="small">{{ $department->description ?: '-' }}</td>
                        <td>{{ $department->competencies_count }}</td>
                        <td>
                            <span class="badge {{ $department->status ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $department->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            @can('update.departments')
                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('update.departments')
                                @if ($department->status)
                                    <form method="POST" action="{{ route('departments.deactivate', $department) }}" class="d-inline" onsubmit="return confirm('Nonaktifkan jurusan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-warning">Nonaktifkan</button>
                                    </form>
                                @endif
                            @endcan
                            @can('delete.departments')
                                <form method="POST" action="{{ route('departments.destroy', $department) }}" class="d-inline" onsubmit="return confirm('Hapus jurusan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada jurusan yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
