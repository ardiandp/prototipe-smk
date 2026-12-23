@extends('layouts.adminlte')

@section('title', 'Tingkat Pendidikan')
@section('page_heading', 'Tingkat Pendidikan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Tingkat Pendidikan</h3>
        @can('create.education-levels')
            <a href="{{ route('education-levels.create') }}" class="btn btn-primary btn-sm">Tambah Tingkat</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('education-levels.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label">Cari Kode / Nama</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: XI">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('education-levels.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Jumlah Kelas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($educationLevels as $educationLevel)
                    <tr>
                        <td>{{ $educationLevel->sort_order }}</td>
                        <td class="font-monospace">{{ $educationLevel->code }}</td>
                        <td class="fw-semibold">{{ $educationLevel->name }}</td>
                        <td>{{ $educationLevel->classes_count }}</td>
                        <td class="text-end">
                            @can('update.education-levels')
                                <a href="{{ route('education-levels.edit', $educationLevel) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.education-levels')
                                <form method="POST" action="{{ route('education-levels.destroy', $educationLevel) }}" class="d-inline" onsubmit="return confirm('Hapus tingkat pendidikan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada tingkat pendidikan yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
