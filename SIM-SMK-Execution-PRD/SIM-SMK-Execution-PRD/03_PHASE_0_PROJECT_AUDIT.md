# Phase 0 — Project Audit & Setup

## Tujuan
Memahami repository yang sudah disiapkan sebelum mengubah source code. Fase ini bersifat audit dan konfigurasi awal, bukan membangun fitur bisnis.

## Input
- Repository Laravel 13 yang telah disiapkan.
- AdminLTE theme yang telah disediakan di dalam proyek.
- Lingkungan pengembangan lokal.

## Task 0.1 — Repository inventory
Periksa:
- versi PHP dan Composer;
- versi Laravel;
- dependency terpasang;
- konfigurasi Vite/Mix;
- struktur `app`, `routes`, `resources`, `public`;
- migration dan seeder yang sudah ada;
- status Git dan perubahan lokal.

Output:
- daftar versi aktual;
- daftar dependency relevan;
- ringkasan struktur direktori;
- daftar file yang tidak boleh ditimpa.

Acceptance:
- tidak ada file existing yang dihapus/ditimpa;
- hasil audit ditulis dalam `docs/PROJECT_AUDIT.md`.

## Task 0.2 — AdminLTE inspection
Periksa:
- versi theme;
- lokasi CSS/JS/font/image;
- layout HTML utama;
- plugin yang sudah tersedia;
- apakah theme telah terintegrasi ke Blade.

Output:
- `docs/ADMINLTE_INTEGRATION.md`;
- peta lokasi asset;
- daftar komponen yang dapat dipakai.

Acceptance:
- halaman uji memakai theme existing;
- tidak ada admin theme kedua;
- asset tidak diduplikasi tanpa alasan.

## Task 0.3 — SQLite readiness
- Pastikan ekstensi PDO SQLite aktif.
- Konfigurasikan koneksi SQLite sesuai versi Laravel.
- Pastikan file DB dapat dibuat.
- Pastikan foreign key enforcement aktif.
- Jalankan migration kosong dan rollback pada database demo.
- Jangan menghapus database yang berisi data penting.

Acceptance:
- koneksi berhasil;
- migration kosong berhasil;
- foreign key invalid ditolak dalam test;
- konfigurasi tercatat dalam docs.

## Task 0.4 — Baseline tests and Git
- Jalankan test bawaan.
- Catat hasil sebelum perubahan.
- Buat commit baseline hanya jika working tree dan kebijakan proyek mengizinkan.
- Jangan commit `.env`, credential, atau data lokal.

Acceptance:
- baseline test result dicatat;
- Git status diketahui;
- tidak ada perubahan tidak terkait yang hilang.

## Deliverables
- `docs/PROJECT_AUDIT.md`
- `docs/ADMINLTE_INTEGRATION.md`
- `docs/LOCAL_SETUP.md`
- `PROGRESS.md` diperbarui.

## Exit criteria
Phase 0 selesai jika developer mengetahui kondisi aktual proyek, theme berhasil ditampilkan, SQLite siap, dan baseline test terdokumentasi.
