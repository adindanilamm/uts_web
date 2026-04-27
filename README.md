# 📝 Sistem Manajemen Blog (CMS)

Aplikasi **Content Management System (CMS)** sederhana berbasis web untuk mengelola artikel blog. Dibangun menggunakan **PHP**, **MySQL**, dan **JavaScript (Vanilla)** sebagai tugas UTS Web Programming.

---

## 📸 Fitur Utama

| Fitur | Deskripsi |
|-------|-----------|
| **Kelola Penulis** | CRUD data penulis (nama, username, password, foto profil) |
| **Kelola Artikel** | CRUD artikel dengan judul, isi, gambar, kategori, dan penulis |
| **Kelola Kategori** | CRUD kategori artikel beserta keterangan |
| **Upload Gambar** | Upload foto penulis dan gambar artikel (JPG/PNG, max 2MB) |
| **Single Page App** | Navigasi tanpa reload halaman menggunakan Fetch API |
| **Notifikasi Toast** | Feedback visual untuk setiap aksi (sukses/gagal) |
| **Modal Form** | Form tambah/edit data dalam modal popup |
| **Konfirmasi Hapus** | Dialog konfirmasi sebelum menghapus data |

---

## 🛠️ Teknologi yang Digunakan

- **Frontend:** HTML, CSS, JavaScript (Vanilla)
- **Backend:** PHP (mysqli)
- **Database:** MySQL / MariaDB
- **Server Lokal:** [Laragon](https://laragon.org/)

---

## 📁 Struktur Proyek

```
uts web programing/
├── index.php                  # Halaman utama (SPA) — UI + JavaScript
├── koneksi.php                # Konfigurasi koneksi database
├── db_blog.sql                # File SQL untuk membuat database & tabel
│
├── ambil_penulis.php          # API: Ambil semua data penulis
├── ambil_satu_penulis.php     # API: Ambil satu penulis berdasarkan ID
├── simpan_penulis.php         # API: Simpan penulis baru
├── update_penulis.php         # API: Update data penulis
├── hapus_penulis.php          # API: Hapus penulis
│
├── ambil_artikel.php          # API: Ambil semua data artikel
├── ambil_satu_artikel.php     # API: Ambil satu artikel berdasarkan ID
├── simpan_artikel.php         # API: Simpan artikel baru
├── update_artikel.php         # API: Update data artikel
├── hapus_artikel.php          # API: Hapus artikel
│
├── ambil_kategori.php         # API: Ambil semua data kategori
├── ambil_satu_kategori.php    # API: Ambil satu kategori berdasarkan ID
├── simpan_kategori.php        # API: Simpan kategori baru
├── update_kategori.php        # API: Update data kategori
├── hapus_kategori.php         # API: Hapus kategori
│
├── uploads_penulis/           # Folder penyimpanan foto penulis
├── uploads_artikel/           # Folder penyimpanan gambar artikel
└── README.md                  # Dokumentasi proyek ini
```

---

## ⚙️ Cara Instalasi & Menjalankan

### Prasyarat

- [Laragon](https://laragon.org/) (atau XAMPP/WAMP) sudah terinstal
- PHP ≥ 7.4
- MySQL / MariaDB

### Langkah-langkah

1. **Clone atau salin** folder proyek ke dalam direktori web server:
   ```
   C:\laragon\www\uts web programing\
   ```

2. **Buat database** — Import file SQL melalui phpMyAdmin atau terminal MySQL:
   ```sql
   -- Via phpMyAdmin:
   -- Buka http://localhost/phpmyadmin → Import → Pilih file db_blog.sql

   -- Via terminal MySQL:
   mysql -u root < db_blog.sql
   ```

3. **Konfigurasi koneksi database** (opsional — sesuaikan jika berbeda):
   
   Edit file `koneksi.php`:
   ```php
   $host     = 'localhost';
   $user     = 'root';
   $password = '';        // Sesuaikan jika ada password
   $database = 'db_blog';
   ```

4. **Jalankan Laragon** — Pastikan Apache dan MySQL aktif.

5. **Buka di browser:**
   ```
   http://localhost/uts%20web%20programing/
   ```

---

## 🗄️ Struktur Database

Database: **`db_blog`**

### Tabel `penulis`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT (PK, AI) | ID unik penulis |
| `nama_depan` | VARCHAR(100) | Nama depan |
| `nama_belakang` | VARCHAR(100) | Nama belakang |
| `user_name` | VARCHAR(50) | Username (unik) |
| `password` | VARCHAR(255) | Password (hashed) |
| `foto` | VARCHAR(255) | Nama file foto profil |

### Tabel `kategori_artikel`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT (PK, AI) | ID unik kategori |
| `nama_kategori` | VARCHAR(100) | Nama kategori (unik) |
| `keterangan` | TEXT | Deskripsi kategori |

### Tabel `artikel`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT (PK, AI) | ID unik artikel |
| `id_penulis` | INT (FK) | Relasi ke tabel penulis |
| `id_kategori` | INT (FK) | Relasi ke tabel kategori_artikel |
| `judul` | VARCHAR(255) | Judul artikel |
| `isi` | TEXT | Isi/konten artikel |
| `gambar` | VARCHAR(255) | Nama file gambar artikel |
| `hari_tanggal` | VARCHAR(50) | Tanggal publikasi |

### Relasi Antar Tabel

```
penulis (1) ──── (N) artikel (N) ──── (1) kategori_artikel
```

- Satu penulis bisa memiliki banyak artikel
- Satu kategori bisa memiliki banyak artikel
- Artikel tidak bisa dihapus jika masih memiliki relasi (ON DELETE RESTRICT)

---

## 📡 API Endpoints

Semua endpoint mengembalikan response dalam format **JSON**.

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `GET` | `ambil_penulis.php` | Ambil semua penulis |
| `GET` | `ambil_satu_penulis.php?id={id}` | Ambil detail penulis |
| `POST` | `simpan_penulis.php` | Tambah penulis baru |
| `POST` | `update_penulis.php` | Update data penulis |
| `POST` | `hapus_penulis.php` | Hapus penulis |
| `GET` | `ambil_artikel.php` | Ambil semua artikel |
| `GET` | `ambil_satu_artikel.php?id={id}` | Ambil detail artikel |
| `POST` | `simpan_artikel.php` | Tambah artikel baru |
| `POST` | `update_artikel.php` | Update data artikel |
| `POST` | `hapus_artikel.php` | Hapus artikel |
| `GET` | `ambil_kategori.php` | Ambil semua kategori |
| `GET` | `ambil_satu_kategori.php?id={id}` | Ambil detail kategori |
| `POST` | `simpan_kategori.php` | Tambah kategori baru |
| `POST` | `update_kategori.php` | Update data kategori |
| `POST` | `hapus_kategori.php` | Hapus kategori |

---

## 📝 Lisensi

Proyek ini dibuat untuk keperluan **UTS Mata Kuliah Web Programming**.

---

<p align="center">Made with ❤️ using PHP & JavaScript</p>
