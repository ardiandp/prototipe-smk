@extends('layouts.adminlte')

@section('title', 'Ruang')
@section('page_heading', 'Ruang')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Ruang</h3>
        @can('create.classrooms')
            <a href="{{ route('classrooms.create') }}" class="btn btn-primary btn-sm">Tambah Ruang</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('classrooms.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label">Cari Kode / Nama / Lokasi</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: LAB-01">
            </div>
            <div class="col-md-3">
                <label for="room_type" class="form-label">Tipe Ruang</label>
                <select id="room_type" name="room_type" class="form-select">
                    <option value="">Semua tipe</option>
                    @foreach (\App\Models\Classroom::ROOM_TYPES as $option)
                        <option value="{{ $option }}" @selected($roomType === $option)>{{ ucfirst($option) }}</option>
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
                <a href="{{ route('classrooms.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Kapasitas</th>
                    <th>Lokasi</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classrooms as $classroom)
                    <tr>
                        <td class="font-monospace">{{ $classroom->code }}</td>
                        <td class="fw-semibold">{{ $classroom->name }}</td>
                        <td>{{ ucfirst($classroom->room_type) }}</td>
                        <td>{{ $classroom->capacity }}</td>
                        <td class="small">{{ $classroom->location ?: '-' }}</td>
                        <td>{{ $classroom->schedule_occurrences_count }}</td>
                        <td>
                            <span class="badge {{ $classroom->status ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $classroom->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            @can('update.classrooms')
                                <a href="{{ route('classrooms.edit', $classroom) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('update.classrooms')
                                @if ($classroom->status)
                                    <form method="POST" action="{{ route('classrooms.deactivate', $classroom) }}" class="d-inline" onsubmit="return confirm('Nonaktifkan ruang ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-warning">Nonaktifkan</button>
                                    </form>
                                @endif
                            @endcan
                            @can('delete.classrooms')
                                <form method="POST" action="{{ route('classrooms.destroy', $classroom) }}" class="d-inline" onsubmit="return confirm('Hapus ruang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada ruang yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
