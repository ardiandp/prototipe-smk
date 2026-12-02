@php
    $isEdit = isset($student);
    $currentStatus = old('status', $isEdit ? $student->status : 'active');
    $currentGender = old('gender', $isEdit ? $student->gender : '');
    $currentBirthDate = old('birth_date', $isEdit && $student->birth_date ? $student->birth_date->format('Y-m-d') : '');
    $relations = old('guardians', $isEdit
        ? $student->guardians->map(fn ($guardian) => [
            'id' => $guardian->id,
            'relationship' => $guardian->pivot->relationship,
            'is_primary' => (bool) $guardian->pivot->is_primary,
        ])->all()
        : []);
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Identitas Siswa</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nis" class="form-label">NIS</label>
                        <input type="text" id="nis" name="nis" value="{{ old('nis', $isEdit ? $student->nis : '') }}" class="form-control @error('nis') is-invalid @enderror" required>
                        @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nisn" class="form-label">NISN <span class="text-muted small">(opsional)</span></label>
                        <input type="text" id="nisn" name="nisn" value="{{ old('nisn', $isEdit ? $student->nisn : '') }}" class="form-control @error('nisn') is-invalid @enderror">
                        @error('nisn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="full_name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $isEdit ? $student->full_name : '') }}" class="form-control @error('full_name') is-invalid @enderror" required>
                    @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="gender" class="form-label">Jenis Kelamin</label>
                        <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                            <option value="">-</option>
                            <option value="L" @selected($currentGender === 'L')>Laki-laki</option>
                            <option value="P" @selected($currentGender === 'P')>Perempuan</option>
                        </select>
                        @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="birth_place" class="form-label">Tempat Lahir</label>
                        <input type="text" id="birth_place" name="birth_place" value="{{ old('birth_place', $isEdit ? $student->birth_place : '') }}" class="form-control @error('birth_place') is-invalid @enderror">
                        @error('birth_place') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="birth_date" class="form-label">Tanggal Lahir</label>
                        <input type="date" id="birth_date" name="birth_date" value="{{ $currentBirthDate }}" class="form-control @error('birth_date') is-invalid @enderror">
                        @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $isEdit ? $student->address : '') }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="phone" class="form-label">Telepon</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $isEdit ? $student->phone : '') }}" class="form-control @error('phone') is-invalid @enderror">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="admission_year" class="form-label">Tahun Masuk</label>
                        <input type="number" id="admission_year" name="admission_year" value="{{ old('admission_year', $isEdit ? $student->admission_year : now()->year) }}" class="form-control @error('admission_year') is-invalid @enderror" min="1990" max="{{ now()->year + 1 }}">
                        @error('admission_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach (\App\Models\Student::STATUSES as $option)
                                <option value="{{ $option }}" @selected($currentStatus === $option)>{{ ucfirst($option) }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Wali Siswa</h3>
            </div>
            <div class="card-body">
                <p class="text-muted small">
                    Satu siswa dapat memiliki beberapa wali. Tandai satu wali sebagai wali utama.
                </p>

                @error('guardians') <div class="alert alert-danger py-2">{{ $message }}</div> @enderror

                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Wali</th>
                                <th style="width: 30%">Hubungan</th>
                                <th style="width: 15%">Utama</th>
                                <th style="width: 10%"></th>
                            </tr>
                        </thead>
                        <tbody id="guardian-rows">
                            @foreach ($relations as $index => $relation)
                                <tr>
                                    <td>
                                        <select name="guardians[{{ $index }}][id]" class="form-select form-select-sm">
                                            <option value="">Pilih wali</option>
                                            @foreach ($guardians as $guardian)
                                                <option value="{{ $guardian->id }}" @selected((int) ($relation['id'] ?? 0) === $guardian->id)>
                                                    {{ $guardian->full_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="guardians[{{ $index }}][relationship]" value="{{ $relation['relationship'] ?? '' }}" class="form-control form-control-sm" placeholder="Ayah / Ibu / Wali">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="guardians[{{ $index }}][is_primary]" value="1" class="form-check-input" @checked(! empty($relation['is_primary']))>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-guardian">Hapus</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-sm btn-outline-primary" id="add-guardian">Tambah Wali</button>

                <template id="guardian-template">
                    <tr>
                        <td>
                            <select name="guardians[__INDEX__][id]" class="form-select form-select-sm">
                                <option value="">Pilih wali</option>
                                @foreach ($guardians as $guardian)
                                    <option value="{{ $guardian->id }}">{{ $guardian->full_name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="text" name="guardians[__INDEX__][relationship]" class="form-control form-control-sm" placeholder="Ayah / Ibu / Wali">
                        </td>
                        <td>
                            <input type="checkbox" name="guardians[__INDEX__][is_primary]" value="1" class="form-check-input">
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-guardian">Hapus</button>
                        </td>
                    </tr>
                </template>

                @if ($guardians->isEmpty())
                    <div class="alert alert-warning py-2 mt-3 mb-0">
                        Belum ada wali aktif. Tambahkan data wali terlebih dahulu.
                    </div>
                @endif
            </div>
            <div class="card-footer d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const rows = document.getElementById('guardian-rows');
        const template = document.getElementById('guardian-template');
        let index = rows.querySelectorAll('tr').length;

        document.getElementById('add-guardian')?.addEventListener('click', () => {
            const html = template.innerHTML.replaceAll('__INDEX__', index++);
            rows.insertAdjacentHTML('beforeend', html);
        });

        rows.addEventListener('click', (event) => {
            if (!event.target.classList.contains('remove-guardian')) {
                return;
            }

            event.target.closest('tr').remove();
        });
    })();
</script>