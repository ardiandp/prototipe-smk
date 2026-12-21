@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-edit me-2"></i> Edit Jurnal Pengajaran</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('teaching_journals.update', $teachingJournal->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="work_order_id" class="form-label">Penugasan Kerja <span class="text-danger">*</span></label>
                                <select name="work_order_id" id="work_order_id" class="form-control" required>
                                    <option value="">Pilih penugasan</option>
                                    @foreach ($workOrders as $wo)
                                        <option value="{{ $wo->id }}" {{ old('work_order_id') == $wo->id ? 'selected' : '' }}>{{ $wo->order_number }} - {{ $wo->product->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="student_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                                <select name="student_id" id="student_id" class="form-control" required>
                                    <option value="">Pilih siswa</option>
                                    @foreach ($students as $student)
                                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>{{ $student->full_name }} (NIS: {{ $student->nis }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="teacher_id" class="form-label">Guru <span class="text-danger">*</span></label>
                                <select name="teacher_id" id="teacher_id" class="form-control" required>
                                    <option value="">Pilih guru</option>
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="schedule_occurrence_id" class="form-label">Occurrence Jadwal</label>
                                <select name="schedule_occurrence_id" id="schedule_occurrence_id" class="form-control">
                                    <option value="">Pilih occurrence</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="instructions" class="form-label">Instruksi <span class="text-danger">*</span></label>
                                <textarea name="instructions" id="instructions" class="form-control" rows="3">{{ old('instructions', $teachingJournal->instructions) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="output_quantity" class="form-label">Kuantitas Output</label>
                                <input type="number" name="output_quantity" id="output_quantity" class="form-control" min="0" value="{{ old('output_quantity', $teachingJournal->output_quantity) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control">
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('teaching_journals.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection