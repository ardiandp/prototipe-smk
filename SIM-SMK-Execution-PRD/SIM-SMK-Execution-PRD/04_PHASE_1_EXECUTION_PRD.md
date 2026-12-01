# Phase 1 — Academic Foundation Execution PRD

## 1. Tujuan
Membangun fondasi operasional akademik yang berfungsi end-to-end pada prototipe Laravel + SQLite.

## 2. Modul dan urutan dependency
1. Application shell dan layout.
2. Authentication.
3. RBAC dan data scope.
4. Profil sekolah dan periode akademik.
5. Master siswa dan wali.
6. Master guru.
7. Struktur organisasi akademik.
8. Mata pelajaran dan kurikulum.
9. Enrollment dan wali kelas.
10. Teacher assignment.
11. Konfigurasi hari dan slot.
12. Penjadwalan manual.
13. Schedule version dan publication.
14. Schedule occurrence.
15. Absensi per occurrence.
16. Dashboard dan laporan.

## 3. Functional requirements

### F1 Authentication
- Login/logout.
- Akun aktif/nonaktif.
- Password hashing.
- Demo accounts dari seeder.
- Reset password boleh disederhanakan untuk prototipe lokal; jangan membuat alur email palsu seolah terintegrasi.

### F2 RBAC
- User dapat memiliki beberapa role.
- Role memiliki permission.
- Permission memeriksa aksi spesifik.
- Policy dan query scope membatasi data.
- Admin dapat mengelola role/permission.
- Kepala sekolah read-only untuk data operasional kecuali hak khusus.

### F3 School and academic period
- Profil sekolah.
- Tahun ajaran dengan tanggal mulai/akhir dan status.
- Semester terhubung dengan tahun ajaran.
- Periode aktif ditentukan dengan aturan konsisten.
- Periode ditutup tidak diedit tanpa permission khusus.

### F4 Student and guardian
- CRUD siswa.
- NIS wajib unik.
- NISN opsional dan unik bila diisi.
- Status aktif, lulus, pindah, nonaktif.
- Profil wali.
- Relasi many-to-many siswa-wali.
- Penanda wali utama dan hubungan keluarga.
- Satu akun wali dapat terkait beberapa siswa.

### F5 Teacher
- CRUD guru.
- Nomor pegawai internal unik bila diisi.
- Status aktif/nonaktif.
- User account optional.
- Kompetensi guru dapat ditambahkan.

### F6 Academic structure
- Jurusan/departemen.
- Konsentrasi keahlian.
- Tingkat X, XI, XII.
- Kelas/rombel.
- Ruang teori, lab, bengkel.
- Mata pelajaran.
- Kurikulum dan mapping mapel.
- Alokasi jam per minggu.

### F7 Enrollment
- Siswa ditempatkan ke kelas per tahun ajaran.
- Simpan tanggal mulai/akhir dan status.
- Histori perpindahan kelas tidak ditimpa.
- Validasi satu enrollment aktif pada periode yang sama.
- Enrollment kelas menentukan daftar peserta absensi.

### F8 Teacher assignment
- Guru ditugaskan ke mapel, kelas, periode.
- Simpan alokasi jam.
- Assignment dapat diaktifkan/nonaktifkan.
- Assignment valid menjadi sumber jadwal dan learning class fase 2.

### F9 Timetable configuration
- Hari sekolah.
- Slot jam pelajaran.
- Waktu mulai dan selesai.
- Tipe slot: lesson, break, ceremony, other.
- Ketersediaan guru.
- Ruang dan kapasitas.

### F10 Manual schedule
- Buat jadwal draft dari teacher assignment.
- Tentukan hari, slot awal/akhir dan ruang.
- Validasi bentrok guru, kelas dan ruang.
- Validasi slot aktif dan bukan break.
- Validasi kapasitas ruang.
- Jadwal draft dapat diedit.
- Jadwal yang valid dapat dipublikasikan oleh role berwenang.
- Perubahan jadwal published menghasilkan versi baru atau change log.

### F11 Schedule occurrence
- Jadwal mingguan menghasilkan sesi aktual pada tanggal kalender.
- Occurrence menyimpan tanggal, waktu, guru, kelas dan ruang aktual.
- Occurrence dapat dibatalkan dengan alasan.
- Histori occurrence lampau tidak berubah ketika template diubah.
- Pembuatan occurrence harus idempotent agar tidak menghasilkan duplikasi.

### F12 Lesson attendance
- Guru melihat sesi hari ini.
- Guru hanya membuka occurrence yang menjadi tugasnya.
- Daftar siswa berasal dari enrollment yang berlaku pada tanggal sesi.
- Status: present, sick, permitted, absent, late, excused.
- Satu record per student per occurrence.
- Submit absensi mengunci pengeditan normal.
- Koreksi memerlukan alasan dan approval.
- Wali kelas melihat rekap kelas.
- Dashboard menunjukkan sesi yang belum diabsen.

### F13 Dashboard and reporting
Admin: jumlah siswa, guru, kelas, jadwal hari ini, absensi belum lengkap.
Kurikulum: jadwal, assignment, konflik draft.
Guru: jadwal pribadi dan sesi belum diabsen.
Kepala sekolah: ringkasan read-only.
Laporan dapat difilter berdasarkan tahun ajaran, semester, kelas, tanggal dan status.

## 4. Hard business rules
- NIS unik.
- NISN unik jika diisi.
- Siswa tidak boleh mempunyai dua enrollment aktif yang overlap dalam periode yang sama.
- Guru tidak boleh mempunyai dua jadwal overlap.
- Kelas tidak boleh mempunyai dua jadwal overlap.
- Ruang tidak boleh digunakan dua jadwal overlap.
- Jadwal published harus lolos validasi.
- Absensi harus terkait occurrence.
- Satu siswa satu attendance per occurrence.
- Guru hanya dapat mengisi sesi yang ditugaskan.
- Perubahan data historis dicatat.
- Deaktivasi master tidak menghapus transaksi.

## 5. Non-functional
- SQLite foreign key aktif.
- Pagination untuk daftar.
- Search/filter server-side.
- Validation errors jelas.
- Empty/loading/error states.
- Semua route dan action dilindungi.
- Audit untuk publish schedule dan koreksi absensi.
- Tampilan responsif.

## 6. Definition of Done
- Seluruh task Phase 1 selesai.
- Seed data dapat dibuat dari database kosong.
- Jadwal manual dapat dibuat dan dipublikasikan.
- Konflik jadwal ditolak dengan pesan yang dapat dipahami.
- Occurrence dapat dihasilkan tanpa duplikasi.
- Guru dapat mengisi absensi per sesi.
- Wali kelas dapat melihat rekap.
- Test happy path dan negative authorization lulus.
- Demo guide fase 1 dapat dijalankan.
