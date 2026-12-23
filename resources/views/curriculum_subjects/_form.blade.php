@php
    $isEdit = isset($curriculumSubject);
    $currentCurriculum = old('curriculum_id', $isEdit ? $curriculumSubject->curriculum_id : ($selectedCurriculumId ?? ''));
    $currentSubject = old('subject_id', $isEdit ? $curriculumSubject->subject_id : '');
    $currentCompetency = old('competency_id', $isEdit ? $curriculumSubject->competency_id : '');
    $currentLevel = old('education_level_id', $isEdit ? $curriculumSubject->education_level_id : '');
    $currentWeeklyHours = old('weekly_hours', $isEdit ? $curriculumSubject->weekly_hours : 2);
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Mapping Mata Pelajaran</h3>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label for="curriculum_id" class="form-label">Kurikulum</label>
            <select id="curriculum_id" name="curriculum_id" class="form-select @error('curriculum_id') is-invalid @enderror" required>
                <option value="">Pilih kurikulum</option>
                @foreach ($curricula as $curriculum)
                    <option value="{{ $curriculum->id }}" @selected((string) $currentCurriculum === (string) $curriculum->id)>
                        {{ $curriculum->name }} ({{ $curriculum->academicYear?->name ?? '-' }})
                    </option>
                @endforeach
            </select>
            @error('curriculum_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="subject_id" class="form-label">Mata Pelajaran</label>
                <select id="subject_id" name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                    <option value="">Pilih mata pelajaran</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((string) $currentSubject === (string) $subject->id)>{{ $subject->code }} - {{ $subject->name }}</option>
                    @endforeach
                </select>
                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="education_level_id" class="form-label">Tingkat Pendidikan</label>
                <select id="education_level_id" name="education_level_id" class="form-select @error('education_level_id') is-invalid @enderror" required>
                    <option value="">Pilih tingkat</option>
                    @foreach ($educationLevels as $level)
                        <option value="{{ $level->id }}" @selected((string) $currentLevel === (string) $level->id)>{{ $level->code }} - {{ $level->name }}</option>
                    @endforeach
                </select>
                @error('education_level_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="competency_id" class="form-label">Kompetensi Keahlian <span class="text-muted small">(opsional)</span></label>
                <select id="competency_id" name="competency_id" class="form-select @error('competency_id') is-invalid @enderror">
                    <option value="">Umum / semua kompetensi</option>
                    @foreach ($competencies as $competency)
                        <option value="{{ $competency->id }}" @selected((string) $currentCompetency === (string) $competency->id)>{{ $competency->code }} - {{ $competency->name }}</option>
                    @endforeach
                </select>
                @error('competency_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="weekly_hours" class="form-label">Jam per Minggu</label>
                <input type="number" id="weekly_hours" name="weekly_hours" min="1" max="40" value="{{ $currentWeeklyHours }}" class="form-control @error('weekly_hours') is-invalid @enderror" required>
                @error('weekly_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('curriculum-subjects.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
