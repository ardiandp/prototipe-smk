# SIM-SMK Execution PRD — Start Here

## Tujuan paket
Paket ini mengubah rancangan SIM-SMK menjadi instruksi implementasi bertahap untuk prototipe fungsional. Gunakan dokumen secara berurutan; jangan langsung meminta coding agent membangun seluruh sistem sekaligus.

## Baseline yang telah disepakati
- Produk: Integrated Sistem Informasi Manajemen SMK.
- Target: satu sekolah, kurang dari 500 siswa.
- Jenjang: X, XI, XII.
- Pembelajaran: hybrid.
- Absensi: per sesi/jam pelajaran.
- Perpustakaan: barcode per eksemplar.
- Teaching Factory: proses produksi.
- Portal siswa dan orang tua: termasuk fase 3.
- Backend: Laravel 13.
- Database prototipe: SQLite.
- UI: Blade + Livewire.
- Theme: AdminLTE yang sudah disediakan pemilik proyek.
- Data: dummy/sintetis.
- Prototipe: fungsi nyata dan tersimpan di database; bukan mockup statis.

## Urutan dokumen
1. `01_PRODUCT_BRIEF.md`
2. `02_TECHNICAL_BASELINE.md`
3. `03_PHASE_0_PROJECT_AUDIT.md`
4. `04_PHASE_1_EXECUTION_PRD.md`
5. `05_PHASE_1_DATABASE_SPEC.md`
6. `06_PHASE_1_UI_SPEC.md`
7. `07_PHASE_1_TASK_BREAKDOWN.md`
8. `08_PHASE_1_TEST_PLAN.md`
9. `09_DUMMY_DATA_SPEC.md`
10. `10_CODING_AGENT_RULES.md`
11. `11_PHASE_2_PRD.md`
12. `12_PHASE_3_PRD.md`
13. `13_PHASE_4_READINESS.md`
14. `PROGRESS.md`

## Aturan eksekusi
- Kerjakan satu task dalam satu waktu.
- Sebelum coding, baca PRD terkait dan periksa kondisi repository.
- Jangan mengasumsikan lokasi file AdminLTE; temukan dari repository aktual.
- Jangan mengganti theme atau menambahkan theme admin baru.
- Jangan membuat migration sebelum desain tabel dan relasinya direview.
- Setelah setiap task: jalankan test relevan, lakukan smoke test, update `PROGRESS.md`, lalu commit.
- Jangan lanjut ke task berikutnya jika acceptance criteria task aktif belum terpenuhi.
- Jika menemukan konflik antara source code dan PRD, laporkan temuan dan usulkan perubahan; jangan mengubah scope diam-diam.

## Definition of prototype
Prototipe dianggap fungsional jika pengguna dapat login sesuai role, menjalankan alur bisnis, menyimpan/mengubah data, melihat hasilnya kembali, dan pengujian memastikan akses yang tidak sah ditolak.
