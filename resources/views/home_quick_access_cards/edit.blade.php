@extends('layouts.adminlte')

@section('title', 'Ubah Kartu Akses Cepat')
@section('page_heading', 'Ubah Kartu Akses Cepat')

@section('content')
<form method="POST" action="{{ route('home-quick-access-cards.update', $homeQuickAccessCard) }}">
    @csrf
    @method('PUT')
    @include('home_quick_access_cards._form', ['card' => $homeQuickAccessCard])
</form>
@endsection
