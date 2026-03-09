# 🛒 Sistem Kasir Berbasis Website

**Versi:** 1.0.0  
**Teknologi:** PHP Native · MySQL · HTML · CSS · Bootstrap 5 · JavaScript  
**Dibuat untuk:** Ujian Praktek Kompetensi - Skema Programmer

---

## 📋 Deskripsi

Sistem kasir berbasis website menggunakan PHP Native (tanpa framework) dengan MySQL sebagai database. Dirancang memenuhi seluruh ketentuan soal ujian praktek programmer, mencakup OOP, inheritance, interface, array, perulangan, percabangan, namespace/package, library eksternal, dan dokumentasi.

---

## 🗂️ Struktur Folder

```
kasir/
├── index.php                    ← Front Controller (Router utama)
├── config/
│   ├── app.php                  ← Konfigurasi aplikasi & konstanta
│   └── database.php             ← Class Database (Singleton, MySQLi)
├── models/                      ← Layer data / ORM manual
│   ├── User.php                 ← Model pengguna (login, CRUD)
│   ├── Produk.php               ← Model produk + Interface Searchable
│   └── Transaksi.php            ← Model transaksi + Abstract BaseTransaksi
├── controllers/                 ← Logika bisnis aplikasi
│   ├── AuthController.php       ← Login & Logout
│   ├── ProdukController.php     ← CRUD produk + AJAX endpoint
│   ├── TransaksiController.php  ← Kasir, keranjang, checkout
│   └── LaporanController.php    ← Laporan penjualan
├── views/                       ← Tampilan (UI)
│   ├── layout/
│   │   ├── header.php           ← Navbar + head HTML
│   │   └── footer.php           ← Script JS + footer
│   ├── auth/
│   │   └── login.php            ← Halaman login
│   ├── dashboard/
│   │   └── index.php            ← Dashboard + grafik
│   ├── products/
│   │   └── index.php            ← Manajemen produk (CRUD)
│   ├── transactions/
│   │   ├── kasir.php            ← Halaman kasir + keranjang
│   │   └── struk.php            ← Struk / bukti transaksi
│   └── reports/
│       └── index.php            ← Laporan penjualan
├── helpers/
│   └── functions.php            ← Fungsi helper (sanitize, format, dll)
├── assets/
│   ├── css/style.css            ← Custom stylesheet
│   └── js/app.js                ← JavaScript global
└── database/
    └── kasir.sql                ← Script SQL (create table + seed data)
```

---

## 🗄️ Struktur Tabel Database

| Tabel               | Deskripsi                              |
|---------------------|----------------------------------------|
| `users`             | Data pengguna (admin & kasir)          |
| `kategori`          | Kategori produk                        |
| `produk`            | Data barang yang dijual                |
| `transaksi`         | Header transaksi penjualan             |
| `detail_transaksi`  | Detail item per transaksi              |

---

## ⚙️ Cara Menjalankan

### Persyaratan
- PHP >= 7.4
- MySQL >= 5.7 / MariaDB
- Web Server: Apache / Nginx (XAMPP / Laragon / WAMP)

### Langkah Instalasi

1. **Copy folder project** ke direktori web server:
   ```
   XAMPP  : C:/xampp/htdocs/kasir
   Laragon: C:/laragon/www/kasir
   ```

2. **Import database:**
   - Buka phpMyAdmin → klik `Import`
   - Pilih file `database/kasir.sql`
   - Klik `Go` / `Impor`

3. **Sesuaikan konfigurasi database** di `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');        // sesuaikan password MySQL Anda
   define('DB_NAME', 'db_kasir');
   ```

4. **Sesuaikan APP_URL** di `config/app.php`:
   ```php
   define('APP_URL', 'http://localhost/kasir');
   ```

5. **Akses di browser:**
   ```
   http://localhost/kasir
   ```

### Akun Default
| Username | Password   | Role  |
|----------|-----------|-------|
| `admin`  | `password` | Admin |
| `kasir1` | `password` | Kasir |

---

## ✅ Pemenuhan Ketentuan Soal

| No | Ketentuan                              | Implementasi                                            |
|----|----------------------------------------|---------------------------------------------------------|
| a  | Sesuai rancangan                       | MVC pattern, 9 fitur lengkap                            |
| b  | Coding guidelines PHP                  | PSR-style, PHPDoc, tipe data eksplisit                  |
| c  | Interface input & output               | Form HTML, tabel, modal, AJAX                           |
| d  | Tipe data, syntax, percabangan, loop   | if/else, foreach, for di semua controller & model       |
| e  | Prosedur / fungsi / method             | Class methods, helper functions                         |
| f  | Array                                  | Keranjang belanja, hasil query, grafik data             |
| g  | Simpan & baca data                     | MySQL CRUD via MySQLi prepared statements               |
| h  | OOP: hak akses, properties, inheritance| `private/public/protected`, abstract class, interface   |
| i  | 2+ namespace / package / folder        | `config/`, `models/`, `controllers/`, `views/`, `helpers/` |
| j  | Library eksternal                      | Bootstrap 5, Bootstrap Icons, Chart.js (CDN)            |
| k  | Basis data                             | MySQL (5 tabel relasional)                              |
| l  | Dokumentasi                            | PHPDoc di semua class & method, README.md               |

---

## 🎯 Fitur Utama

- **Login/Logout** dengan autentikasi bcrypt
- **Dashboard** dengan statistik real-time + grafik Chart.js
- **Manajemen Produk** - tambah, edit, hapus, cari
- **Kasir** - pencarian produk real-time, keranjang belanja
- **Checkout** - diskon, tunai/transfer/debit, kembalian otomatis
- **Struk** - tampilan cetak-friendly
- **Laporan Penjualan** - filter tanggal, produk terlaris

---

## 📚 Library Eksternal yang Digunakan

| Library          | Versi  | Kegunaan                    |
|------------------|--------|-----------------------------|
| Bootstrap        | 5.3.0  | UI Components & Responsive  |
| Bootstrap Icons  | 1.11.0 | Icon set                    |
| Chart.js         | 4.4.0  | Grafik penjualan            |

---

*Sistem Kasir v1.0.0 — Ujian Praktek Kompetensi Programmer*
