@extends('layouts.adminlte')

@section('title', 'Tahun Ajaran')
@section('page_heading', 'Tahun Ajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Tahun Ajaran</h3>
        @can('create.academic-years')
            <a href="{{ route('academic-years.create') }}" class="btn btn-primary btn-sm">Tambah Tahun Ajaran</a>
        @endcan
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                    <th>Status</th>
                    <th>Semester</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($academicYears as $academicYear)
                    <tr>
                        <td class="fw-semibold">{{ $academicYear->name }}</td>
                        <td>{{ $academicYear->start_date->format('d/m/Y') }}</td>
                        <td>{{ $academicYear->end_date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = match ($academicYear->status) {
                                    'active' => 'text-bg-success',
                                    'closed' => 'text-bg-secondary',
                                    default => 'text-bg-warning',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($academicYear->status) }}</span>
                        </td>
                        <td>{{ $academicYear->semesters_count }}</td>
                        <td class="text-end">
                            @can('update.academic-years')
                                <a href="{{ route('academic-years.edit', $academicYear) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.academic-years')
                                @if ($academicYear->status !== 'closed' && $academicYear->semesters_count === 0)
                                    <form method="POST" action="{{ route('academic-years.destroy', $academicYear) }}" class="d-inline" onsubmit="return confirm('Hapus tahun ajaran ini?')">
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
                        <td colspan="6" class="text-center text-muted py-4">Belum ada tahun ajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
