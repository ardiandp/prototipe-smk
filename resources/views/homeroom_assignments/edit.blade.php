@extends('layouts.adminlte')

@section('title', 'Ubah Wali Kelas')
@section('page_heading', 'Ubah Wali Kelas')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('homeroom-assignments.update', $homeroomAssignment) }}">
            @csrf
            @method('PUT')
            @include('homeroom_assignments._form')
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Penugasan Aktif Lainnya</h3>
            </div>
            <div class="card-body">
                @if ($existingAssignments->isNotEmpty())
                    @include('homeroom_assignments._existing_assignments')
                @else
                    <p class="text-muted mb-0">Tidak ada penugasan wali kelas aktif lain untuk kelas dan tahun ajaran ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
