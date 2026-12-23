@php
    $isEdit = isset($assignment);
    $currentTeacher = old('teacher_id', $isEdit ? $assignment->teacher_id : '');
    $currentSubject = old('subject_id', $isEdit ? $assignment->subject_id : '');
    $currentClass = old('class_id', $isEdit ? $assignment->class_id : '');
    $currentAcademicYear = old('academic_year_id', $isEdit ? $assignment->academic_year_id : '');
    $currentSemester = old('semester_id', $isEdit ? $assignment->semester_id : '');
    $currentAllocatedHours = old('allocated_hours', $isEdit ? $assignment->allocated_hours : 2);
    $currentStatus = old('status', $isEdit ? $assignment->status : 'active');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Penugasan Guru</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="teacher_id" class="form-label">Guru</label>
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
                <label for="subject_id" class="form-label">Mata Pelajaran</label>
                <select id="subject_id" name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                    <option value="">Pilih mata pelajaran</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((string) $currentSubject === (string) $subject->id)>
                            {{ $subject->code }} - {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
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

            <div class="col-md-6 mb-3">
                <label for="allocated_hours" class="form-label">Jam yang Dialokasikan per Minggu</label>
                <input type="number" id="allocated_hours" name="allocated_hours" min="1" max="40" value="{{ $currentAllocatedHours }}" class="form-control @error('allocated_hours') is-invalid @enderror" required>
                @error('allocated_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                <label for="semester_id" class="form-label">Semester</label>
                <select id="semester_id" name="semester_id" class="form-select @error('semester_id') is-invalid @enderror" required>
                    <option value="">Pilih semester</option>
                    @foreach ($semesters as $semester)
                        <option value="{{ $semester->id }}" @selected((string) $currentSemester === (string) $semester->id)>
                            {{ $semester->name }} - {{ $semester->academicYear?->name ?? '-' }} ({{ ucfirst($semester->status) }})
                        </option>
                    @endforeach
                </select>
                @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach (\App\Models\TeacherAssignment::STATUSES as $option)
                        <option value="{{ $option }}" @selected($currentStatus === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('teacher-assignments.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
