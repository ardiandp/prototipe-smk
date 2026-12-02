@extends('layouts.adminlte')

@section('title', 'Ubah Semester')
@section('page_heading', 'Ubah Semester')

@section('content')
<form method="POST" action="{{ route('semesters.update', $semester) }}">
    @csrf
    @method('PUT')
    @include('semesters._form')
</form>
@endsection
