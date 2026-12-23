@extends('layouts.adminlte')

@section('title', 'Detail Wali Kelas')
@section('page_heading', 'Detail Wali Kelas')

@section('content')
@php
    $statusClass = match ($homeroomAssignment->status) {
        'active' => 'text-bg-success',
        'completed' => 'text-bg-primary',
        default => 'text-bg-secondary',
    };
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Penugasan Wali Kelas</h3>
                <div class="d-flex gap-2">
                    @can('update.homeroom-assignments')
                        <a href="{{ route('homeroom-assignments.edit', $homeroomAssignment) }}" class="btn btn-primary btn-sm">Ubah Data</a>
                    @endcan
                    @can('delete.homeroom-assignments')
                        <form method="POST" action="{{ route('homeroom-assignments.destroy', $homeroomAssignment) }}" class="d-inline" onsubmit="return confirm('Hapus penugasan wali kelas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Guru / Wali Kelas</dt>
                    <dd class="col-sm-9">
                        <div class="fw-semibold">{{ $homeroomAssignment->teacher?->full_name ?? '-' }}</div>
                        <div class="small text-muted font-monospace">{{ $homeroomAssignment->teacher?->employee_number ?? '-' }}</div>
                    </dd>

                    <dt class="col-sm-3">Kelas / Rombel</dt>
                    <dd class="col-sm-9">
                        <div class="fw-semibold">{{ $homeroomAssignment->schoolClass?->name ?? '-' }}</div>
                        <div class="small text-muted">
                            {{ $homeroomAssignment->schoolClass?->competency?->name ?? '-' }}
                            &middot;
                            {{ $homeroomAssignment->schoolClass?->educationLevel?->name ?? '-' }}
                        </div>
                    </dd>

                    <dt class="col-sm-3">Tahun Ajaran</dt>
                    <dd class="col-sm-9">{{ $homeroomAssignment->academicYear?->name ?? '-' }}</dd>

                    <dt class="col-sm-3">Periode</dt>
                    <dd class="col-sm-9">
                        {{ $homeroomAssignment->start_date?->format('d/m/Y') ?? '-' }}
                        <span class="text-muted">s.d.</span>
                        {{ $homeroomAssignment->end_date?->format('d/m/Y') ?? 'sekarang' }}
                    </dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9"><span class="badge {{ $statusClass }}">{{ ucfirst($homeroomAssignment->status) }}</span></dd>
                </dl>
            </div>
            <div class="card-footer">
                <a href="{{ route('homeroom-assignments.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Daftar</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Informasi</h3>
            </div>
            <div class="card-body">
                <p class="mb-2">Satu kelas hanya boleh memiliki satu wali kelas aktif pada periode tanggal yang beririsan dalam tahun ajaran yang sama.</p>
                <p class="mb-0 text-muted small">Guru juga tidak dapat ditugaskan sebagai wali kelas aktif pada lebih dari satu kelas yang periodenya beririsan.</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat Penugasan Wali Kelas</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Guru</th>
                    <th>Tahun Ajaran</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($history as $item)
                    <tr @if ($item->id === $homeroomAssignment->id) class="table-active" @endif>
                        <td>
                            <div class="fw-semibold">{{ $item->teacher?->full_name ?? '-' }}</div>
                            <div class="small text-muted font-monospace">{{ $item->teacher?->employee_number ?? '-' }}</div>
                        </td>
                        <td>{{ $item->academicYear?->name ?? '-' }}</td>
                        <td>
                            {{ $item->start_date?->format('d/m/Y') ?? '-' }}
                            <span class="text-muted">s.d.</span>
                            {{ $item->end_date?->format('d/m/Y') ?? 'sekarang' }}
                        </td>
                        <td>
                            @php
                                $historyStatusClass = match ($item->status) {
                                    'active' => 'text-bg-success',
                                    'completed' => 'text-bg-primary',
                                    default => 'text-bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $historyStatusClass }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('homeroom-assignments.show', $item) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat penugasan wali kelas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
