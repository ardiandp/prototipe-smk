@extends('layouts.adminlte')

@section('title', 'Kurikulum')
@section('page_heading', 'Kurikulum')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-tags me-2"></i> Curriculum Mapping</h4>
                    <a href="{{ route('curricula.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-2"></i>Tambah Curriculum
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Tahun Akademik</th>
                                    <th>Status</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($curricula as $curriculum)
                                <tr>
                                    <td>{{ $curriculum->name }}</td>
                                    <td>{{ $curriculum->academicYear ? $curriculum->academicYear->name : 'Tidak diketahui' }}</td>
                                    <td>
                                        <span class="badge bg-{{ match($curriculum->status, 'active', 'success', 'draft', 'warning', 'archived', 'danger') }}">
                                            {{ ucfirst($curriculum->status) }}
                                        </span>
                                    </td>
                                    <td>{{ count($curriculum->curriculumSubjects) }}</td>
                                    <td>
                                        <a href="{{ route('curricula.show', $curriculum->id) }}" class="btn btn-sm btn-info">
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
        // Initialize curriculum mapping scripts
    });
</script>
@endpush