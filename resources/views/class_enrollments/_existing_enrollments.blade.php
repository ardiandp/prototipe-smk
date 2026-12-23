@if ($existingEnrollments->isNotEmpty())
    <div class="alert alert-warning">
        <div class="fw-semibold mb-1">Peringatan potensi overlap enrollment</div>
        <p class="mb-0">Siswa yang dipilih sudah memiliki enrollment aktif pada periode terpilih. Enrollment baru yang tanggalnya beririsan akan ditolak oleh validasi.</p>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>Tahun Ajaran</th>
                    <th>Semester</th>
                    <th>Kelas</th>
                    <th>Periode</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($existingEnrollments as $existing)
                    <tr>
                        <td>{{ $existing->academicYear?->name ?? '-' }}</td>
                        <td>{{ $existing->semester?->name ?? '-' }}</td>
                        <td>{{ $existing->schoolClass?->name ?? '-' }}</td>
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
