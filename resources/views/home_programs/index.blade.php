@extends('layouts.adminlte')

@section('title', 'Program Keahlian Halaman Depan')
@section('page_heading', 'Program Keahlian Halaman Depan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Program Keahlian</h3>
        @can('create.home-page')
            <a href="{{ route('home-programs.create') }}" class="btn btn-primary btn-sm">Tambah Program</a>
        @endcan
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Ikon</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($programs as $program)
                    <tr>
                        <td>{{ $program->sort_order }}</td>
                        <td><i class="{{ $program->icon ?: 'fas fa-circle' }}"></i> <small class="text-muted">{{ $program->icon }}</small></td>
                        <td>{{ $program->title }}</td>
                        <td>{{ $program->description }}</td>
                        <td>
                            <span class="badge bg-{{ $program->is_active ? 'success' : 'secondary' }}">{{ $program->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('home-programs.edit', $program) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('home-programs.destroy', $program) }}" class="d-inline" onsubmit="return confirm('Hapus program ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada program keahlian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
