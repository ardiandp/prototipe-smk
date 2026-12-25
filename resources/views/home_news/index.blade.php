@extends('layouts.adminlte')

@section('title', 'Berita Halaman Depan')
@section('page_heading', 'Berita Halaman Depan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Berita</h3>
        @can('create.home-page')
            <a href="{{ route('home-news.create') }}" class="btn btn-primary btn-sm">Tambah Berita</a>
        @endcan
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($newsItems as $news)
                    <tr>
                        <td>{{ $news->sort_order }}</td>
                        <td><span class="badge text-bg-{{ $news->badge_color === 'gold' ? 'warning' : ($news->badge_color === 'blue' ? 'primary' : 'success') }}">{{ $news->badge_label ?: '-' }}</span></td>
                        <td>{{ $news->title }}</td>
                        <td>{{ $news->published_date?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $news->is_active ? 'success' : 'secondary' }}">{{ $news->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('home-news.edit', $news) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('home-news.destroy', $news) }}" class="d-inline" onsubmit="return confirm('Hapus berita ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
