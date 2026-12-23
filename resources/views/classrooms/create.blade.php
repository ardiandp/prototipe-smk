@extends('layouts.adminlte')

@section('title', 'Tambah Ruang')
@section('page_heading', 'Tambah Ruang')

@section('content')
<form method="POST" action="{{ route('classrooms.store') }}">
    @csrf
    @include('classrooms._form')
</form>
@endsection
