@extends('layouts.adminlte')

@section('title', 'Nilai Rapor')
@section('page_heading', 'Nilai Rapor')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-file-medical me-2"></i> Nilai Raport</h4>
                    <a href="{{ route('report_cards.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-2"></i>Buat Raport
                    </a>
                    <a href="{{ route('report_cards.publishAll') }}" class="btn btn-success btn-sm" style="display: none;" id="publishAllBtn">
                        <i class="fas fa-cloud-download me-2"></i>Diterbitkan Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Tahun Akademik</th>
                                    <th>Semester</th>
                                    <th>Status</th>
                                    <th>Diterbitkan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reportCards as $reportCard)
                                <tr>
                                    <td>{{ $reportCard->student->full_name }}</td>
                                    <td>{{ $reportCard->class->name }}</td>
                                    <td>{{ $reportCard->academicYear->name }}</td>
                                    <td>{{ $reportCard->semester->name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $reportCard->status == 'published' ? 'success' : 'info' }}">
                                            {{ ucfirst($reportCard->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $reportCard->published_at ? $reportCard->published_at->format('d F Y') : 'Belum diterbitkan' }}</td>
                                    <td>
                                        @if($reportCard->status === 'draft')
                                        <a href="{{ route('report_cards.publish', $reportCard->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-cloud-download me-1"></i>Diterbitkan
                                        </a>
                                        @endif
                                        <a href="{{ route('report_cards.show', $reportCard->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>Lihat
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        // Initialize report card scripts
        // Show publish button when there are draft report cards
        var draftCount = $("tbody tr").filter(function() {
            return $(this).find("td:last-child").text() === "Belum diterbitkan";
        }).length;
        if (draftCount > 0) {
            $("#publishAllBtn").show();
        }
    });
</script>
@endpush