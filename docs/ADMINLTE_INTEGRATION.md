# ADMINLTE_INTEGRATION — SIM-SMK

- Tanggal: 2026-12-02
- Task: Task 0.2 — AdminLTE inspection
- Theme: AdminLTE 4.10.1 (existing, tidak diganti)
- Root theme: `public/theme/adminlte/`
- Layout Blade: `resources/views/layouts/adminlte.blade.php`
- Halaman uji: `GET /test-layout` → `resources/views/pages/layout-test.blade.php`

## 1. Versi dan identitas theme

Sumber versi: `public/theme/adminlte/package.json`.

```text
name: admin-lte
version: 4.10.1
license: MIT
main: dist/js/adminlte.min.js
module: dist/js/adminlte.esm.js
```

AdminLTE 4 memakai Bootstrap 5 + JavaScript vanilla. Layout lama yang memakai konvensi AdminLTE 3 (`hold-transition sidebar-mini`, `data-widget`, `data-toggle`, `main-sidebar`, `content-wrapper`, Font Awesome `fas`) tidak kompatibel dengan paket ini.

## 2. Peta asset

Semua path di bawah relatif terhadap `public/`.

| Kebutuhan | Path | Status |
|---|---|---|
| CSS utama | `theme/adminlte/dist/css/adminlte.min.css` | Dipakai layout |
| CSS sumber | `theme/adminlte/dist/css/adminlte.css` | Tersedia, sengaja tidak dimuat bersamaan dengan versi min |
| CSS warna tambahan | `theme/adminlte/dist/css/adminlte-colors*.css` | Tersedia, opsional |
| JS utama | `theme/adminlte/dist/js/adminlte.min.js` | Dipakai layout |
| JS ESM | `theme/adminlte/dist/js/adminlte.esm.min.js` | Tersedia, tidak dipakai sementara |
| Gambar avatar | `theme/adminlte/dist/assets/img/user2-160x160.jpg` | Tersedia |
| Logo | `theme/adminlte/dist/assets/img/AdminLTELogo.png` | Tersedia |
| Source SCSS/TS | `theme/adminlte/src/` | Tersedia, tidak diubah |
| Docs theme | `theme/adminlte/docs/` | Tersedia |
| Contoh HTML | `theme/adminlte/dist/index.html` | Referensi struktur v4 |

Path yang **tidak tersedia** dan tidak boleh direferensikan:

- `theme/adminlte/dist/css/skins/_all-skins.min.css`
- `theme/adminlte/dist/js/demo/hover.min.js`
- `theme/adminlte/dist/js/demo/adminlte.min.js`
- `theme/adminlte/plugins/`

## 3. Keputusan integrasi

1. Theme existing dipertahankan; tidak ada theme admin kedua.
2. Layout hanya memuat satu stylesheet AdminLTE (`adminlte.min.css`).
3. Layout hanya memuat satu bundle JS AdminLTE (`adminlte.min.js`).
4. Tidak memuat JS demo, stylesheet skin v3, atau plugin yang tidak tersedia.
5. Tidak menambahkan Font Awesome/Bootstrap Icons melalui CDN atau paket baru pada task ini. Ikon diganti dengan markup teks sederhana agar tidak ada asset 404.
6. Struktur HTML mengikuti AdminLTE 4:
   - `body.layout-fixed.sidebar-expand-lg.bg-body-tertiary`
   - `.app-wrapper`
   - `.app-header.navbar`
   - `.app-sidebar` + `.sidebar-wrapper`
   - `.nav.sidebar-menu` dengan `data-lte-toggle="treeview"`
   - `main.app-main`
   - `.app-content-header`
   - `.app-content`
   - `footer.app-footer`
7. Navbar dan sidebar tetap guest-safe.
8. Logout memakai form `POST` dengan CSRF, bukan link `GET`.
9. Menu yang route-nya belum tersedia disembunyikan dengan `Route::has(...)`.

## 4. Komponen yang dapat dipakai

Dari CSS/JS yang tersedia di theme:

- Layout shell: `app-wrapper`, `app-header`, `app-sidebar`, `app-main`, `app-footer`
- Sidebar: `sidebar-brand`, `sidebar-wrapper`, `sidebar-menu`, `nav-treeview`, `data-lte-toggle="sidebar"`, `data-lte-toggle="treeview"`
- Content: `app-content-header`, `app-content`, `container-fluid`, Bootstrap grid/utility classes
- UI: `card`, `card-header`, `card-body`, `card-title`, `small-box`, `info-box`
- Form/table: Bootstrap 5 classes (`form-control`, `btn`, `table`, `badge`)
- Alert/modal: Bootstrap 5 components yang termasuk dalam bundle CSS
- JS: push menu, treeview, sidebar search, color mode, overlay scrollbar hooks

## 5. Fitur tema dan tabel aplikasi

- Layout AdminLTE menggunakan color mode bawaan AdminLTE 4. Tombol `Terang` dan `Gelap` memakai `data-bs-theme-value` dan pilihan disimpan oleh theme di `localStorage`.
- Sidebar mengikuti tema aktif, bukan dipaksa selalu gelap.
- Tabel berbasis Bootstrap diinisialisasi dengan DataTables Bootstrap 5 dari `resources/js/admin.js`; teks pencarian, pagination, dan pesan tabel menggunakan Bahasa Indonesia.
- DataTables dikemas melalui Vite menggunakan dependency `datatables.net-bs5`. Jalankan `npm run build` setelah perubahan asset.
- Daftar yang memakai DataTables mengambil seluruh hasil query terfilter untuk pencarian/pagination sisi browser; sesuai lingkup prototipe sekolah tunggal.

## 6. Perubahan file

| File | Perubahan |
|---|---|
| `resources/views/layouts/adminlte.blade.php` | Konversi ke struktur AdminLTE 4, perbaikan asset, logout POST, guest-safe |
| `tests/Feature/BaseLayoutTest.php` | Tambah asserts asset aktif, asset usang tidak dimuat, dan logout untuk user login |

Tidak ada file di `public/theme/adminlte/` yang diubah.

## 7. Pengujian

Perintah:

```powershell
$php = 'C:\laragon\bin\php\8.3.28\php.exe'
& $php artisan test --filter=BaseLayoutTest
```

Hasil: 2 tests passed, 12 assertions.

Smoke test manual: `GET /test-layout` menampilkan card “AdminLTE Base Layout Test” menggunakan layout `layouts.adminlte` tanpa error.
