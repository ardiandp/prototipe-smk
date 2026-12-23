@extends('layouts.adminlte')

@section('title', 'Ubah Enrollment Siswa')
@section('page_heading', 'Ubah Enrollment Siswa')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('class-enrollments.update', $enrollment) }}">
            @csrf
            @method('PUT')
            @include('class_enrollments._form')
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Enrollment Aktif Lainnya</h3>
            </div>
            <div class="card-body">
                @if ($existingEnrollments->isNotEmpty())
                    @include('class_enrollments._existing_enrollments')
                @else
                    <p class="text-muted mb-0">Tidak ada enrollment aktif lain untuk siswa dan periode ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
