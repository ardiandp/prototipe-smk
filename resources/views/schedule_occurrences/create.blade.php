@extends('layouts.adminlte')

@section('title', 'Generate Sesi Aktual')
@section('page_heading', 'Generate Sesi Aktual')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Generate Sesi Aktual dari Jadwal Mingguan</h3>
        <a href="{{ route('schedule-occurrences.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            Sesi aktual dibuat dari versi jadwal berstatus <strong>Dipublikasikan</strong> untuk tanggal yang dipilih.
            Proses ini bersifat idempotent: sesi yang sudah ada tidak dibuat ulang dan tidak ditimpa, sehingga riwayat sesi lampau tetap utuh.
        </div>

        @if ($publishedVersions->isEmpty())
            <div class="alert alert-warning mb-0">
                Belum ada versi jadwal berstatus Dipublikasikan. Publikasikan versi jadwal terlebih dahulu melalui menu Versi dan Publikasi.
            </div>
        @else
            <form method="POST" action="{{ route('schedule-occurrences.generate') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="schedule_version_id" class="form-label">Versi Jadwal Dipublikasikan</label>
                        <select id="schedule_version_id" name="schedule_version_id" class="form-select @error('schedule_version_id') is-invalid @enderror" required>
                            <option value="">Pilih versi jadwal</option>
                            @foreach ($publishedVersions as $version)
                                <option value="{{ $version->id }}" @selected((string) old('schedule_version_id', $selectedVersionId) === (string) $version->id)>
                                    {{ $version->scheduleConfig?->name ?? '-' }} - {{ $version->scheduleConfig?->academicYear?->name ?? '-' }} / {{ $version->scheduleConfig?->semester?->name ?? '-' }} (v{{ $version->version_number }}, {{ $version->schedule_count }} entri)
                                </option>
                            @endforeach
                        </select>
                        @error('schedule_version_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Tanggal Awal</label>
                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $startDate) }}" class="form-control @error('start_date') is-invalid @enderror" required>
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $endDate) }}" class="form-control @error('end_date') is-invalid @enderror" required>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Generate Sesi</button>
                    <a href="{{ route('schedule-occurrences.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
