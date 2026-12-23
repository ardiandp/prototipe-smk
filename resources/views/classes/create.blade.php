@extends('layouts.adminlte')

@section('title', 'Tambah Kelas')
@section('page_heading', 'Tambah Kelas')

@section('content')
<form method="POST" action="{{ route('classes.store') }}">
    @csrf
    @include('classes._form')
</form>
@endsection
