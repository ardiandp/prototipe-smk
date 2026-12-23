@extends('layouts.adminlte')

@section('title', 'Mapping Mata Pelajaran')
@section('page_heading', 'Mapping Mata Pelajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Mapping Mata Pelajaran</h3>
        @can('create.curriculum-subjects')
            <a href="{{ route('curriculum-subjects.create') }}" class="btn btn-primary btn-sm">Tambah Mapping</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('curriculum-subjects.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label">Cari Mata Pelajaran / Kurikulum</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Matematika atau Operasional">
            </div>
            <div class="col-md-3">
                <label for="curriculum_id" class="form-label">Kurikulum</label>
                <select id="curriculum_id" name="curriculum_id" class="form-select">
                    <option value="">Semua kurikulum</option>
                    @foreach ($curricula as $curriculum)
                        <option value="{{ $curriculum->id }}" @selected((string) $curriculumId === (string) $curriculum->id)>{{ $curriculum->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="education_level_id" class="form-label">Tingkat</label>
                <select id="education_level_id" name="education_level_id" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($educationLevels as $level)
                        <option value="{{ $level->id }}" @selected((string) $educationLevelId === (string) $level->id)>{{ $level->code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('curriculum-subjects.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kurikulum</th>
                    <th>Tahun Ajaran</th>
                    <th>Tingkat</th>
                    <th>Mata Pelajaran</th>
                    <th>Kompetensi</th>
                    <th>Jam/Minggu</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mappings as $mapping)
                    <tr>
                        <td class="fw-semibold">{{ $mapping->curriculum?->name ?? '-' }}</td>
                        <td>{{ $mapping->curriculum?->academicYear?->name ?? '-' }}</td>
                        <td>{{ $mapping->educationLevel?->code ?? '-' }}</td>
                        <td>
                            <span class="font-monospace">{{ $mapping->subject?->code ?? '-' }}</span>
                            <div>{{ $mapping->subject?->name ?? '-' }}</div>
                        </td>
                        <td>{{ $mapping->competency?->name ?? 'Umum' }}</td>
                        <td>{{ $mapping->weekly_hours }}</td>
                        <td class="text-end">
                            @can('update.curriculum-subjects')
                                <a href="{{ route('curriculum-subjects.edit', $mapping) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.curriculum-subjects')
                                <form method="POST" action="{{ route('curriculum-subjects.destroy', $mapping) }}" class="d-inline" onsubmit="return confirm('Hapus mapping mata pelajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada mapping mata pelajaran yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
