@if ($existingAssignments->isNotEmpty())
    <div class="alert alert-warning">
        <div class="fw-semibold mb-1">Peringatan potensi overlap penugasan wali kelas</div>
        <p class="mb-0">Kelas yang dipilih sudah memiliki wali kelas aktif pada periode terpilih. Penugasan baru yang tanggalnya beririsan akan ditolak oleh validasi.</p>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>Guru</th>
                    <th>Tahun Ajaran</th>
                    <th>Periode</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($existingAssignments as $existing)
                    <tr>
                        <td>{{ $existing->teacher?->full_name ?? '-' }}</td>
                        <td>{{ $existing->academicYear?->name ?? '-' }}</td>
                        <td>
                            {{ $existing->start_date?->format('d/m/Y') ?? '-' }}
                            <span class="text-muted">s.d.</span>
                            {{ $existing->end_date?->format('d/m/Y') ?? 'sekarang' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
