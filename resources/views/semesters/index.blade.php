@extends('layouts.adminlte')

@section('title', 'Semester')
@section('page_heading', 'Semester')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Semester</h3>
        @can('create.semesters')
            <a href="{{ route('semesters.create') }}" class="btn btn-primary btn-sm">Tambah Semester</a>
        @endcan
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tahun Ajaran</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($semesters as $semester)
                    <tr>
                        <td class="fw-semibold">{{ $semester->name }}</td>
                        <td>{{ $semester->academicYear?->name ?? '-' }}</td>
                        <td>{{ $semester->start_date->format('d/m/Y') }}</td>
                        <td>{{ $semester->end_date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = match ($semester->status) {
                                    'active' => 'text-bg-success',
                                    'closed' => 'text-bg-secondary',
                                    default => 'text-bg-warning',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($semester->status) }}</span>
                        </td>
                        <td class="text-end">
                            @can('update.semesters')
                                <a href="{{ route('semesters.edit', $semester) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.semesters')
                                @if ($semester->status !== 'closed')
                                    <form method="POST" action="{{ route('semesters.destroy', $semester) }}" class="d-inline" onsubmit="return confirm('Hapus semester ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada semester.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
