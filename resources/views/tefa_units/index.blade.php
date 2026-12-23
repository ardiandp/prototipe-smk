@extends('layouts.adminlte')

@section('title', 'Unit TEFA')
@section('page_heading', 'Unit TEFA')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-industry me-2"></i> Unit TEFA</h4>
                    <a href="{{ route('tefa_units.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-2"></i>Tambah Unit
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Unit</th>
                                    <th>Kompetensi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tefaUnits as $unit)
                                <tr>
                                    <td>{{ $unit->code }}</td>
                                    <td>{{ $unit->name }}</td>
                                    <td>{{ $unit->competency ? $unit->competency->name : 'Tidak diketahui' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $unit->status === 'active' ? 'success' : ($unit->status === 'inactive' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($unit->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('tefa_units.show', $unit->id) }}" class="btn btn-sm btn-info">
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
        // Initialize TEFA unit scripts
    });
</script>
@endpush