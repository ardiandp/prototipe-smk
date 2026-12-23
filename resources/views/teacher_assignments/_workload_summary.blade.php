@if ($workloadSummary->isNotEmpty())
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Guru</th>
                    <th class="text-center">Penugasan</th>
                    <th class="text-end">Total Jam/Minggu</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($workloadSummary as $row)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $row['teacher']?->full_name ?? '-' }}</div>
                            <div class="small text-muted font-monospace">{{ $row['teacher']?->employee_number ?? '-' }}</div>
                        </td>
                        <td class="text-center">{{ $row['assignments_count'] }}</td>
                        <td class="text-end fw-semibold">{{ $row['total_hours'] }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="2" class="text-end">Total Jam/Minggu</th>
                    <th class="text-end">{{ $workloadSummary->sum('total_hours') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
@else
    <p class="text-muted mb-0">Belum ada penugasan guru aktif untuk ditampilkan pada ringkasan beban.</p>
@endif
