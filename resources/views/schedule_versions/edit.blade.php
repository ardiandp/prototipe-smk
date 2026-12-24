@extends('layouts.adminlte')

@section('title', 'Ubah Versi Draft')
@section('page_heading', 'Ubah Versi Draft')

@section('content')
<div class="row">
    <div class="col-lg-9">
        <form method="POST" action="{{ route('schedule-versions.update', $scheduleVersion) }}">
            @csrf
            @method('PUT')
            @include('schedule_versions._form')
        </form>
    </div>
</div>
@endsection
