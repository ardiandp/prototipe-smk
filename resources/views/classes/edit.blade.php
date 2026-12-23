@extends('layouts.adminlte')

@section('title', 'Ubah Kelas')
@section('page_heading', 'Ubah Kelas')

@section('content')
<form method="POST" action="{{ route('classes.update', $schoolClass) }}">
    @csrf
    @method('PUT')
    @include('classes._form')
</form>
@endsection
