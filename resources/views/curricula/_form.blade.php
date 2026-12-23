@php
    $isEdit = isset($curriculum);
    $currentAcademicYear = old('academic_year_id', $isEdit ? $curriculum->academic_year_id : '');
    $currentStatus = old('status', $isEdit ? $curriculum->status : 'draft');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Kurikulum</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                <select id="academic_year_id" name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror" required>
                    <option value="">Pilih tahun ajaran</option>
                    @foreach ($academicYears as $academicYear)
                        <option value="{{ $academicYear->id }}" @selected((string) $currentAcademicYear === (string) $academicYear->id)>
                            {{ $academicYear->name }} ({{ $academicYear->start_date->format('d/m/Y') }} - {{ $academicYear->end_date->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="draft" @selected($currentStatus === 'draft')>Draft</option>
                    <option value="active" @selected($currentStatus === 'active')>Aktif</option>
                    <option value="archived" @selected($currentStatus === 'archived')>Diarsipkan</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Kurikulum</label>
            <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $curriculum->name : '') }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('curricula.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
