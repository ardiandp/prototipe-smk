@extends('layouts.adminlte')

@section('title', 'Detail Kurikulum')
@section('page_heading', 'Detail Kurikulum')

@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Informasi Kurikulum</h3>
                @can('update.curricula')
                    <a href="{{ route('curricula.edit', $curriculum) }}" class="btn btn-primary btn-sm">Ubah</a>
                @endcan
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Nama</dt>
                    <dd class="col-sm-7">{{ $curriculum->name }}</dd>

                    <dt class="col-sm-5">Tahun Ajaran</dt>
                    <dd class="col-sm-7">{{ $curriculum->academicYear?->name ?? '-' }}</dd>

                    <dt class="col-sm-5">Status</dt>
                    <dd class="col-sm-7">
                        @php
                            $statusClass = match ($curriculum->status) {
                                'active' => 'text-bg-success',
                                'archived' => 'text-bg-secondary',
                                default => 'text-bg-warning',
                            };
                        @endphp
                        <span class="badge {{ $statusClass }}">{{ ucfirst($curriculum->status) }}</span>
                    </dd>

                    <dt class="col-sm-5">Jumlah Mapping</dt>
                    <dd class="col-sm-7">{{ $mappings->count() }}</dd>

                    <dt class="col-sm-5">Total Jam/Minggu</dt>
                    <dd class="col-sm-7">{{ $mappings->sum('weekly_hours') }} jam</dd>
                </dl>
            </div>
            <div class="card-footer">
                <a href="{{ route('curricula.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Daftar</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        @can('create.curriculum-subjects')
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Tambah Mapping Mata Pelajaran</h3>
                </div>
                <form method="POST" action="{{ route('curriculum-subjects.store') }}">
                    @csrf
                    <input type="hidden" name="curriculum_id" value="{{ $curriculum->id }}">
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger py-2">
                                Periksa kembali data mapping yang diisi.
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="subject_id" class="form-label">Mata Pelajaran</label>
                                <select id="subject_id" name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                                    <option value="">Pilih mata pelajaran</option>
                                    @foreach ($subjects as $subject)
                                        <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->code }} - {{ $subject->name }}</option>
                                    @endforeach
                                </select>
                                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="education_level_id" class="form-label">Tingkat Pendidikan</label>
                                <select id="education_level_id" name="education_level_id" class="form-select @error('education_level_id') is-invalid @enderror" required>
                                    <option value="">Pilih tingkat</option>
                                    @foreach ($educationLevels as $level)
                                        <option value="{{ $level->id }}" @selected((string) old('education_level_id') === (string) $level->id)>{{ $level->code }} - {{ $level->name }}</option>
                                    @endforeach
                                </select>
                                @error('education_level_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="competency_id" class="form-label">Kompetensi Keahlian <span class="text-muted small">(opsional)</span></label>
                                <select id="competency_id" name="competency_id" class="form-select @error('competency_id') is-invalid @enderror">
                                    <option value="">Umum / semua kompetensi</option>
                                    @foreach ($competencies as $competency)
                                        <option value="{{ $competency->id }}" @selected((string) old('competency_id') === (string) $competency->id)>{{ $competency->code }} - {{ $competency->name }}</option>
                                    @endforeach
                                </select>
                                @error('competency_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="weekly_hours" class="form-label">Jam per Minggu</label>
                                <input type="number" id="weekly_hours" name="weekly_hours" min="1" max="40" value="{{ old('weekly_hours', 2) }}" class="form-control @error('weekly_hours') is-invalid @enderror" required>
                                @error('weekly_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Tambah Mapping</button>
                    </div>
                </form>
            </div>
        @endcan

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Mapping Mata Pelajaran</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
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
                                <td>{{ $mapping->educationLevel?->code ?? '-' }}</td>
                                <td>
                                    <span class="font-monospace">{{ $mapping->subject?->code ?? '-' }}</span>
                                    <div class="fw-semibold">{{ $mapping->subject?->name ?? '-' }}</div>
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
                                <td colspan="5" class="text-center text-muted py-4">Belum ada mapping mata pelajaran untuk kurikulum ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
