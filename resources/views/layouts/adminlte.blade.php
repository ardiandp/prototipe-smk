<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIM-SMK Prototype</title>

    <!-- AdminLTE CSS -->
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('theme/adminlte/dist/css/adminlte.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/adminlte/dist/css/skins/_all-skins.min.css') }}">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-scroll">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a class="nav-link" href="{{ url('/') }}">SIM-SMK</a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                    <i class="nav-icon fas fa-user"></i>
                    <p>
                        {{ auth()->user()?->name ?? 'User' }}
                    </p>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="user-body">
                        <div class="row">
                            <div class="col-8 text-ellipsis">
                                <span class="dropdown-item-text">{{ auth()->user()?->name ?? 'User' }}</span>
                            </div>
                            <div class="col-4 pr-0">
                                <a href="{{ route('logout') }}" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Log out
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->
        <!-- Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="{{ url('/dashboard') }}" class="brand-link">
                <span class="brand-text">SIM-SMK</span>
            </a>
            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="{{ asset('theme/adminlte/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="{{ url('/profile') }}" class="d-block">{{ auth()->user()?->name ?? 'User' }}</a>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-flex-column nav-child-indent nav-sm-2" data-widget="tree" role="menu" data-accordion="false">
                        <li class="nav-item">
                            <a href="{{ url('/dashboard') }}" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-graduate"></i>
                                <p>Siswa</p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if(Route::has('students.index'))
                                <li class="nav-item">
                                    <a href="{{ route('students.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-user"></i>
                                        <p>Data Siswa</p>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-chalkboard-teacher"></i>
                                <p>Guru</p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if(Route::has('teachers.index'))
                                <li class="nav-item">
                                    <a href="{{ route('teachers.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-chalkboard-teacher"></i>
                                        <p>Data Guru</p>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-chalkboard"></i>
                                <p>Kelas</p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if(Route::has('classes.index'))
                                <li class="nav-item">
                                    <a href="{{ route('classes.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-chalkboard"></i>
                                        <p>Data Kelas</p>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
            <!-- /.sidebar -->
        </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>{{ $pageTitle ?? 'SIM-SMK' }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">{{ $pageTitle ?? 'SIM-SMK' }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <strong>Copyright &copy; 2026 <a href="https://smk.example.com">SIM-SMK</a>.</strong>
        All rights reserved.
        <div class="float-right d-none d-sm-block">
            <b>Version</b> 1.0.0
        </div>
    </footer>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- AdminLTE App -->
<script src="{{ asset('theme/adminlte/dist/js/adminlte.min.js') }}"></script>

<!-- AdminLTE for demo purposes only: You can remove these 2 lines if your own JS build adminlte -->
<script src="{{ asset('theme/adminlte/dist/js/demo/hover.min.js') }}"></script>
<script src="{{ asset('theme/adminlte/dist/js/demo/adminlte.min.js') }}"></script>
</body>
</html>
