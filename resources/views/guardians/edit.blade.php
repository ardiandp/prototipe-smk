@extends('layouts.adminlte')

@section('title', 'Ubah Wali')
@section('page_heading', 'Ubah Wali')

@section('content')
<form method="POST" action="{{ route('guardians.update', $guardian) }}">
    @csrf
    @method('PUT')
    @include('guardians._form')
</form>
@endsection