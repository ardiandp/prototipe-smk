@extends('layouts.adminlte')

@section('title', 'Ubah Ruang')
@section('page_heading', 'Ubah Ruang')

@section('content')
<form method="POST" action="{{ route('classrooms.update', $classroom) }}">
    @csrf
    @method('PUT')
    @include('classrooms._form')
</form>
@endsection
