<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-SMK - Sistem Informasi Manajemen Sekolah Katolik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }
        .welcome-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            padding: 3rem;
            max-width: 600px;
            margin: 5rem auto;
        }
        .stat-card {
            border: none;
            border-radius: 10px;
            padding: 1.5rem;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #fff, #f0f0f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .fade-in {
            animation: fadeIn 1s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-pattern">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-university me-2"></i>SIM-SMK
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-door-open me-2"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card card-custom fade-in">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-university fa-4x text-primary mb-3"></i>
                        </h1>
                        <h1 class="display-4 fw-bold text-white mb-3">SIM-SMK</h1>
                        <p class="lead text-white-50 mb-4">Sistem Informasi Manajemen Sekolah Katolik</p>
                        <p class="mb-4 text-white-50">
                            Aplikasi manajemen administrasi sekolah berbasis Laravel 13 dengan SQLite, AdminLTE 4, dan Livewire 4.
                        </p>
                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="stat-card">
                                    <div class="-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stat-number">9+</div>
                                    <div class="label">Modul</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="icon-card">
                                    <div class="icon">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <div class="stat-number">28+</div>
                                    <div class="label">Migrasi</div>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('login') }}" class="btn btn-primary w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Aplikasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer mt-auto bg-dark text-white small">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>SIM-SMK</h5>
                    <p>Sistem Informasi Manajemen Sekolah Katolik</p>
                </div>
                <div class="col-md-6">
                    <p class="text-muted small">Versi 1.0 | Dibuat dengan Laravel 13</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fontawesome/6.0.0/js/all.min.js"></script>
</body>
</html>