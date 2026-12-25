@extends('layouts.adminlte')

@section('title', 'Akses Cepat Halaman Depan')
@section('page_heading', 'Akses Cepat Halaman Depan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Kartu Akses Cepat</h3>
        @can('create.home-page')
            <a href="{{ route('home-quick-access-cards.create') }}" class="btn btn-primary btn-sm">Tambah Kartu</a>
        @endcan
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Ikon</th>
                    <th>Warna</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cards as $card)
                    <tr>
                        <td>{{ $card->sort_order }}</td>
                        <td><i class="{{ $card->icon ?: 'fas fa-circle' }}"></i> <small class="text-muted">{{ $card->icon }}</small></td>
                        <td>{{ $card->color }}</td>
                        <td>{{ $card->title }}</td>
                        <td>{{ $card->description }}</td>
                        <td>
                            <span class="badge bg-{{ $card->is_active ? 'success' : 'secondary' }}">{{ $card->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('home-quick-access-cards.edit', $card) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('home-quick-access-cards.destroy', $card) }}" class="d-inline" onsubmit="return confirm('Hapus kartu ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada kartu akses cepat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
