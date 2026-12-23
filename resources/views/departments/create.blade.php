@extends('layouts.adminlte')

@section('title', 'Tambah Jurusan')
@section('page_heading', 'Tambah Jurusan')

@section('content')
<form method="POST" action="{{ route('departments.store') }}">
    @csrf
    @include('departments._form')
</form>
@endsection
