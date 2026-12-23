@extends('layouts.adminlte')

@section('title', 'Ubah Jurusan')
@section('page_heading', 'Ubah Jurusan')

@section('content')
<form method="POST" action="{{ route('departments.update', $department) }}">
    @csrf
    @method('PUT')
    @include('departments._form')
</form>
@endsection
