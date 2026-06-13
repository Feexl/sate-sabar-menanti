# 🍢 Sate Sabar Menanti — Website + Admin Panel

Website restoran lengkap dengan database MySQL, panel admin, dan halaman pelanggan.

---

## 📁 Struktur File

```
sate_menanti/
├── database.sql          ← Setup database MySQL (jalankan pertama!)
├── config.php            ← Konfigurasi koneksi database
├── api.php               ← Satu file API untuk semua endpoint
├── style.css             ← CSS bersama semua halaman
├── index.php             ← Beranda pelanggan
├── menu.php              ← Halaman menu (dari database)
├── galeri.php            ← Halaman galeri & lokasi (dari database)
├── ulasan.php            ← Halaman ulasan + form kirim ulasan
├── admin/
│   └── index.php         ← Panel admin lengkap (login + dashboard + CRUD)
└── uploads/
    ├── menu/             ← Gambar menu yang diunggah
    └── gallery/          ← Foto galeri yang diunggah
```

---

## 🚀 Cara Instalasi

### 1. Siapkan Database MySQL
- Buka **phpMyAdmin** atau MySQL terminal
- Import file `database.sql`
- Database `sate_db` akan otomatis terbuat beserta tabel dan data awal

### 2. Konfigurasi Koneksi
Edit file **`config.php`**, sesuaikan baris berikut:
```php
define('DB_HOST', 'localhost');   // host MySQL Anda
define('DB_NAME', 'sate_db');     // nama database
define('DB_USER', 'root');        // ← ganti user MySQL Anda
define('DB_PASS', '');            // ← ganti password MySQL Anda
```

### 3. Upload ke Server / XAMPP
- Letakkan folder `sate_menanti/` di dalam `htdocs/` (XAMPP) atau `www/` (WAMP)
- Pastikan folder `uploads/` bisa ditulis (permission 755)

### 4. Akses Website
| Halaman | URL |
|---------|-----|
| Beranda | `http://localhost/sate_menanti/` |
| Menu | `http://localhost/sate_menanti/menu.php` |
| Galeri & Lokasi | `http://localhost/sate_menanti/galeri.php` |
| Ulasan | `http://localhost/sate_menanti/ulasan.php` |
| **Admin Panel** | `http://localhost/sate_menanti/admin/` |

---

## 🔐 Login Admin Default
| Field | Value |
|-------|-------|
| Username | `admin` |
| Password | `admin123` |

> ⚠️ **Segera ganti password setelah login pertama!**

---

## ✨ Fitur Admin Panel

| Fitur | Kemampuan |
|-------|-----------|
| **Kelola Menu** | Tambah, edit, hapus menu + upload gambar + atur status tersedia/habis |
| **Kelola Galeri** | Tambah foto galeri baru, hapus foto lama |
| **Kelola Outlet** | Tambah, edit, hapus data cabang restoran |
| **Kelola Ulasan** | Pantau semua ulasan pelanggan, hapus yang tidak sesuai |
| **Dashboard** | Statistik total menu, galeri, outlet, ulasan, dan rating rata-rata |

---

## ✅ Fitur Halaman Pelanggan

- **Menu**: Data langsung dari database, filter per kategori (Sate / Lontong & Nasi / Minuman)
- **Galeri**: Foto dari database + informasi outlet/cabang dinamis
- **Ulasan**: Form kirim ulasan tersimpan ke database, tampil real-time

---

## 🛠️ Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP 8.x dengan PDO
- **Database**: MySQL 5.7+ / MariaDB
- **Server**: Apache (XAMPP/WAMP/Laragon)
