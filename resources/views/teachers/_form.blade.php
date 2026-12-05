@php
    $isEdit = isset($teacher);
    $currentStatus = old('status', $isEdit ? $teacher->status : 'active');
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Guru</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="employee_number" class="form-label">Nomor Pegawai <span class="text-muted small">(opsional)</span></label>
                        <input type="text" id="employee_number" name="employee_number" value="{{ old('employee_number', $isEdit ? $teacher->employee_number : '') }}" class="form-control @error('employee_number') is-invalid @enderror">
                        @error('employee_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nuptk" class="form-label">NUPTK <span class="text-muted small">(opsional)</span></label>
                        <input type="text" id="nuptk" name="nuptk" value="{{ old('nuptk', $isEdit ? $teacher->nuptk : '') }}" class="form-control @error('nuptk') is-invalid @enderror">
                        @error('nuptk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="full_name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $isEdit ? $teacher->full_name : '') }}" class="form-control @error('full_name') is-invalid @enderror" required>
                    @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Telepon</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $isEdit ? $teacher->phone : '') }}" class="form-control @error('phone') is-invalid @enderror">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $isEdit ? $teacher->email : '') }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach (\App\Models\Teacher::STATUSES as $option)
                            <option value="{{ $option }}" @selected($currentStatus === $option)>{{ ucfirst($option) }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <p class="form-text mb-0">Guru nonaktif tidak dapat menerima penugasan mengajar baru.</p>
                </div>

                <div class="alert alert-info mb-0">
                    Akun login guru dikelola melalui modul <strong>Pengguna</strong>. Formulir ini tidak mengatur password.
                </div>
            </div>
            <div class="card-footer d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('teachers.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</div>