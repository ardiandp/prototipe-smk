@extends('layouts.adminlte')

@section('title', 'Tambah Ketersediaan Guru')
@section('page_heading', 'Tambah Ketersediaan Guru')

@section('content')
<div class="row">
    <div class="col-lg-9">
        <form method="POST" action="{{ route('teacher-availabilities.store') }}">
            @csrf
            @include('teacher_availabilities._form')
        </form>
    </div>
</div>
@endsection
