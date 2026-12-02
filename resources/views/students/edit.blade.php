@extends('layouts.adminlte')

@section('title', 'Ubah Siswa')
@section('page_heading', 'Ubah Siswa')

@section('content')
<form method="POST" action="{{ route('students.update', $student) }}">
    @csrf
    @method('PUT')
    @include('students._form')
</form>
@endsection