@extends('layouts.adminlte')

@section('title', 'Ubah Tahun Ajaran')
@section('page_heading', 'Ubah Tahun Ajaran')

@section('content')
<form method="POST" action="{{ route('academic-years.update', $academicYear) }}">
    @csrf
    @method('PUT')
    @include('academic_years._form')
</form>
@endsection
