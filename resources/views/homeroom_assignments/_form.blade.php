@php
    $isEdit = isset($homeroomAssignment);
    $currentTeacher = old('teacher_id', $isEdit ? $homeroomAssignment->teacher_id : '');
    $currentClass = old('class_id', $isEdit ? $homeroomAssignment->class_id : ($selectedClassId ?? ''));
    $currentAcademicYear = old('academic_year_id', $isEdit ? $homeroomAssignment->academic_year_id : ($selectedAcademicYearId ?? ''));
    $currentStatus = old('status', $isEdit ? $homeroomAssignment->status : 'active');
    $currentStartDate = old('start_date', $isEdit ? $homeroomAssignment->start_date?->format('Y-m-d') : '');
    $currentEndDate = old('end_date', $isEdit ? $homeroomAssignment->end_date?->format('Y-m-d') : '');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Penugasan Wali Kelas</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="teacher_id" class="form-label">Guru / Wali Kelas</label>
                <select id="teacher_id" name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror" required>
                    <option value="">Pilih guru</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((string) $currentTeacher === (string) $teacher->id)>
                            {{ $teacher->full_name }} ({{ $teacher->employee_number ?: '-' }})
                        </option>
                    @endforeach
                </select>
                @error('teacher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="class_id" class="form-label">Kelas / Rombel</label>
                <select id="class_id" name="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
                    <option value="">Pilih kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((string) $currentClass === (string) $class->id)>
                            {{ $class->name }} - {{ $class->competency?->name ?? '-' }}
                        </option>
                    @endforeach
                </select>
                @error('class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                <select id="academic_year_id" name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror" required>
                    <option value="">Pilih tahun ajaran</option>
                    @foreach ($academicYears as $academicYear)
                        <option value="{{ $academicYear->id }}" @selected((string) $currentAcademicYear === (string) $academicYear->id)>
                            {{ $academicYear->name }} ({{ ucfirst($academicYear->status) }})
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="start_date" class="form-label">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date" value="{{ $currentStartDate }}" class="form-control @error('start_date') is-invalid @enderror" required>
                @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="end_date" class="form-label">Tanggal Akhir <span class="text-muted small">(opsional)</span></label>
                <input type="date" id="end_date" name="end_date" value="{{ $currentEndDate }}" class="form-control @error('end_date') is-invalid @enderror">
                @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                @foreach (\App\Models\ClassHomeroomAssignment::STATUSES as $option)
                    <option value="{{ $option }}" @selected($currentStatus === $option)>{{ ucfirst($option) }}</option>
                @endforeach
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('homeroom-assignments.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
