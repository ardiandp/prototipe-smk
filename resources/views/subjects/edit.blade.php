@extends('layouts.adminlte')

@section('title', 'Ubah Mata Pelajaran')
@section('page_heading', 'Ubah Mata Pelajaran')

@section('content')
<form method="POST" action="{{ route('subjects.update', $subject) }}">
    @csrf
    @method('PUT')
    @include('subjects._form')
</form>
@endsection
