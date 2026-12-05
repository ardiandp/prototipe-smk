@extends('layouts.adminlte')

@section('title', 'Ubah Guru')
@section('page_heading', 'Ubah Guru')

@section('content')
<form method="POST" action="{{ route('teachers.update', $teacher) }}">
    @csrf
    @method('PUT')
    @include('teachers._form')
</form>
@endsection