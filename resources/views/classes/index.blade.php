@extends('layouts.adminlte')

@section('title', 'Kelas/Rombel')
@section('page_heading', 'Kelas/Rombel')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Kelas/Rombel</h3>
        @can('create.classes')
            <a href="{{ route('classes.create') }}" class="btn btn-primary btn-sm">Tambah Kelas</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('classes.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label">Cari Nama Kelas / Kompetensi</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: X RPL 1">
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
                <a href="{{ route('classes.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Kelas</th>
                    <th>Kompetensi</th>
                    <th>Tingkat</th>
                    <th>Kapasitas</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classes as $class)
                    <tr>
                        <td class="fw-semibold">{{ $class->name }}</td>
                        <td>{{ $class->competency?->name ?? '-' }}</td>
                        <td>{{ $class->educationLevel?->name ?? '-' }}</td>
                        <td>{{ $class->capacity }}</td>
                        <td>{{ $class->schedule_occurrences_count }}</td>
                        <td>
                            <span class="badge {{ $class->status ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $class->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('classes.show', $class) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @can('update.classes')
                                <a href="{{ route('classes.edit', $class) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('update.classes')
                                @if ($class->status)
                                    <form method="POST" action="{{ route('classes.deactivate', $class) }}" class="d-inline" onsubmit="return confirm('Nonaktifkan kelas ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-warning">Nonaktifkan</button>
                                    </form>
                                @endif
                            @endcan
                            @can('delete.classes')
                                <form method="POST" action="{{ route('classes.destroy', $class) }}" class="d-inline" onsubmit="return confirm('Hapus kelas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada kelas yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
