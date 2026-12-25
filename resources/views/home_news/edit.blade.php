@extends('layouts.adminlte')

@section('title', 'Ubah Berita')
@section('page_heading', 'Ubah Berita Halaman Depan')

@section('content')
<form method="POST" action="{{ route('home-news.update', $homeNews) }}">
    @csrf
    @method('PUT')
    @include('home_news._form', ['news' => $homeNews])
</form>
@endsection
