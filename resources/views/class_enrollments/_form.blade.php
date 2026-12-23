@php
    $isEdit = isset($enrollment);
    $currentStudent = old('student_id', $isEdit ? $enrollment->student_id : ($selectedStudentId ?? ''));
    $currentAcademicYear = old('academic_year_id', $isEdit ? $enrollment->academic_year_id : ($selectedAcademicYearId ?? ''));
    $currentSemester = old('semester_id', $isEdit ? $enrollment->semester_id : '');
    $currentClass = old('class_id', $isEdit ? $enrollment->class_id : '');
    $currentStatus = old('status', $isEdit ? $enrollment->status : 'active');
    $currentStartDate = old('start_date', $isEdit ? $enrollment->start_date?->format('Y-m-d') : '');
    $currentEndDate = old('end_date', $isEdit ? $enrollment->end_date?->format('Y-m-d') : '');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Enrollment Siswa</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="student_id" class="form-label">Siswa</label>
                <select id="student_id" name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                    <option value="">Pilih siswa</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected((string) $currentStudent === (string) $student->id)>
                            {{ $student->nis }} - {{ $student->full_name }}
                        </option>
                    @endforeach
                </select>
                @error('student_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
            <div class="col-md-6 mb-3">
                <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                <select id="academic_year_id" name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror" required>
                    <option value="">Pilih tahun ajaran</option>
                    @foreach ($academicYears as $academicYear)
                        <option value="{{ $academicYear->id }}" @selected((string) $currentAcademicYear === (string) $academicYear->id)>
                            {{ $academicYear->name }} ({{ $academicYear->start_date?->format('d/m/Y') }} - {{ $academicYear->end_date?->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="semester_id" class="form-label">Semester <span class="text-muted small">(opsional)</span></label>
                <select id="semester_id" name="semester_id" class="form-select @error('semester_id') is-invalid @enderror">
                    <option value="">Tanpa semester</option>
                    @foreach ($semesters as $semester)
                        <option value="{{ $semester->id }}" @selected((string) $currentSemester === (string) $semester->id)>
                            {{ $semester->academicYear?->name ?? '-' }} - {{ $semester->name }} ({{ ucfirst($semester->status) }})
                        </option>
                    @endforeach
                </select>
                @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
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

            <div class="col-md-4 mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach (\App\Models\ClassEnrollment::STATUSES as $option)
                        <option value="{{ $option }}" @selected($currentStatus === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Catatan <span class="text-muted small">(opsional)</span></label>
            <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Contoh: penempatan awal tahun ajaran">{{ old('notes', $isEdit ? $enrollment->notes : '') }}</textarea>
            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('class-enrollments.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
