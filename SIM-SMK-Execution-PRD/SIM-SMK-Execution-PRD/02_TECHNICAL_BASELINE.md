# Technical Baseline

## 1. Teknologi
| Layer | Pilihan |
|---|---|
| Backend | Laravel 13 |
| Runtime | PHP 8.3 atau versi minimum resmi Laravel 13 |
| Database prototype | SQLite |
| UI rendering | Blade |
| Interactive UI | Livewire |
| Admin theme | AdminLTE yang sudah tersedia |
| Asset build | Ikuti konfigurasi proyek yang ada |
| Testing | PHPUnit atau Pest sesuai setup repository |
| Version control | Git |

## 2. Aturan kompatibilitas
- Periksa `composer.json`, `composer.lock`, `package.json` dan versi runtime sebelum mengubah dependensi.
- Jangan melakukan upgrade dependency besar tanpa alasan dan persetujuan.
- Jangan menambahkan framework UI baru untuk menggantikan AdminLTE.
- Gunakan migration Laravel yang kompatibel dengan SQLite.
- Uji foreign key enforcement pada koneksi SQLite.
- Hindari SQL khusus MySQL untuk fitur inti.
- Simpan uang sebagai integer satuan terkecil atau decimal yang konsisten; jangan memakai floating point untuk kalkulasi uang.
- Simpan tanggal/waktu secara konsisten dan tampilkan dengan timezone `Asia/Jakarta`.

## 3. Arsitektur aplikasi
Gunakan Laravel conventional structure dengan domain separation secukupnya:
- Models: entity dan relasi.
- Policies: authorization.
- Form Requests atau validasi Livewire: input validation.
- Services/Actions: aturan bisnis lintas model dan transaksi multi-tabel.
- Controllers/Livewire: orchestration dan presentation, bukan tempat menumpuk business logic.
- Jobs/Events hanya jika ada kebutuhan nyata.

Jangan membuat generic repository layer untuk setiap model tanpa manfaat jelas.

## 4. Database
- Satu database SQLite untuk semua modul.
- Shared master data.
- Foreign key untuk relasi penting.
- Unique index untuk kode bisnis.
- Transaksi DB untuk operasi multi-tabel.
- Master yang telah dipakai transaksi dinonaktifkan, bukan dihapus permanen.
- Histori transaksi tidak dihapus.
- Audit log untuk perubahan sensitif.

## 5. AdminLTE integration
1. Temukan lokasi asset yang sudah ada.
2. Periksa layout dan versi AdminLTE.
3. Integrasikan layout Blade tanpa menyalin atau mengganti asset yang tidak perlu.
4. Sidebar dibangun berdasarkan permission.
5. Pertahankan pola komponen visual yang konsisten.
6. Catat lokasi asset dan cara build di dokumentasi proyek setelah audit.

## 6. Security minimum
- Password hashing menggunakan Laravel.
- CSRF protection aktif.
- Validasi server-side.
- Rate limit login.
- Authorization pada route/action/query.
- File upload tervalidasi.
- Jangan expose stack trace atau secret ke UI.
- Jangan kirim kunci jawaban CBT ke browser.
- Jangan mengandalkan menu hiding sebagai authorization.
