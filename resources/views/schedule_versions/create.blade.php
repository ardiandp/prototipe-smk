@extends('layouts.adminlte')

@section('title', 'Tambah Versi Draft')
@section('page_heading', 'Tambah Versi Draft')

@section('content')
<div class="row">
    <div class="col-lg-9">
        <form method="POST" action="{{ route('schedule-versions.store') }}">
            @csrf
            @include('schedule_versions._form')
        </form>
    </div>
</div>
@endsection
