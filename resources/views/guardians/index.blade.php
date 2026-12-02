@extends('layouts.adminlte')

@section('title', 'Wali')
@section('page_heading', 'Wali')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Wali</h3>
        @can('create.guardians')
            <a href="{{ route('guardians.create') }}" class="btn btn-primary btn-sm">Tambah Wali</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('guardians.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="q" class="form-label">Cari Nama / Telepon / Email</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Guardian::STATUSES as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('guardians.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Siswa</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($guardians as $guardian)
                    <tr>
                        <td class="fw-semibold">{{ $guardian->full_name }}</td>
                        <td>{{ $guardian->phone ?: '-' }}</td>
                        <td>{{ $guardian->email ?: '-' }}</td>
                        <td><span class="badge text-bg-light border">{{ $guardian->students_count }}</span></td>
                        <td>
                            <span class="badge {{ $guardian->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ ucfirst($guardian->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('guardians.show', $guardian) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @can('update.guardians')
                                <a href="{{ route('guardians.edit', $guardian) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada wali yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($guardians->hasPages())
        <div class="card-footer">
            {{ $guardians->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection