@extends('layouts.adminlte')

@section('title', 'Ubah Mapping Mata Pelajaran')
@section('page_heading', 'Ubah Mapping Mata Pelajaran')

@section('content')
<form method="POST" action="{{ route('curriculum-subjects.update', $curriculumSubject) }}">
    @csrf
    @method('PUT')
    @include('curriculum_subjects._form')
</form>
@endsection
