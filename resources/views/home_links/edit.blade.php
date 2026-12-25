@extends('layouts.adminlte')

@section('title', 'Ubah Tautan')
@section('page_heading', 'Ubah Tautan Halaman Depan')

@section('content')
<form method="POST" action="{{ route('home-links.update', $homeLink) }}">
    @csrf
    @method('PUT')
    @include('home_links._form', ['link' => $homeLink])
</form>
@endsection
