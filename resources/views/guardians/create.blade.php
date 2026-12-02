@extends('layouts.adminlte')

@section('title', 'Tambah Wali')
@section('page_heading', 'Tambah Wali')

@section('content')
<form method="POST" action="{{ route('guardians.store') }}">
    @csrf
    @include('guardians._form')
</form>
@endsection