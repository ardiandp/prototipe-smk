@php
    $isEdit = isset($scheduleVersion);
    $currentConfigId = old('schedule_config_id', $isEdit ? $scheduleVersion->schedule_config_id : ($selectedConfigId ?? ''));
    $currentVersionNumber = old('version_number', $isEdit ? $scheduleVersion->version_number : ($suggestedVersionNumber ?? 1));
    $currentNotes = old('notes', $isEdit ? $scheduleVersion->notes : '');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Versi Jadwal</h3>
    </div>
    <div class="card-body">
        @if ($isEdit)
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Konfigurasi Jadwal</label>
                    <div class="form-control-plaintext fw-semibold">{{ $scheduleVersion->scheduleConfig?->name ?? '-' }}</div>
                    <div class="small text-muted">
                        {{ $scheduleVersion->scheduleConfig?->academicYear?->name ?? '-' }}
                        &middot;
                        {{ $scheduleVersion->scheduleConfig?->semester?->name ?? '-' }}
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <div>
                        <span class="badge text-bg-warning">{{ \App\Models\ScheduleVersion::STATUS_LABELS[$scheduleVersion->status] ?? ucfirst($scheduleVersion->status) }}</span>
                    </div>
                </div>
            </div>
        @else
            <div class="mb-3">
                <label for="schedule_config_id" class="form-label">Konfigurasi Jadwal</label>
                <select id="schedule_config_id" name="schedule_config_id" class="form-select @error('schedule_config_id') is-invalid @enderror" required>
                    <option value="">Pilih konfigurasi jadwal</option>
                    @foreach ($scheduleConfigs as $scheduleConfig)
                        <option value="{{ $scheduleConfig->id }}" @selected((string) $currentConfigId === (string) $scheduleConfig->id)>
                            {{ $scheduleConfig->name }} - {{ $scheduleConfig->academicYear?->name ?? '-' }} / {{ $scheduleConfig->semester?->name ?? '-' }}
                        </option>
                    @endforeach
                </select>
                @error('schedule_config_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        @endif

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="version_number" class="form-label">Nomor Versi</label>
                <input type="number" id="version_number" name="version_number" value="{{ $currentVersionNumber }}" min="1" max="9999" class="form-control @error('version_number') is-invalid @enderror" required>
                @error('version_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Nomor versi harus unik untuk konfigurasi yang dipilih.</div>
            </div>
            <div class="col-md-8 mb-3">
                <label for="notes" class="form-label">Catatan (opsional)</label>
                <textarea id="notes" name="notes" rows="3" maxlength="2000" class="form-control @error('notes') is-invalid @enderror" placeholder="contoh: Draft awal penyusunan jadwal">{{ $currentNotes }}</textarea>
                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        @unless ($isEdit)
            <p class="small text-muted mb-0">Versi baru selalu dibuat dengan status <strong>Draft</strong>. Alur review dan publikasi dikelola pada tahap publikasi jadwal.</p>
        @endunless
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ $isEdit ? route('schedule-configs.show', $scheduleVersion->schedule_config_id) : route('schedule-versions.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
