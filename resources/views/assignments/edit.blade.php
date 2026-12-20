@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-edit me-2"></i> Edit Penugasan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('assignments.update', $assignment->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="class_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select name="class_id" id="class_id" class="form-control" required>
                                    <option value="">Pilih kelas</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Judul Penugasan <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $assignment->title) }}" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $assignment->description) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="open_at" class="form-label">Buka Pada <span class="text-danger">*</span></label>
                                <input type="date" name="open_at" id="open_at" class="form-control" value="{{ old('open_at', $assignment->open_at->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="deadline" class="form-label">Batas Waktu <span class="text-danger">*</span></label>
                                <input type="date" name="deadline" id="deadline" class="form-control" value="{{ old('deadline', $assignment->deadline->format('Y-m-d')) }}" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="max_score" class="form-label">Nilai Maksimal <span class="text-danger">*</span></label>
                                <input type="number" name="max_score" id="max_score" class="form-control" min="1" value="{{ old('max_score', $assignment->max_score) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="submission_type" class="form-label">Tipe Penugasan <span class="text-danger">*</span></label>
                                <select name="submission_type" id="submission_type" class="form-control">
                                    <option value="online" {{ old('submission_type') == 'online' ? 'selected' : '' }}>Online</option>
                                    <option value="offline" {{ old('submission_type') == 'offline' ? 'selected' : '' }}>Offline</option>
                                    <option value="hybrid" {{ old('submission_type') == 'hybrid' ? 'selected' : '' }}>Hibrid</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control">
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Diterbitkan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('assignments.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection