@extends('layouts.adminlte')

@section('title', 'Tambah Siswa')
@section('page_heading', 'Tambah Siswa')

@section('content')
<form method="POST" action="{{ route('students.store') }}">
    @csrf
    @include('students._form')
</form>
@endsection