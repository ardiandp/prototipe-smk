@php
    $isEdit = isset($schedule);
    $currentVersionId = old('schedule_version_id', $isEdit ? $schedule->schedule_version_id : ($selectedVersionId ?? ''));
    $currentAssignment = old('teacher_assignment_id', $isEdit ? $schedule->teacher_assignment_id : '');
    $currentClassroom = old('classroom_id', $isEdit ? $schedule->classroom_id : '');
    $currentDay = old('day_of_week', $isEdit ? $schedule->day_of_week : 1);
    $currentStart = old('start_period_slot_id', $isEdit ? $schedule->start_period_slot_id : '');
    $currentEnd = old('end_period_slot_id', $isEdit ? $schedule->end_period_slot_id : '');
    $editingVersion = $isEdit ? $schedule->scheduleVersion : null;
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Jadwal Mingguan</h3>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1">Jadwal belum dapat disimpan:</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8 mb-3">
                @if ($isEdit)
                    <label class="form-label">Versi Jadwal</label>
                    <div class="form-control-plaintext fw-semibold">
                        {{ $editingVersion?->scheduleConfig?->name ?? '-' }}
                        (v{{ $editingVersion?->version_number ?? '-' }})
                    </div>
                    <div class="small text-muted">
                        {{ $editingVersion?->scheduleConfig?->academicYear?->name ?? '-' }}
                        &middot;
                        {{ $editingVersion?->scheduleConfig?->semester?->name ?? '-' }}
                    </div>
                @else
                    <label for="schedule_version_id" class="form-label">Versi Jadwal</label>
                    <select id="schedule_version_id" name="schedule_version_id" class="form-select @error('schedule_version_id') is-invalid @enderror" required>
                        <option value="">Pilih versi jadwal</option>
                        @foreach ($scheduleVersions as $version)
                            <option value="{{ $version->id }}" @selected((string) $currentVersionId === (string) $version->id)>
                                {{ $version->scheduleConfig?->name ?? '-' }} - {{ $version->scheduleConfig?->academicYear?->name ?? '-' }} / {{ $version->scheduleConfig?->semester?->name ?? '-' }} (v{{ $version->version_number }}, {{ \App\Models\ScheduleVersion::STATUS_LABELS[$version->status] ?? ucfirst($version->status) }})
                            </option>
                        @endforeach
                    </select>
                    @error('schedule_version_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @endif
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Status</label>
                <div>
                    <span class="badge text-bg-warning">
                        {{ $isEdit ? (\App\Models\Schedule::STATUS_LABELS[$schedule->status] ?? ucfirst($schedule->status)) : 'Draft' }}
                    </span>
                </div>
                <div class="small text-muted mt-1">Entri jadwal baru disimpan sebagai draft.</div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="teacher_assignment_id" class="form-label">Penugasan Guru</label>
                <select id="teacher_assignment_id" name="teacher_assignment_id" class="form-select @error('teacher_assignment_id') is-invalid @enderror @error('class_id') is-invalid @enderror" required>
                    <option value="">Pilih penugasan guru</option>
                    @foreach ($teacherAssignments as $assignment)
                        <option value="{{ $assignment->id }}" @selected((string) $currentAssignment === (string) $assignment->id)>
                            {{ $assignment->schoolClass?->name ?? '-' }} &mdash; {{ $assignment->subject?->name ?? '-' }} &mdash; {{ $assignment->teacher?->full_name ?? '-' }}
                            ({{ $assignment->academicYear?->name ?? '-' }} / {{ $assignment->semester?->name ?? '-' }}{{ $assignment->status !== 'active' ? ', nonaktif' : '' }})
                        </option>
                    @endforeach
                </select>
                @error('teacher_assignment_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @error('class_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                <div class="form-text">Kelas, guru, dan mata pelajaran diambil dari penugasan guru yang dipilih.</div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="day_of_week" class="form-label">Hari</label>
                <select id="day_of_week" name="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror" required>
                    @foreach ($days as $value => $label)
                        <option value="{{ $value }}" @selected((string) $currentDay === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('day_of_week') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="start_period_slot_id" class="form-label">Slot Awal</label>
                <select id="start_period_slot_id" name="start_period_slot_id" class="form-select @error('start_period_slot_id') is-invalid @enderror" required>
                    <option value="">Pilih slot awal</option>
                    @foreach ($periodSlots as $periodSlot)
                        <option value="{{ $periodSlot->id }}" @selected((string) $currentStart === (string) $periodSlot->id)>
                            #{{ $periodSlot->period_number }} {{ $periodSlot->name }}
                            ({{ $periodSlot->startTimeLabel() }} - {{ $periodSlot->endTimeLabel() }}, {{ $periodSlot->slotTypeLabel() }})
                        </option>
                    @endforeach
                </select>
                @error('start_period_slot_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="end_period_slot_id" class="form-label">Slot Akhir</label>
                <select id="end_period_slot_id" name="end_period_slot_id" class="form-select @error('end_period_slot_id') is-invalid @enderror" required>
                    <option value="">Pilih slot akhir</option>
                    @foreach ($periodSlots as $periodSlot)
                        <option value="{{ $periodSlot->id }}" @selected((string) $currentEnd === (string) $periodSlot->id)>
                            #{{ $periodSlot->period_number }} {{ $periodSlot->name }}
                            ({{ $periodSlot->startTimeLabel() }} - {{ $periodSlot->endTimeLabel() }}, {{ $periodSlot->slotTypeLabel() }})
                        </option>
                    @endforeach
                </select>
                @error('end_period_slot_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Slot akhir harus sama dengan atau setelah slot awal dan tidak melewati istirahat/upacara.</div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="classroom_id" class="form-label">Ruang</label>
                <select id="classroom_id" name="classroom_id" class="form-select @error('classroom_id') is-invalid @enderror" required>
                    <option value="">Pilih ruang</option>
                    @foreach ($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) $currentClassroom === (string) $classroom->id)>
                            {{ $classroom->name }} ({{ $classroom->code }}) &mdash; Kapasitas {{ $classroom->capacity }}{{ ! $classroom->status ? ' (nonaktif)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('classroom_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Kapasitas ruang harus mencukupi kapasitas kelas.</div>
            </div>
        </div>

        <p class="small text-muted mb-0">Sistem menolak jadwal yang bentrok guru, kelas, atau ruang pada hari dan rentang slot yang sama di versi ini, serta guru yang tidak tersedia pada slot tersebut.</p>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('schedules.index', filled($currentVersionId) ? ['schedule_version_id' => $currentVersionId] : []) }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
