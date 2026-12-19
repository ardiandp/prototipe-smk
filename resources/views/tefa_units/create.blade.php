@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-industry me-2"></i> Buat Unit TEFA</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('tefa_units.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Unit <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="code" class="form-label">Kode Unit <span class="text-danger">*</span></label>
                                <input type="text" name="code" id="code" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="competency_id" class="form-label">Kompetensi <span class="text-danger">*</span></label>
                                <select name="competency_id" id="competency_id" class="form-control" required>
                                    <option value="">Pilih kompetensi</option>
                                    @foreach ($competencies as $competency)
                                        <option value="{{ $competency->id }}" {{ old('competency_id') == $competency->id ? 'selected' : '' }}>{{ $competency->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="capacity" class="form-label">Kapasitas</label>
                                <input type="number" name="capacity" id="capacity" class="form-control" min="1" value="{{ old('capacity') }}">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="">Pilih status</option>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                    <option value="planned" {{ old('status') == 'planned' ? 'selected' : '' }}>Direncanakan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Unit
                            </button>
                            <a href="{{ route('tefa_units.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection