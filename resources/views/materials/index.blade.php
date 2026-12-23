@extends('layouts.adminlte')

@section('title', 'Bahan')
@section('page_heading', 'Bahan')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-box me-2"></i> Bahan</h4>
                    <a href="{{ route('materials.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-2"></i>Tambah Bahan
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Bahan</th>
                                    <th>Satuan</th>
                                    <th>Stok</th>
                                    <th>Min Stok</th>
                                    <th>Status</th>
                                    <th>Lampiran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($materials as $material)
                                <tr>
                                    <td>{{ $material->code }}</td>
                                    <td>{{ $material->name }}</td>
                                    <td>{{ $material->unit }}</td>
                                    <td>{{ $material->current_stock }}</td>
                                    <td>{{ $material->minimum_stock }}</td>
                                    <td>
                                        <span class="badge bg-{{ match($material->current_stock <= $material->minimum_stock, 'danger', 'success') }}">
                                            {{ $material->current_stock <= $material->minimum_stock ? 'Rendah' : 'Adequat' }}
                                        </span>
                                    </td>
                                    <td>{{ count($material->attachments) }}</td>
                                    <td>
                                        <a href="{{ route('materials.show', $material->id) }}" class="btn btn-sm btn-info">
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
        // Initialize material scripts
    });
</script>
@endpush