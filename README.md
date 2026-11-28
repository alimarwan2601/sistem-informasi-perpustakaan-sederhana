# Sistem Informasi Perpustakaan Sederhana

Aplikasi berbasis web untuk mengelola data perpustakaan, mulai dari data buku, kategori, anggota, pengguna, hingga transaksi peminjaman dan pengembalian buku.

Project ini dibuat sebagai tugas akhir mata kuliah Pengantar Web Framework dengan menggunakan Laravel.

## 📌 Deskripsi Project

Sistem Informasi Perpustakaan Sederhana merupakan aplikasi yang dirancang untuk membantu proses pengelolaan perpustakaan secara lebih terstruktur dan efisien.

Aplikasi ini menyediakan fitur pengelolaan data buku, kategori buku, anggota perpustakaan, pengguna, serta transaksi peminjaman dan pengembalian buku. Sistem juga dilengkapi dengan autentikasi dan pembagian hak akses berdasarkan role pengguna, yaitu Admin dan Petugas.

## ✨ Fitur Aplikasi

### 1. Autentikasi
- Login pengguna
- Logout pengguna
- Pembagian hak akses berdasarkan role
- Admin dan Petugas memiliki akses sesuai dengan perannya

### 2. Dashboard
- Menampilkan jumlah buku
- Menampilkan total stok buku
- Menampilkan jumlah anggota perpustakaan
- Menampilkan jumlah peminjaman aktif

### 3. Manajemen Pengguna
- Menampilkan data pengguna
- Menambahkan pengguna baru
- Mengubah data pengguna
- Menghapus pengguna
- Mengatur role pengguna

### 4. Manajemen Kategori
- Menampilkan data kategori
- Menambahkan kategori buku
- Mengubah kategori buku
- Menghapus kategori buku

### 5. Manajemen Buku
- Menampilkan data buku
- Menambahkan buku baru
- Melihat detail buku
- Mengubah data buku
- Menghapus data buku
- Pencarian buku

### 6. Manajemen Anggota
- Menampilkan data anggota
- Menambahkan anggota baru
- Melihat detail anggota
- Mengubah data anggota
- Menghapus data anggota

### 7. Transaksi Peminjaman
- Membuat transaksi peminjaman buku
- Memilih anggota perpustakaan
- Memilih buku yang dipinjam
- Menentukan tanggal peminjaman
- Menentukan tanggal jatuh tempo
- Mengurangi stok buku saat peminjaman

### 8. Transaksi Pengembalian
- Mengelola pengembalian buku
- Mencatat tanggal pengembalian
- Mengubah status peminjaman menjadi dikembalikan
- Menambah stok buku setelah pengembalian

## 🛠️ Teknologi yang Digunakan

- **Framework:** Laravel 13
- **Bahasa Pemrograman:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, Blade Template
- **Local Development:** Laragon
- **Version Control:** Git dan GitHub

## 📋 Persyaratan

Pastikan perangkat sudah memiliki:

- PHP sesuai persyaratan Laravel 13
- Composer
- MySQL atau MariaDB
- Laragon atau lingkungan server lokal lainnya
- Git

## 🚀 Instalasi dan Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/alimarwan2601/sistem-informasi-perpustakaan-sederhana.git
```

### 2. Masuk ke Folder Project

```bash
cd sistem-informasi-perpustakaan-sederhana
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Buat File Environment

Untuk Windows:

```bash
copy .env.example .env
```

### 5. Konfigurasi Database

Buat database baru melalui phpMyAdmin atau MySQL dengan nama:

```text
sistem-informasi-perpustakaan-sederhana
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION= sesuaikan
DB_HOST=
DB_PORT= sesuaikan
DB_DATABASE= sesuaikan      
DB_USERNAME= sesuaikan
DB_PASSWORD=
```

Sesuaikan username dan password database dengan konfigurasi MySQL di perangkat masing-masing.

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Jalankan Migration

```bash
php artisan migrate
```

### 8. Jalankan Seeder

```bash
php artisan db:seed
```

Seeder digunakan untuk membuat data awal yang diperlukan oleh aplikasi, termasuk akun demo apabila sudah dikonfigurasi pada seeder.

### 9. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 🔐 Akun Demo

Gunakan akun berikut untuk mencoba aplikasi:

| Role | Email | Password |
|---|---|---|
| Admin | admin@perpustakaan.test | Admin12345 |
| Petugas | petugas@perpustakaan.test | Petugas12345 |

Akun demo digunakan untuk keperluan pengujian dan demonstrasi aplikasi.

## 🗄️ Database

Aplikasi menggunakan database MySQL dengan beberapa tabel utama:

| Tabel | Fungsi |
|---|---|
| users | Menyimpan data pengguna dan role |
| categories | Menyimpan data kategori buku |
| books | Menyimpan data buku dan stok |
| members | Menyimpan data anggota perpustakaan |
| borrowings | Menyimpan data transaksi peminjaman |
| borrowing_details | Menyimpan detail buku pada transaksi peminjaman |

## 📸 Screenshots

### Login
![Halaman Login](docs/screenshots/login.png)

### Dashboard
![Halaman Dashboard](docs/screenshots/dashboard.png)

### Data Buku
![Halaman Data Buku](docs/screenshots/books.png)

### Data Kategori
![Halaman Data Kategori](docs/screenshots/categories.png)

### Data Anggota
![Halaman Data Anggota](docs/screenshots/members.png)

### Transaksi Peminjaman
![Halaman Peminjaman](docs/screenshots/borrowings.png)

### Halaman Pengembalian
![Halaman Pengembalian](dosc/screenshots/pengembalian.png)

## 👥 Anggota Kelompok

- Muhamad Ali Marwan Hanan | 2410631250058
- Nasywa Salsabila         | 2410631250022
- Nabila Indriyani         | 2410631250023

## 📚 Mata Kuliah

Pengantar Web Framework

## 📄 Lisensi

Project ini dibuat untuk keperluan akademik dan pembelajaran pengembangan aplikasi web menggunakan Laravel.
