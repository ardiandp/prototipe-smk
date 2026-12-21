@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-edit me-2"></i> Edit Komponen Assessmen</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('assessment_components.update', $component->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="assignment_id" class="form-label">Penugasan <span class="text-danger">*</span></label>
                                <select name="assignment_id" id="assignment_id" class="form-control" required>
                                    <option value="">Pilih penugasan</option>
                                    @foreach ($assignments as $assignment)
                                        <option value="{{ $assignment->id }}" {{ old('assignment_id') == $assignment->id ? 'selected' : '' }}>{{ $assignment->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Komponen <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $component->name) }}" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $component->description) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="weight" class="form-label">Bobot (%) <span class="text-danger">*</span></label>
                                <input type="number" name="weight" id="weight" class="form-control" min="0" max="100" value="{{ old('weight', $component->weight) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="score_range_min" class="form-label">Skor Minimal</label>
                                <input type="number" name="score_range_min" id="score_range_min" class="form-control" min="0" value="{{ old('score_range_min', $component->score_range_min) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="score_range_max" class="form-label">Skor Maksimal</label>
                                <input type="number" name="score_range_max" id="score_range_max" class="form-control" min="1" value="{{ old('score_range_max', $component->score_range_max) }}">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control">
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="submitted" {{ old('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('assessment_components.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection