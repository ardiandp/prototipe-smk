@extends('layouts.adminlte')

@section('title', 'Penugasan')
@section('page_heading', 'Penugasan')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-file-meh me-2"></i> Penugasan</h4>
                    <a href="{{ route('assignments.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-2"></i>Buat Penugasan
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Kelas</th>
                                    <th>Buka</th>
                                    <th>Batas</th>
                                    <th>Nilai Maksimal</th>
                                    <th>Tipe</th>
                                    <th>Status</th>
                                    <th>Pengumpulan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assignments as $assignment)
                                <tr>
                                    <td>{{ $assignment->title }}</td>
                                    <td>{{ $assignment->class->name }}</td>
                                    <td>{{ $assignment->open_at->format('d F Y') }}</td>
                                    <td>{{ $assignment->deadline->format('d F Y') }}</td>
                                    <td>{{ $assignment->max_score }}</td>
                                    <td>{{ $assignment->submission_type }}</td>
                                    <td>
                                        <span class="badge bg-{{ $assignment->status == 'published' ? 'success' : 'info' }}">
                                            {{ ucfirst($assignment->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $assignment->submissions->count }}</td>
                                    <td>
                                        <a href="{{ route('assignments.show', $assignment->id) }}" class="btn btn-sm btn-info">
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
        // Initialize assignment scripts
    });
</script>
@endpush