@php
    $isEdit = isset($academicYear);
    $currentStatus = old('status', $isEdit ? $academicYear->status : 'draft');
    $currentStart = old('start_date', $isEdit ? $academicYear->start_date->format('Y-m-d') : '');
    $currentEnd = old('end_date', $isEdit ? $academicYear->end_date->format('Y-m-d') : '');
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Tahun Ajaran</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Tahun Ajaran</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $academicYear->name : '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="contoh: 2026/2027" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date" value="{{ $currentStart }}" class="form-control @error('start_date') is-invalid @enderror" required>
                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="end_date" class="form-label">Tanggal Selesai</label>
                        <input type="date" id="end_date" name="end_date" value="{{ $currentEnd }}" class="form-control @error('end_date') is-invalid @enderror" required>
                        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="draft" @selected($currentStatus === 'draft')>Draft</option>
                        <option value="active" @selected($currentStatus === 'active')>Aktif</option>
                        <option value="closed" @selected($currentStatus === 'closed')>Ditutup</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <p class="form-text mb-0">Hanya satu tahun ajaran yang dapat berstatus aktif.</p>
                </div>

                @if ($isEdit && $academicYear->status === 'closed')
                    <div class="alert alert-warning mb-0">
                        Tahun ajaran ini sudah ditutup. Perubahan memerlukan permission khusus.
                    </div>
                @endif
            </div>
            <div class="card-footer d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('academic-years.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</div>
