<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $pageTitle ?? 'SIM-SMK Prototype')</title>

    <!-- Existing AdminLTE 4 theme; use one compiled stylesheet only. -->
    <link rel="stylesheet" href="{{ asset('theme/adminlte/dist/css/adminlte.min.css') }}">
    @vite('resources/js/admin.js')
    @livewireStyles
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                        <span aria-hidden="true">&#9776;</span>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="{{ url('/') }}" class="nav-link">SIM-SMK</a>
                </li>
                @if (! empty($schoolProfile?->name))
                    <li class="nav-item d-none d-lg-block">
                        <span class="navbar-text">{{ $schoolProfile->name }}</span>
                    </li>
                @endif
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item d-flex align-items-center gap-1 me-2" aria-label="Pilih tema warna">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-theme-value="light" aria-pressed="false">
                        Terang
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-theme-value="dark" aria-pressed="false">
                        Gelap
                    </button>
                </li>
                @auth
                    @if (Route::has('profile.edit'))
                        <li class="nav-item">
                            <a href="{{ route('profile.edit') }}" class="nav-link">{{ auth()->user()->name }}</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link">Log out</button>
                        </form>
                    </li>
                @else
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">Log in</a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </nav>
    <!-- /.navbar -->

    <!-- Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow">
        <div class="sidebar-brand">
            <a href="{{ url('/dashboard') }}" class="brand-link">
                <span class="brand-text fw-light">SIM-SMK</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            @include('layouts.partials.navigation')
        </div>
    </aside>
    <!-- /.sidebar -->

    <!-- Main content -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">@yield('page_heading', $pageTitle ?? 'SIM-SMK')</h1>
                    </div>
                    <div class="col-sm-6">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">@yield('page_heading', $pageTitle ?? 'SIM-SMK')</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Periksa kembali data berikut:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>
    <!-- /.content-wrapper -->

    <!-- Footer -->
    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">SIM-SMK Prototype</div>
        <strong>Copyright &copy; 2026 SIM-SMK.</strong>
    </footer>
</div>
<!-- ./app-wrapper -->

<!-- Existing AdminLTE app bundle; no demo-only scripts. -->
<script src="{{ asset('theme/adminlte/dist/js/adminlte.min.js') }}"></script>
@livewireScripts
</body>
</html>
