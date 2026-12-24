@extends('layouts.adminlte')

@section('title', 'Ubah Ketersediaan Guru')
@section('page_heading', 'Ubah Ketersediaan Guru')

@section('content')
<div class="row">
    <div class="col-lg-9">
        <form method="POST" action="{{ route('teacher-availabilities.update', $teacherAvailability) }}">
            @csrf
            @method('PUT')
            @include('teacher_availabilities._form')
        </form>
    </div>
</div>
@endsection
