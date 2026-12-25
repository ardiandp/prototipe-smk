@extends('layouts.adminlte')

@section('title', 'Tautan & Sosial Halaman Depan')
@section('page_heading', 'Tautan & Sosial Halaman Depan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Tautan Footer &amp; Media Sosial</h3>
        @can('create.home-page')
            <a href="{{ route('home-links.create') }}" class="btn btn-primary btn-sm">Tambah Tautan</a>
        @endcan
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Tipe</th>
                    <th>Label</th>
                    <th>Ikon</th>
                    <th>URL</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($links as $link)
                    <tr>
                        <td>{{ $link->sort_order }}</td>
                        <td>{{ $link->type === 'social' ? 'Media Sosial' : 'Tautan Footer' }}</td>
                        <td>{{ $link->label }}</td>
                        <td><i class="{{ $link->icon }}"></i> <small class="text-muted">{{ $link->icon }}</small></td>
                        <td>{{ $link->url }}</td>
                        <td>
                            <span class="badge bg-{{ $link->is_active ? 'success' : 'secondary' }}">{{ $link->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('home-links.edit', $link) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('home-links.destroy', $link) }}" class="d-inline" onsubmit="return confirm('Hapus tautan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada tautan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
