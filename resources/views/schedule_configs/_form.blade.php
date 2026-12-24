@php
    $isEdit = isset($scheduleConfig);
    $currentAcademicYear = old('academic_year_id', $isEdit ? $scheduleConfig->academic_year_id : '');
    $currentSemester = old('semester_id', $isEdit ? $scheduleConfig->semester_id : '');
    $currentStatus = old('status', $isEdit ? $scheduleConfig->status : 'draft');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Konfigurasi Jadwal</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                <select id="academic_year_id" name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror" required>
                    <option value="">Pilih tahun ajaran</option>
                    @foreach ($academicYears as $academicYear)
                        <option value="{{ $academicYear->id }}" @selected((string) $currentAcademicYear === (string) $academicYear->id)>
                            {{ $academicYear->name }}
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="semester_id" class="form-label">Semester</label>
                <select id="semester_id" name="semester_id" class="form-select @error('semester_id') is-invalid @enderror" required>
                    <option value="">Pilih semester</option>
                    @foreach ($semesters as $semester)
                        <option value="{{ $semester->id }}" @selected((string) $currentSemester === (string) $semester->id)>
                            {{ $semester->name }} - {{ $semester->academicYear?->name ?? '-' }}
                        </option>
                    @endforeach
                </select>
                @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Semester harus sesuai dengan tahun ajaran yang dipilih.</div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="name" class="form-label">Nama Konfigurasi</label>
                <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $scheduleConfig->name : '') }}" class="form-control @error('name') is-invalid @enderror" maxlength="255" required placeholder="contoh: Jadwal Pelajaran Reguler">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        @unless ($isEdit)
            <p class="small text-muted mb-0">Saat konfigurasi disimpan, sistem otomatis membuat versi draft nomor 1.</p>
        @endunless
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('schedule-configs.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
