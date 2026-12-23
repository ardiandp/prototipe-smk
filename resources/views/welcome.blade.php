<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal SMK ISLAM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        /* ===== HEADER / NAVBAR ===== */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 60px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar .logo-icon {
            width: 45px;
            height: 45px;
        }

        .navbar .logo-text {
            font-size: 1.4rem;
            font-weight: 700;
            color: #0d4a3a;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            gap: 35px;
        }

        .nav-links a {
            font-size: 0.95rem;
            font-weight: 500;
            color: #444;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: #0d4a3a;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #0d4a3a;
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .btn-portal {
            background: #0d4a3a;
            color: #fff;
            padding: 10px 28px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            border: 2px solid #c9a84c;
            transition: all 0.3s;
        }

        .btn-portal:hover {
            background: #c9a84c;
            color: #0d4a3a;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            position: relative;
            min-height: 580px;
            display: flex;
            align-items: center;
            padding: 60px 60px 80px;
            background: linear-gradient(135deg, #f0f7f4 0%, #e8f5e9 50%, #f5f0e0 100%);
            overflow: hidden;
        }

        .hero-ornament-left {
            position: absolute;
            left: -20px;
            top: 0;
            bottom: 0;
            width: 120px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 400'%3E%3Cpath d='M50 0 C20 50, 80 100, 50 150 C20 200, 80 250, 50 300 C20 350, 80 380, 50 400' stroke='%230d4a3a' stroke-width='1' fill='none' opacity='0.15'/%3E%3Cpath d='M30 20 C10 60, 60 80, 30 120 C10 160, 60 180, 30 220 C10 260, 60 280, 30 320 C10 360, 60 380, 30 400' stroke='%23c9a84c' stroke-width='0.8' fill='none' opacity='0.2'/%3E%3Ccircle cx='50' cy='50' r='30' stroke='%230d4a3a' stroke-width='0.5' fill='none' opacity='0.1'/%3E%3Ccircle cx='50' cy='200' r='40' stroke='%230d4a3a' stroke-width='0.5' fill='none' opacity='0.08'/%3E%3C/svg%3E") no-repeat center;
            background-size: contain;
            opacity: 0.6;
        }

        .hero-ornament-right {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 200px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 600'%3E%3Cpath d='M100 0 C60 80, 140 120, 100 200 C60 280, 140 320, 100 400 C60 480, 140 520, 100 600' stroke='%230d4a3a' stroke-width='1.5' fill='none' opacity='0.12'/%3E%3Cpath d='M150 0 C110 60, 190 100, 150 180 C110 260, 190 300, 150 380 C110 460, 190 500, 150 600' stroke='%23c9a84c' stroke-width='1' fill='none' opacity='0.15'/%3E%3Cpath d='M180 0 C140 40, 200 80, 180 140 C140 200, 200 240, 180 300 C140 360, 200 400, 180 460 C140 520, 200 560, 180 600' stroke='%230d4a3a' stroke-width='0.8' fill='none' opacity='0.1'/%3E%3C/svg%3E") no-repeat center;
            background-size: contain;
            opacity: 0.5;
        }

        .hero-content {
            max-width: 550px;
            z-index: 2;
        }

        .hero-content h1 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #0d4a3a;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-content p {
            font-size: 1rem;
            color: #555;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: #0d4a3a;
            color: #fff;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background: #0a3d2f;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13,74,58,0.3);
        }

        .btn-secondary {
            background: #fff;
            color: #0d4a3a;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            border: 2px solid #0d4a3a;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary:hover {
            background: #0d4a3a;
            color: #fff;
            transform: translateY(-2px);
        }

        .hero-image {
            position: absolute;
            right: 60px;
            bottom: 0;
            width: 55%;
            max-width: 750px;
            z-index: 1;
        }

        .hero-image img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        /* Placeholder for hero image */
        .hero-image-placeholder {
            position: absolute;
            right: 60px;
            bottom: 0;
            width: 55%;
            max-width: 750px;
            height: 480px;
            background: linear-gradient(135deg, #c8e6c9 0%, #a5d6a7 100%);
            border-radius: 20px 20px 0 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
            overflow: hidden;
        }

        .hero-image-placeholder .students-illustration {
            text-align: center;
            color: #0d4a3a;
        }

        .hero-image-placeholder .students-illustration i {
            font-size: 4rem;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        .hero-image-placeholder .students-illustration p {
            font-size: 0.9rem;
            opacity: 0.6;
        }

        /* ===== QUICK ACCESS CARDS ===== */
        .quick-access {
            padding: 0 60px;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .quick-access-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .quick-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px 25px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            transition: all 0.3s;
            cursor: pointer;
        }

        .quick-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(13,74,58,0.15);
        }

        .quick-card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .quick-card-icon.blue {
            background: #e3f2fd;
            color: #1565c0;
        }

        .quick-card-icon.green {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .quick-card-icon.teal {
            background: #e0f2f1;
            color: #00695c;
        }

        .quick-card-text h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #0d4a3a;
            margin-bottom: 4px;
        }

        .quick-card-text p {
            font-size: 0.82rem;
            color: #777;
        }

        /* ===== PROGRAM KEAHLIAN ===== */
        .programs {
            padding: 80px 60px;
            text-align: center;
        }

        .programs h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0d4a3a;
            margin-bottom: 40px;
        }

        .programs-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .program-card {
            background: #f0f9f4;
            border-radius: 16px;
            padding: 35px 25px;
            display: flex;
            align-items: flex-start;
            gap: 18px;
            transition: all 0.3s;
            border: 1px solid #dcedc8;
        }

        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(13,74,58,0.1);
        }

        .program-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: #0d4a3a;
            color: #c9a84c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .program-text h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #0d4a3a;
            margin-bottom: 6px;
            text-align: left;
        }

        .program-text p {
            font-size: 0.82rem;
            color: #666;
            line-height: 1.5;
            text-align: left;
        }

        /* ===== BERITA SECTION ===== */
        .news {
            padding: 60px 60px 80px;
            text-align: center;
        }

        .news h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0d4a3a;
            margin-bottom: 40px;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .news-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: all 0.3s;
            text-align: left;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }

        .news-card-image {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #c8e6c9, #a5d6a7);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .news-card-image i {
            font-size: 2.5rem;
            color: #0d4a3a;
            opacity: 0.4;
        }

        .news-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
            color: #fff;
        }

        .news-badge.prestasi {
            background: #c9a84c;
        }

        .news-badge.kegiatan {
            background: #0d4a3a;
        }

        .news-badge.workshop {
            background: #1565c0;
        }

        .news-card-body {
            padding: 20px;
        }

        .news-card-body h3 {
            font-size: 0.95rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .news-card-body .date {
            font-size: 0.78rem;
            color: #999;
            margin-bottom: 12px;
        }

        .news-card-body .read-more {
            font-size: 0.82rem;
            color: #0d4a3a;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: gap 0.3s;
        }

        .news-card-body .read-more:hover {
            gap: 10px;
        }

        /* ===== FOOTER ===== */
        .footer {
            background: #0d4a3a;
            color: #fff;
            padding: 60px 60px 0;
            position: relative;
            overflow: hidden;
        }

        .footer-mosque-bg {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100%;
            opacity: 0.06;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 300'%3E%3Cpath d='M100 300 L100 200 Q100 120 150 100 Q200 80 200 120 L200 300' fill='%23fff'/%3E%3Cpath d='M250 300 L250 180 Q250 100 300 80 Q350 60 350 100 L350 300' fill='%23fff'/%3E%3Cpath d='M400 300 L400 150 Q400 80 450 60 Q500 40 500 80 L500 300' fill='%23fff'/%3E%3Cpath d='M550 300 L550 200 Q550 120 600 100 Q650 80 650 120 L650 300' fill='%23fff'/%3E%3Cpath d='M700 300 L700 160 Q700 90 750 70 Q800 50 800 90 L800 300' fill='%23fff'/%3E%3Cpath d='M850 300 L850 190 Q850 110 900 90 Q950 70 950 110 L950 300' fill='%23fff'/%3E%3Cpath d='M1000 300 L1000 170 Q1000 100 1050 80 Q1100 60 1100 100 L1100 300' fill='%23fff'/%3E%3C/svg%3E") no-repeat bottom center;
            background-size: cover;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            max-width: 1100px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            padding-bottom: 40px;
        }

        .footer-col h4 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #c9a84c;
        }

        .footer-col p,
        .footer-col a {
            font-size: 0.88rem;
            color: rgba(255,255,255,0.8);
            line-height: 2;
            display: block;
            transition: color 0.3s;
        }

        .footer-col a:hover {
            color: #c9a84c;
        }

        .footer-col .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .footer-col .contact-item i {
            color: #c9a84c;
            width: 16px;
        }

        .social-icons {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        .social-icons a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: #fff;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background: #c9a84c;
            color: #0d4a3a;
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding: 20px 0;
            border-top: 1px solid rgba(255,255,255,0.1);
            position: relative;
            z-index: 2;
        }

        .footer-bottom p {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.6);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .navbar {
                padding: 15px 30px;
            }

            .hero {
                padding: 60px 30px 80px;
                flex-direction: column;
                text-align: center;
            }

            .hero-content {
                max-width: 100%;
            }

            .hero-content h1 {
                font-size: 2.2rem;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-image-placeholder {
                position: relative;
                right: auto;
                width: 100%;
                max-width: 100%;
                height: 300px;
                margin-top: 30px;
            }

            .quick-access,
            .programs,
            .news {
                padding-left: 30px;
                padding-right: 30px;
            }

            .footer {
                padding: 60px 30px 0;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                flex-wrap: wrap;
                gap: 15px;
                padding: 15px 20px;
            }

            .nav-links {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero-content h1 {
                font-size: 1.8rem;
            }

            .quick-access-grid,
            .programs-grid,
            .news-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .quick-access {
                margin-top: -30px;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-content {
            animation: fadeInUp 0.8s ease-out;
        }

        .quick-card,
        .program-card,
        .news-card {
            animation: fadeInUp 0.6s ease-out both;
        }

        .quick-card:nth-child(1) { animation-delay: 0.1s; }
        .quick-card:nth-child(2) { animation-delay: 0.2s; }
        .quick-card:nth-child(3) { animation-delay: 0.3s; }

        .program-card:nth-child(1) { animation-delay: 0.1s; }
        .program-card:nth-child(2) { animation-delay: 0.2s; }
        .program-card:nth-child(3) { animation-delay: 0.3s; }

        .news-card:nth-child(1) { animation-delay: 0.1s; }
        .news-card:nth-child(2) { animation-delay: 0.2s; }
        .news-card:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <div class="logo">
            <svg class="logo-icon" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M25 5 C25 5, 10 15, 10 28 C10 36, 17 42, 25 42 C33 42, 40 36, 40 28 C40 15, 25 5, 25 5Z" fill="#0d4a3a"/>
                <path d="M25 10 C25 10, 15 18, 15 28 C15 34, 20 38, 25 38" fill="#c9a84c"/>
                <path d="M18 22 Q25 18 32 22 Q25 26 18 22Z" fill="#c9a84c"/>
                <circle cx="35" cy="12" r="5" fill="#c9a84c"/>
                <path d="M33 10 Q35 8 37 10 Q35 12 33 10Z" fill="#0d4a3a"/>
            </svg>
            <span class="logo-text">SMK ISLAM</span>
        </div>
        <ul class="nav-links">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#tentang">Tentang Kami</a></li>
            <li><a href="#jurusan">Jurusan</a></li>
            <li><a href="#berita">Berita</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>
        <a href="{{ route('login') }}" class="btn-portal">Portal Login</a>
    </nav>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero" id="beranda">
        <div class="hero-ornament-left"></div>
        <div class="hero-ornament-right"></div>

        <div class="hero-content">
            <h1>Membangun Generasi Unggul, Beriman, dan Terampil.</h1>
            <p>Selamat datang di Portal Digital SMK ISLAM.<br>Pusat pembelajaran, informasi, dan pengembangan karir siswa.</p>
            <div class="hero-buttons">
                <a href="#" class="btn-primary">Daftar Sekarang</a>
                <a href="#" class="btn-secondary">
                    <i class="fas fa-play-circle"></i> Litan Video Profil
                </a>
            </div>
        </div>

        <div class="hero-image-placeholder">
            <div class="students-illustration">
                <i class="fas fa-users"></i>
                <p>[Foto Siswa-siswi SMK ISLAM]</p>
            </div>
        </div>
    </section>

    <!-- ===== QUICK ACCESS ===== -->
    <section class="quick-access">
        <div class="quick-access-grid">
            <div class="quick-card">
                <div class="quick-card-icon blue">
                    <i class="fas fa-laptop"></i>
                </div>
                <div class="quick-card-text">
                    <h3>E-Learning</h3>
                    <p>Akses materi dar tagas online</p>
                </div>
            </div>
            <div class="quick-card">
                <div class="quick-card-icon green">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="quick-card-text">
                    <h3>Perpustakaan Digital</h3>
                    <p>Jelajah ribuan buku dan jurnal</p>
                </div>
            </div>
            <div class="quick-card">
                <div class="quick-card-icon teal">
                    <i class="fas fa-user-chart"></i>
                </div>
                <div class="quick-card-text">
                    <h3>Hasberaed Siswa</h3>
                    <p>Cers nilai, absensi, dan jadwal</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== PROGRAM KEAHLIAN ===== -->
    <section class="programs" id="jurusan">
        <h2>Program Keahlian Unggulan</h2>
        <div class="programs-grid">
            <div class="program-card">
                <div class="program-icon">
                    <i class="fas fa-server"></i>
                </div>
                <div class="program-text">
                    <h3>Teknik Komputer dan Jaringan</h3>
                    <p>Fokus pada infrastruktur IT dan pemrograman</p>
                </div>
            </div>
            <div class="program-card">
                <div class="program-icon">
                    <i class="fas fa-calculator"></i>
                </div>
                <div class="program-text">
                    <h3>Akuntansi dan Keuangan Lembaga</h3>
                    <p>Mempelajari pembukuan dan manajemen finansial</p>
                </div>
            </div>
            <div class="program-card">
                <div class="program-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="program-text">
                    <h3>Manajemen Perkantoran</h3>
                    <p>Menciptak tenaga administrasi profesional</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== BERITA ===== -->
    <section class="news" id="berita">
        <h2>Berita dan Pengumuman Terbaru</h2>
        <div class="news-grid">
            <div class="news-card">
                <div class="news-card-image">
                    <span class="news-badge prestasi">Prestasi</span>
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="news-card-body">
                    <h3>Lomba Kompetensi Siswa Tingkat Nasional</h3>
                    <p class="date">12 Mei 2024</p>
                    <a href="#" class="read-more">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="news-card">
                <div class="news-card-image">
                    <span class="news-badge kegiatan">Kegiatan</span>
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="news-card-body">
                    <h3>Wisuda dan Pelepasan Angkatan ke-15</h3>
                    <p class="date">05 Mei 2024</p>
                    <a href="#" class="read-more">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="news-card">
                <div class="news-card-image">
                    <span class="news-badge workshop">Workshop</span>
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div class="news-card-body">
                    <h3>Workshop Kewirausahaan Islami</h3>
                    <p class="date">28 April 2024</p>
                    <a href="#" class="read-more">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer" id="kontak">
        <div class="footer-mosque-bg"></div>
        <div class="footer-content">
            <div class="footer-col">
                <h4>Kontak Kami</h4>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Jl. Pendidikan No. 45, Jakarta</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>+62 21 555 0199</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@smkislam.sch.id</span>
                </div>
            </div>
            <div class="footer-col">
                <h4>Tautan Cepat</h4>
                <a href="#">PPDB Online</a>
                <a href="#">E-Learning</a>
                <a href="#">Alumni</a>
                <a href="#">Karir</a>
            </div>
            <div class="footer-col">
                <h4>Ikuti Kami</h4>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 SMK ISLAM. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

</body>
</html>