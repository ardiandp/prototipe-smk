# LIVEWIRE_INTEGRATION — SIM-SMK

- Tanggal: 2026-12-02
- Task: Resolusi konflik dependency — Livewire
- Status: Selesai
- Versi: `livewire/livewire` v4.4.10
- Kompatibilitas: PHP 8.3.28 dan Laravel 13.44.1

## 1. Keputusan

PRD menetapkan Blade + Livewire, sedangkan repository sebelumnya hanya memakai Blade + Breeze + Alpine. Konflik diselesaikan dengan menambahkan Livewire 4 tanpa mengganti Blade, Breeze, AdminLTE, atau Alpine yang sudah ada.

Perubahan dependency:

```json
"require": {
    "php": "^8.3",
    "laravel/framework": "^13.17",
    "laravel/tinker": "^3.0",
    "livewire/livewire": "^4.4"
}
```

`composer.lock` ikut diperbarui. Tidak ada theme atau package frontend yang diganti.

## 2. Integrasi layout

Layout utama `resources/views/layouts/adminlte.blade.php` sekarang memuat:

```blade
@livewireStyles
...
@livewireScripts
```

AdminLTE tetap memakai satu stylesheet dan satu bundle JS existing:

```text
theme/adminlte/dist/css/adminlte.min.css
theme/adminlte/dist/js/adminlte.min.js
```

Livewire memakai endpoint asset bawaannya sendiri. Tidak ada asset Livewire yang ditambahkan ke `public/theme/adminlte/`.

## 3. Komponen smoke test

Komponen:

- `app/Livewire/PrototypeStatus.php`
- `resources/views/livewire/prototype-status.blade.php`

Komponen ditampilkan di `GET /test-layout` dan memiliki aksi `check()` untuk membuktikan request Livewire berjalan.

## 4. Pengujian

Test: `tests/Feature/LivewireIntegrationTest.php`

```powershell
$php = 'C:\laragon\bin\php\8.3.28\php.exe'
& $php artisan test --filter='LivewireIntegrationTest|BaseLayoutTest'
```

Hasil: 4 tests passed, 20 assertions.

Cakupan:

1. Komponen Livewire dapat dirender.
2. Aksi Livewire mengubah state dan hasil render.
3. Halaman AdminLTE memuat snapshot Livewire.
4. Asset JavaScript Livewire disuntikkan ke halaman.
5. Layout AdminLTE tetap memakai asset theme existing.

## 5. Batasan

- Test yang tersedia adalah feature test server-side; belum ada browser test Dusk.
- Komponen `PrototypeStatus` adalah komponen smoke test, bukan modul bisnis.
- `layouts.app` milik Breeze masih memakai Vite/Alpine. Layout utama aplikasi tetap `layouts.adminlte`.
