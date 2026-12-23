@extends('layouts.adminlte')

@section('title', 'Komponen Asesmen')
@section('page_heading', 'Komponen Asesmen')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-percent me-2"></i> Komponen Assessmen</h4>
                    <a href="{{ route('assessment_components.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-2"></i>Tambah Komponen
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Penugasan</th>
                                    <th>Bobot</th>
                                    <th>Status</th>
                                    <th>Mahasiswa</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($components as $component)
                                <tr>
                                    <td>{{ $component->name }}</td>
                                    <td>{{ $component->assignment->title }}</td>
                                    <td>{{ $component->weight }}%</td>
                                    <td>
                                        <span class="badge bg-{{ match($component->status, 'active', 'success', 'pending', 'warning', 'submitted', 'info', 'approved', 'primary') }}">
                                            {{ ucfirst($component->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $component->grades->where('status', 'approved')->count }}</td>
                                    <td>
                                        <a href="{{ route('assessment_components.show', $component->id) }}" class="btn btn-sm btn-info">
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
        // Initialize assessment component scripts
    });
</script>
@endpush