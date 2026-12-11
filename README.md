# TP Modul 13 — To Do List

Aplikasi pengelolaan tugas dengan Laravel 12, Eloquent, Blade, MySQL, dan Bootstrap 6. CRUD hanya tersedia setelah pengguna masuk. Setiap pengguna memiliki daftar tugas sendiri.

## Instalasi

1. Siapkan PHP 8.2 atau lebih baru dengan ekstensi `pdo_mysql`, Composer, dan MySQL. Masuk ke folder `task-management` dan jalankan `composer install`.
2. Di phpMyAdmin, MySQL Workbench, atau klien MySQL, buat database dengan perintah berikut.

   ```sql
   CREATE DATABASE IF NOT EXISTS task_management
       CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Salin `.env.example` ke `.env` jika file `.env` belum ada. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` dengan pengaturan MySQL Anda. Nama database bawaan adalah `task_management`.
4. Buat kunci aplikasi, jalankan migrasi, dan nyalakan aplikasi.

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

5. Buka [aplikasi lokal](http://127.0.0.1:8000), pilih **Daftar**, lalu buat akun. Jika sudah memiliki akun, gunakan **Masuk**.

Aset CSS Bootstrap 6.0.0-alpha.2 tersimpan di direktori `public`. Aplikasi dapat dijalankan tanpa instalasi npm. [Rilis resmi Bootstrap 6 Alpha 2](https://blog.getbootstrap.com/2026/11/23/bootstrap-6-alpha-2/)

## Implementasi

- Model `Task` menggunakan atribut `fillable` untuk `name`, `description`, dan `status`. Relasi Eloquent dari `User` mengisi `user_id` dan membatasi akses ke tugas milik akun yang sedang masuk.
- Migrasi membuat ID auto increment, kolom nama dan deskripsi, enum `pending` dan `completed` dengan default `pending`, serta `created_at` dan `updated_at`.
- `TaskController` menangani CRUD. `TaskRequest` memvalidasi nama, deskripsi, dan pilihan status. Form Blade menggunakan token CSRF dan penyamaran metode untuk permintaan PUT dan DELETE.
- Middleware `auth:sanctum` melindungi semua rute di bawah ini. Autentikasi di browser menggunakan sesi Laravel.

| Metode | Rute | Method controller |
| --- | --- | --- |
| GET | `/` | `index` |
| POST | `/tasks` | `store` |
| GET | `/tasks/{id}/edit` | `edit` |
| PUT | `/tasks/{id}` | `update` |
| DELETE | `/tasks/{id}` | `delete` |

## Hasil pengujian

Tangkapan layar berikut diambil dari aplikasi yang dijalankan dengan MySQL 8.0.

1. [Pengunjung diarahkan ke halaman masuk](screenshot/01-masuk.png)
2. [Daftar tugas kosong](screenshot/02-daftar-kosong.png)
3. [Validasi isian wajib](screenshot/03-validasi.png)
4. [Tugas baru berstatus pending dan pesan sukses](screenshot/04-tambah.png)
5. [Form edit dengan pilihan status](screenshot/05-edit.png)
6. [Tugas yang diperbarui berstatus completed](screenshot/06-perbarui.png)
7. [Pesan sukses setelah tugas dihapus](screenshot/07-hapus.png)
8. [Tampilan daftar pada layar seluler](screenshot/08-seluler.png)

Jalankan `php artisan test` untuk menguji CRUD, pengalihan pengunjung, validasi, dan pembatasan akses antarakun. Pengujian otomatis memakai SQLite dalam memori, sehingga memerlukan ekstensi `pdo_sqlite`.
