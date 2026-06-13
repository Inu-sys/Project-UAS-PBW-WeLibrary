# WeLibrary

Website Perpustakaan Online yang dapat dibaca secara gratis, dibuat sebagai proyek UAS mata kuliah Pemrograman Berbasis Web (PBW).

---

## Daftar Anggota Kelompok

Ibnu Aziiz Wan Hanafi | [@Inu-sys](https://github.com/Inu-sys) |
Indyra Putri Pratama | [@indyrapp](https://github.com/indyrapp) |

---

## Deskripsi dan Tujuan Website

**WeLibrary** adalah aplikasi web perpustakaan digital yang memungkinkan pengguna mengakses dan mencari koleksi buku secara online. Website ini menyediakan fitur manajemen buku, kategori, penulis, dan pengguna sehingga memudahkan pengelolaan perpustakaan dalam satu sistem terintegrasi. Selain itu, admin dapat menambah, mengubah, dan menghapus data buku serta mengunggah file buku digital yang dapat diakses oleh pengguna.

**Tujuan website ini adalah:**

- Mempermudah pengguna dalam mencari dan mengakses koleksi buku secara online.
- Menyediakan informasi buku yang dapat diakses kapan saja melalui website.
- Memudahkan administrator dalam mengelola data buku, kategori, penulis, dan pengguna.
- Menyediakan sistem perpustakaan digital yang lebih efisien dibandingkan pengelolaan secara manual.
- Mendukung penyimpanan dan pengelolaan buku digital dalam satu sistem yang terintegrasi.

---

## Fitur-Fitur Utama Website

### Untuk Pelanggan

- **Registrasi Akun** — Pengguna dapat membuat akun baru untuk mengakses fitur perpustakaan digital.
- **Halaman Beranda** — Menampilkan daftar koleksi buku yang tersedia beserta informasi singkat setiap buku.
- **Pencarian Buku** — Pengguna dapat mencari buku berdasarkan judul, kategori, atau penulis.
- **Akses Buku Digital** — Pengguna dapat membaca atau mengunduh file buku yang tersedia pada sistem.
- **Logout** — Pengguna dapat keluar dari akun setelah selesai menggunakan website.

### Untuk Admin

- **Dashboard Admin** — Menampilkan menu utama untuk mengelola seluruh data pada sistem.
- **Manajemen Buku** — Admin dapat menambah, mengubah, dan menghapus data buku beserta file dan cover buku.
- **Manajemen Kategori** — Admin dapat mengelola kategori yang digunakan untuk mengelompokkan buku.
- **Manajemen Penulis** — Admin dapat menambah, mengubah, dan menghapus data penulis.
- **Manajemen Pengguna** — Admin dapat melihat dan mengelola data pengguna yang terdaftar pada sistem.
- **Upload Buku Digital** — Admin dapat mengunggah file buku digital dan gambar sampul buku ke dalam sistem.

### Sistem Autentikasi

- Login berbasis session dengan role: **User** dan **Admin**
- Redirect otomatis sesuai role setelah login

---

## Struktur Project

```
WeLibrary/
│
├── index.php              # Halaman utama website
├── login.php              # Halaman login pengguna
├── register.php           # Halaman registrasi pengguna
├── logout.php             # Proses logout pengguna
├── search.php             # Halaman pencarian buku
├── admin.php              # Dashboard admin
├── author.php             # Halaman manajemen penulis
├── category.php           # Halaman manajemen kategori
├── db_conn.php            # Konfigurasi koneksi database
│
├── php/                   # Logic backend aplikasi
│   ├── auth.php           # Proses autentikasi pengguna
│   ├── access.php         # Pengaturan hak akses pengguna
│   ├── func-book.php      # Fungsi CRUD buku
│   ├── func-author.php    # Fungsi CRUD penulis
│   ├── func-category.php  # Fungsi CRUD kategori
│   ├── func-user.php      # Fungsi CRUD pengguna
│   ├── add-book.php       # Proses tambah buku
│   ├── edit-book.php      # Proses edit buku
│   └── delete-book.php    # Proses hapus buku
│
├── uploads/               # File yang diunggah ke sistem
│   ├── cover/             # Gambar sampul buku
│   └── files/             # File buku digital (PDF)
│
├── css/
│   └── style.css          # Custom stylesheet website
│
├── img/                   # Gambar dan aset website
│   ├── search.png
│   ├── empty.png
│   └── lainnya
│
├── database/
│   ├── DB.sql             # Struktur database
│   └── online_library.sql # Backup database
│
└── README.md             # Dokumentasi project

```

### File & Folder Penting

| File/Folder              | Keterangan                                                                                                      |
| ------------------------ | --------------------------------------------------------------------------------------------------------------- |
| `db_conn.php`            | Konfigurasi koneksi ke database MySQL.                                                                          |
| `auth.php`               | Sistem login menggunakan session PHP dan password MD5                                                           |
| `access-menu.php`        | Entry point bagi pelanggan — validasi kode outlet dan nomor meja                                                |
| `func-book.php`          | Berisi fungsi pengelolaan data buku (CRUD).                                                                     |
| `admin.php`              | Dashboard administrator untuk mengelola data perpustakaan.                                                      |
| `uploads`                | Folder penyimpanan cover dan file buku digital yang diunggah ke sistem.                                         |

---

## Cara Menjalankan Aplikasi

### Prasyarat

- **PHP**
- **MySQL** / MariaDB
- **Web Server** (XAMPP / Laragon)

### Langkah Instalasi

1. **Clone repository ini**

   ```bash
   git clone https://github.com/Inu-sys/Project-UAS-PBW-WeLibrary.git
   ```

2. **Pindahkan folder ke direktori web server**

   ```
   # Untuk XAMPP:
   Salin folder ke C:/xampp/htdocs/WeLibrary/

   # Untuk Laragon:
   Salin folder ke C:/laragon/www/WeLibrary/
   ```

3. **Buat database**
   - Buka **phpMyAdmin** (`http://localhost/phpmyadmin`)
   - Buat database baru dengan nama `online_library_db`
   - Import file SQL jika tersedia (tabel: `admin`, `users`, `authors`, `books`, `categories`)

4. **Sesuaikan konfigurasi database**

   Buka file `db_conn.php` dan sesuaikan:

   ```php
   $host = "localhost";
   $user = "root";       // sesuaikan username MySQL
   $pass = "";           // sesuaikan password MySQL
   $db   = "online_library_db";
   $BASE_URL = "http://localhost/WeLibrary/";
   ```

5. **Jalankan web server** (start Apache & MySQL di XAMPP/Laragon)

6. **Akses aplikasi**
   - **Landing Page:** `http://localhost/WeLibrary/index.php`
   - **Akses CRUD (Admin):** `http://localhost/WeLibrary/admin.php`
   - **Login Admin/user:** `http://localhost/WeLibrary/login.php`

---

## Link Video Presentasi Project

> [_Video presentasi_](https://drive.google.com/file/d/1cwNlJn7590_kr8i5K6KbmQAXR3CrTmeh/view?usp=sharing)