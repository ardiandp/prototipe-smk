# Product Brief — SIM-SMK

## 1. Visi
Membangun satu aplikasi terintegrasi untuk mengelola proses akademik dan operasional kejuruan SMK, dari data siswa hingga pembelajaran, absensi, perpustakaan, ujian, PKL dan Teaching Factory.

## 2. Pengguna utama
- Administrator sekolah
- Kepala sekolah
- Waka kurikulum
- Waka kesiswaan
- Kepala program keahlian
- Tata usaha
- Guru dan wali kelas
- Pustakawan
- Operator ujian
- Pengelola PKL
- Pengelola Teaching Factory
- Siswa
- Orang tua/wali

## 3. Tujuan produk
1. Mengurangi input data berulang.
2. Menyatukan master siswa, guru, kelas, mapel dan periode akademik.
3. Menghubungkan jadwal dengan absensi per sesi.
4. Mendukung pembelajaran hybrid.
5. Menyediakan penilaian dan rapor yang memiliki proses persetujuan.
6. Mengelola koleksi dan transaksi perpustakaan berbasis barcode.
7. Mendukung CBT yang aman dan dapat dilanjutkan setelah gangguan koneksi.
8. Mencatat kegiatan PKL dan Teaching Factory.
9. Memberikan informasi yang tepat kepada siswa dan orang tua.

## 4. Batasan produk awal
- Single school, bukan multi-tenant.
- Kapasitas di bawah 500 siswa.
- Tidak membangun aplikasi native mobile.
- Tidak mengintegrasikan Dapodik pada prototipe.
- Tidak menggunakan gateway WhatsApp/SMS berbayar.
- Tidak membangun akuntansi penuh.
- Tidak menggunakan data siswa nyata.
- Tidak menganggap prototipe siap produksi.

## 5. Prioritas
Must-have fase 1: authentication, RBAC, master data, struktur akademik, enrollment, penugasan guru, jadwal manual, occurrence, absensi per sesi.
Must-have fase 2: LMS, nilai, rapor, perpustakaan, CBT.
Must-have fase 3: PKL, TEFA, portal siswa/orang tua, optimasi jadwal.
Must-have fase 4: hardening, pengujian integrasi dan migrasi DB.

## 6. Ukuran keberhasilan
- Semua alur fase dapat didemonstrasikan dari UI.
- Data tersimpan di SQLite dan dapat dibaca kembali.
- Tidak ada tombol utama yang hanya dekoratif.
- Role dan data scope ditegakkan di server.
- Seed data konsisten dan dapat di-reset pada database demo.
- Test otomatis mencakup happy path dan akses yang ditolak.
