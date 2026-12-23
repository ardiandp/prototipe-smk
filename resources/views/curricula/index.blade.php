@extends('layouts.adminlte')

@section('title', 'Kurikulum')
@section('page_heading', 'Kurikulum')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Kurikulum</h3>
        @can('create.curricula')
            <a href="{{ route('curricula.create') }}" class="btn btn-primary btn-sm">Tambah Kurikulum</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('curricula.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="q" class="form-label">Cari Nama Kurikulum / Tahun Ajaran</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Operasional atau 2026/2027">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="draft" @selected($status === 'draft')>Draft</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="archived" @selected($status === 'archived')>Diarsipkan</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('curricula.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Kurikulum</th>
                    <th>Tahun Ajaran</th>
                    <th>Status</th>
                    <th>Mapping Mapel</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($curricula as $curriculum)
                    <tr>
                        <td class="fw-semibold">{{ $curriculum->name }}</td>
                        <td>{{ $curriculum->academicYear?->name ?? '-' }}</td>
                        <td>
                            @php
                                $statusClass = match ($curriculum->status) {
                                    'active' => 'text-bg-success',
                                    'archived' => 'text-bg-secondary',
                                    default => 'text-bg-warning',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($curriculum->status) }}</span>
                        </td>
                        <td>{{ $curriculum->curriculum_subjects_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('curricula.show', $curriculum) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @can('update.curricula')
                                <a href="{{ route('curricula.edit', $curriculum) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.curricula')
                                <form method="POST" action="{{ route('curricula.destroy', $curriculum) }}" class="d-inline" onsubmit="return confirm('Hapus kurikulum ini beserta mappingnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada kurikulum yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
