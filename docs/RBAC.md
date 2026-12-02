# RBAC — SIM-SMK

- Tanggal: 2026-12-02
- Task: P1-005 — RBAC foundation
- Status: Selesai

## 1. Deliverable

P1-005 mencakup:

- role, permission, dan pivot yang sudah ada;
- policy untuk User, Role, dan Permission;
- gate berbasis permission;
- navigasi sidebar yang hanya menampilkan menu yang diizinkan;
- halaman pengelolaan pengguna, role, dan permission;
- proteksi URL langsung di backend, bukan hanya menyembunyikan menu.

## 2. Permission yang tersedia

| Modul | Permission |
|---|---|
| Pengguna | `view.users`, `create.users`, `update.users`, `delete.users` |
| Role | `view.roles`, `create.roles`, `update.roles`, `delete.roles` |
| Permission | `view.permissions`, `create.permissions`, `update.permissions`, `delete.permissions` |
| Profil sekolah | `view.school-profile`, `update.school-profile` |
| Tahun ajaran | `view.academic-years`, `create.academic-years`, `update.academic-years`, `delete.academic-years` |
| Semester | `view.semesters`, `create.semesters`, `update.semesters`, `delete.semesters` |
| Periode | `manage-closed-periods` |

Permission disimpan di tabel `permissions` dan dihubungkan ke role melalui `permission_role`. User memperoleh permission melalui role di `role_user`.

## 3. Matriks role awal

| Role | Hak awal |
|---|---|
| `admin` | semua permission |
| `principal` | lihat pengguna, profil sekolah, tahun ajaran, semester |
| `curriculum` | lihat profil sekolah, tahun ajaran, semester |
| `teacher` | tidak ada permission pengelolaan |
| `homeroom_teacher` | tidak ada permission pengelolaan |

Role `principal` bersifat read-only pada data operasional. Role `teacher` dan `homeroom_teacher` hanya dapat membuka dashboard sampai modul guru/absensi dibuat.

## 4. Gate dan policy

`AppServiceProvider` mendefinisikan gate dari daftar permission:

```php
Gate::define($ability, fn (User $user): bool => $user->hasPermission($ability));
```

Policy:

- `UserPolicy` — view/create/update/delete pengguna.
- `RolePolicy` — pengelolaan role.
- `PermissionPolicy` — pengelolaan permission.

Pengguna tetap boleh memperbarui profilnya sendiri melalui policy `update`, tetapi route pengelolaan pengguna mewajibkan permission `update.users`. Dengan demikian, user biasa tidak dapat memberi role kepada dirinya sendiri lewat route pengelolaan.

## 5. Navigasi

`resources/views/layouts/partials/navigation.blade.php` memakai `@can` dan `@canany`.

- Menu Pengguna hanya tampil dengan `view.users`.
- Menu Pengaturan hanya tampil jika minimal satu dari `view.school-profile`, `view.roles`, atau `view.permissions` dimiliki.
- Setiap item di dalam Pengaturan diperiksa terpisah.
- Menu dashboard selalu tersedia untuk user login.

Menyembunyikan menu bukan pengganti otorisasi. Setiap route tetap memeriksa policy/gate di controller.

## 6. Route pengelolaan

| Method | URI | Name | Hak |
|---|---|---|---|
| GET | `/users` | `users.index` | `view.users` |
| GET | `/users/{user}/edit` | `users.edit` | `update.users` |
| PUT | `/users/{user}` | `users.update` | `update.users` |
| GET | `/roles` | `roles.index` | `view.roles` |
| GET | `/roles/{role}/edit` | `roles.edit` | `update.roles` |
| PUT | `/roles/{role}` | `roles.update` | `update.roles` |
| GET | `/permissions` | `permissions.index` | `view.permissions` |
| GET | `/permissions/create` | `permissions.create` | `create.permissions` |
| POST | `/permissions` | `permissions.store` | `create.permissions` |
| GET | `/permissions/{permission}/edit` | `permissions.edit` | `update.permissions` |
| PUT | `/permissions/{permission}` | `permissions.update` | `update.permissions` |
| DELETE | `/permissions/{permission}` | `permissions.destroy` | `delete.permissions` |

Semua route berada di middleware `auth` dan `verified`.

## 7. Perubahan skema

Migrasi `2026_12_02_000000_add_slug_and_module_to_rbac_tables.php` menambahkan:

- `roles.slug` nullable unique;
- `permissions.slug` nullable unique;
- `permissions.module` nullable.

Seeder `RolePermissionSeeder` mengisi slug/module dan menyinkronkan permission role secara idempotent.

## 8. Pengujian

Test RBAC:

```powershell
$php = 'C:\laragon\bin\php\8.3.28\php.exe'
& $php artisan test --filter='Rbac'
```

Hasil: 24 tests passed, 63 assertions.

Cakupan utama:

1. User dapat memiliki role dan permission melalui role.
2. Admin dapat melihat pengguna, mengelola role, dan permission.
3. Principal dapat melihat pengguna tetapi tidak dapat mengelola role, permission, atau mengubah pengguna.
4. Teacher tidak melihat menu pengelolaan.
5. Teacher mendapat 403 saat membuka `/users`, `/roles`, atau `/permissions` langsung.
6. Guest diarahkan ke login.
7. Admin dapat mengubah role pengguna dan permission role.
8. Permission yang masih dipakai role tidak dapat dihapus.
9. Admin tidak dapat menonaktifkan akunnya sendiri.

## 9. Batasan

- Halaman pembuatan role baru belum dibuat; role awal berasal dari seeder.
- Penghapusan role belum disediakan; role yang dipakai tidak boleh dihapus sembarangan.
- Permission management belum memiliki audit log.
- Modul siswa, guru, kelas, dan akademik lain belum memiliki permission final sampai modulnya dibuat.
