@extends('layouts.adminlte')

@section('title', 'Ubah Penugasan Guru')
@section('page_heading', 'Ubah Penugasan Guru')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('teacher-assignments.update', $assignment) }}">
            @csrf
            @method('PUT')
            @include('teacher_assignments._form')
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Ringkasan Beban Guru</h3>
            </div>
            <div class="card-body">
                <p class="small text-muted">Total jam per minggu dihitung dari penugasan berstatus aktif.</p>
                @include('teacher_assignments._workload_summary')
            </div>
        </div>
    </div>
</div>
@endsection
