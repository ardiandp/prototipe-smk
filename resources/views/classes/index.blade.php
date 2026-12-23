@extends('layouts.adminlte')

@section('title', 'Kelas')
@section('page_heading', 'Kelas')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-tags me-2"></i> Kelas</h4>
                    <a href="{{ route('classes.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-2"></i>Tambah Kelas
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Kelas</th>
                                    <th>Kompetensi</th>
                                    <th>Tingkat Pendidikan</th>
                                    <th>Kapasitas</th>
                                    <th>Siswa Terdaftar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($classes as $class)
                                <tr>
                                    <td>{{ $class->name }}</td>
                                    <td>{{ $class->competency ? $class->competency->name : 'Tidak diketahui' }}</td>
                                    <td>{{ $class->educationLevel ? $class->educationLevel->name : 'Tidak diketahui' }}</td>
                                    <td>{{ $class->capacity }}</td>
                                    <td>{{ $class->students->count() }}</td>
                                    <td>
                                        <span class="badge bg-{{ $class->status ? 'success' : 'danger' }}">
                                            {{ $class->status ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('classes.show', $class->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>Lihat
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        // Initialize class scripts
    });
</script>
@endpush