@extends('layouts.adminlte')

@section('title', 'Tambah Guru')
@section('page_heading', 'Tambah Guru')

@section('content')
<form method="POST" action="{{ route('teachers.store') }}">
    @csrf
    @include('teachers._form')
</form>
@endsection