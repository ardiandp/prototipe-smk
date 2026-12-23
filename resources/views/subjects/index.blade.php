@extends('layouts.adminlte')

@section('title', 'Mata Pelajaran')
@section('page_heading', 'Mata Pelajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Mata Pelajaran</h3>
        @can('create.subjects')
            <a href="{{ route('subjects.create') }}" class="btn btn-primary btn-sm">Tambah Mata Pelajaran</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('subjects.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label">Cari Kode / Nama</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: MTK atau Matematika">
            </div>
            <div class="col-md-3">
                <label for="subject_group" class="form-label">Kelompok</label>
                <select id="subject_group" name="subject_group" class="form-select">
                    <option value="">Semua kelompok</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group }}" @selected($subjectGroup === $group)>{{ $group }}</option>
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
                <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kelompok</th>
                    <th>Mapping Kurikulum</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subjects as $subject)
                    <tr>
                        <td class="font-monospace">{{ $subject->code }}</td>
                        <td class="fw-semibold">{{ $subject->name }}</td>
                        <td>{{ $subject->subject_group ?: '-' }}</td>
                        <td>{{ $subject->curriculum_subjects_count }}</td>
                        <td>
                            <span class="badge {{ $subject->status ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $subject->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            @can('update.subjects')
                                <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('update.subjects')
                                @if ($subject->status)
                                    <form method="POST" action="{{ route('subjects.deactivate', $subject) }}" class="d-inline" onsubmit="return confirm('Nonaktifkan mata pelajaran ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-warning">Nonaktifkan</button>
                                    </form>
                                @endif
                            @endcan
                            @can('delete.subjects')
                                <form method="POST" action="{{ route('subjects.destroy', $subject) }}" class="d-inline" onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada mata pelajaran yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
