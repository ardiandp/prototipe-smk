@php
    $isEdit = isset($schoolClass);
    $currentStatus = old('status', $isEdit ? ($schoolClass->status ? '1' : '0') : '1');
    $currentCompetency = old('competency_id', $isEdit ? $schoolClass->competency_id : '');
    $currentLevel = old('education_level_id', $isEdit ? $schoolClass->education_level_id : '');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Kelas/Rombel</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="competency_id" class="form-label">Kompetensi Keahlian</label>
                <select id="competency_id" name="competency_id" class="form-select @error('competency_id') is-invalid @enderror" required>
                    <option value="">Pilih kompetensi</option>
                    @foreach ($competencies as $competency)
                        <option value="{{ $competency->id }}" @selected((string) $currentCompetency === (string) $competency->id)>{{ $competency->code }} - {{ $competency->name }}</option>
                    @endforeach
                </select>
                @error('competency_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
            <div class="col-md-8 mb-3">
                <label for="name" class="form-label">Nama Kelas</label>
                <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $schoolClass->name : '') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="capacity" class="form-label">Kapasitas</label>
                <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity', $isEdit ? $schoolClass->capacity : 32) }}" class="form-control @error('capacity') is-invalid @enderror" required>
                @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="1" @selected($currentStatus === '1')>Aktif</option>
                <option value="0" @selected($currentStatus === '0')>Nonaktif</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('classes.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
