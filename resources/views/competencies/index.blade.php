@extends('layouts.adminlte')

@section('title', 'Kompetensi Keahlian')
@section('page_heading', 'Kompetensi Keahlian')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Kompetensi Keahlian</h3>
        @can('create.competencies')
            <a href="{{ route('competencies.create') }}" class="btn btn-primary btn-sm">Tambah Kompetensi</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('competencies.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label">Cari Kode / Nama</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: RPL">
            </div>
            <div class="col-md-3">
                <label for="department_id" class="form-label">Jurusan</label>
                <select id="department_id" name="department_id" class="form-select">
                    <option value="">Semua jurusan</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) $departmentId === (string) $department->id)>{{ $department->code }} - {{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="1" @selected($status === '1')>Aktif</option>
                    <option value="0" @selected($status === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('competencies.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($competencies as $competency)
                    <tr>
                        <td class="font-monospace">{{ $competency->code }}</td>
                        <td class="fw-semibold">{{ $competency->name }}</td>
                        <td>{{ $competency->department?->name ?? '-' }}</td>
                        <td>{{ $competency->classes_count }}</td>
                        <td>
                            <span class="badge {{ $competency->status ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $competency->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            @can('update.competencies')
                                <a href="{{ route('competencies.edit', $competency) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('update.competencies')
                                @if ($competency->status)
                                    <form method="POST" action="{{ route('competencies.deactivate', $competency) }}" class="d-inline" onsubmit="return confirm('Nonaktifkan kompetensi ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-warning">Nonaktifkan</button>
                                    </form>
                                @endif
                            @endcan
                            @can('delete.competencies')
                                <form method="POST" action="{{ route('competencies.destroy', $competency) }}" class="d-inline" onsubmit="return confirm('Hapus kompetensi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada kompetensi yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
