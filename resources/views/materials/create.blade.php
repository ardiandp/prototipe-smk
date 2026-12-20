@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-box me-2"></i> Bahan Baru</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('materials.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Bahan <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="code" class="form-label">Kode Bahan <span class="text-danger">*</span></label>
                                <input type="text" name="code" id="code" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="unit" class="form-label">Satuan <span class="text-danger">*</span></label>
                                <input type="text" name="unit" id="unit" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="current_stock" class="form-label">Stok Awal</label>
                                <input type="number" name="current_stock" id="current_stock" class="form-control" min="0" value="0">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="minimum_stock" class="form-label">Stok Minimum</label>
                                <input type="number" name="minimum_stock" id="minimum_stock" class="form-control" min="0" value="5">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="available" selected>Tersedia</option>
                                    <option value="low_stock">Stok Rendah</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label>Lampiran (File)</label>
                                <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
                                <small class="text-muted">Dapat memilih beberapa file</small>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Bahan
                            </button>
                            <a href="{{ route('materials.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection