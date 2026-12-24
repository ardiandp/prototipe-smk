@extends('layouts.adminlte')

@section('title', 'Konfigurasi Hari')
@section('page_heading', 'Konfigurasi Hari')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Hari Sekolah</h3>
        @can('create.school-days')
            <a href="{{ route('school-days.create') }}" class="btn btn-primary btn-sm">Tambah Hari</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('school-days.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label">Cari Hari</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Senin atau 1">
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
                <a href="{{ route('school-days.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Kode Hari</th>
                    <th>Nama Hari</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schoolDays as $schoolDay)
                    <tr>
                        <td>{{ $schoolDay->sort_order }}</td>
                        <td class="font-monospace">{{ $schoolDay->day_of_week }}</td>
                        <td class="fw-semibold">{{ $schoolDay->name }}</td>
                        <td>
                            <span class="badge {{ $schoolDay->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $schoolDay->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            @can('update.school-days')
                                <a href="{{ route('school-days.edit', $schoolDay) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.school-days')
                                <form method="POST" action="{{ route('school-days.destroy', $schoolDay) }}" class="d-inline" onsubmit="return confirm('Hapus hari sekolah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada hari sekolah yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
