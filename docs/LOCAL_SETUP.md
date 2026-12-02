# LOCAL_SETUP — SIM-SMK

- Tanggal: 2026-12-02
- Task: Task 0.3 — SQLite readiness
- Status: Siap

## 1. Runtime yang terpakai

| Komponen | Versi/path |
|---|---|
| PHP | 8.3.28 — `C:\laragon\bin\php\8.3.28\php.exe` |
| Composer | 2.10.2 — `C:\laragon\bin\composer\composer.phar` |
| Laravel | 13.44.1 |
| Node | 24.16.0 |
| npm | 11.13.0 |

Di mesin ini `php` dan `composer` belum ada di PATH. Contoh perintah memakai path eksplisit.

```powershell
$php = 'C:\laragon\bin\php\8.3.28\php.exe'
```

## 2. Konfigurasi SQLite

`.env` dan `.env.example`:

```dotenv
DB_CONNECTION=sqlite
DB_FOREIGN_KEYS=true
```

`config/database.php`:

```php
'sqlite' => [
    'driver' => 'sqlite',
    'database' => env('DB_DATABASE', database_path('database.sqlite')),
    'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
    // ...
],
```

Database utama: `database/database.sqlite`. File ini sudah berisi data demo lokal dan **tidak dihapus/ditimpa** saat audit.

Ekstensi PHP aktif:

```text
pdo_sqlite
sqlite3
```

## 3. Pengujian koneksi dan foreign key

Test: `tests/Feature/SqliteReadinessTest.php`

```powershell
& $php artisan test --filter=SqliteReadinessTest
```

Hasil: 3 tests passed, 12 assertions.

Yang diverifikasi:

1. Koneksi default adalah SQLite.
2. Database test memakai `:memory:`.
3. Query `select 1` berhasil.
4. `pragma foreign_keys` menghasilkan `1`.
5. Insert child dengan `parent_id` yang tidak ada ditolak dengan `FOREIGN KEY constraint failed`.
6. Tabel hasil migrasi tersedia di database kosong saat test.

## 4. Migrasi dan rollback pada database demo terpisah

Untuk memenuhi acceptance tanpa menyentuh `database/database.sqlite`, dibuat file demo sementara `database/database.demo.sqlite`, lalu dihapus setelah rollback.

```powershell
$php = 'C:\laragon\bin\php\8.3.28\php.exe'
$demo = Join-Path (Get-Location) 'database\database.demo.sqlite'

if (Test-Path $demo) { throw "Demo DB already exists: $demo" }
New-Item -ItemType File -Path $demo | Out-Null

$env:DB_DATABASE = $demo
try {
    & $php artisan migrate --force
    & $php artisan migrate:rollback --force
} finally {
    Remove-Item Env:\DB_DATABASE -ErrorAction SilentlyContinue
    Remove-Item $demo -Force
}
```

Hasil: 16 migrasi berhasil dijalankan pada database kosong, lalu 16 migrasi berhasil di-rollback. Database utama tidak berubah.

## 5. Reset database demo (manual, opsional)

Hanya lakukan ini jika database demo memang boleh dihapus.

```powershell
Remove-Item database\database.demo.sqlite -Force
& $php artisan migrate --force
& $php artisan db:seed --force
```

Jangan menjalankan perintah di atas pada database yang berisi data penting.

## 6. Build asset

```powershell
npm ci
npm run build
```

Manifest Vite berada di `public/build/manifest.json`. Folder `public/build` diabaikan Git dan harus dibuat ulang pada clone baru.

## 7. Menjalankan aplikasi

```powershell
& $php artisan serve
```

Halaman uji AdminLTE: `http://127.0.0.1:8000/test-layout`.

## 8. Menjalankan seluruh test

```powershell
& $php artisan test
```

Baseline test sebelum perubahan Phase 0: 41 tests / 92 assertions, semua lolos. Lihat `docs/GIT_BASELINE.md` untuk catatan baseline Git dan test terbaru.
