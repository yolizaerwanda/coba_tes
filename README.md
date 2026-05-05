# Dokumentasi Sistem Manajemen Employee

Aplikasi **CRUD Employee** berbasis **Laravel (Backend)** dan **HTML + Vanilla JS (Frontend)** untuk mengelola data karyawan meliputi nama, alamat, dan divisi.

---

## Struktur Proyek

```
internship_task/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── EmployeeController.php
│   └── Models/
│       └── Employee.php
├── bootstrap/
│   ├── app.php
├── database/
│   └── migrations/
│       └── 2026_05_04_075022_create_employees_table.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       └── employee.blade.php
├── routes/
│   ├── api.php
│   └── web.php
├── .env
└── README.md
```

---

## Persyaratan Sistem

| Kebutuhan | Versi |
|---|---|
| PHP | >= 8.3 |
| Composer | >= 2.9.7 |
| NPM | >= 2.9.7 |
| MySQL / MariaDB | >= 8.0 |
| Browser | Chrome / Firefox / Edge |

---

## 🚀 Cara Menjalankan Aplikasi

### 1. Clone / Siapkan Project

```bash
# Jika menggunakan git
git clone <url-repository>
cd <nama-folder-project>
```

### 2. Install Dependensi Laravel

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Lalu buka file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Buat Database

Buat database baru di MySQL sesuai nama yang diisi di `.env`:

```sql
CREATE DATABASE employee_db;
```

### 6. Jalankan Migrasi Database

```bash
php artisan migrate
```

Perintah ini akan membuat tabel `employees` secara otomatis dengan struktur berikut:

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | Integer | Primary Key, Auto Increment |
| nama | String | Nama karyawan |
| alamat | Text | Alamat domisili |
| divisi | Enum | `KASIR`, `KOKI`, `WAITER` |
| created_at | Timestamp | Otomatis |
| updated_at | Timestamp | Otomatis |

### 7. Jalankan Server Laravel

```bash
php artisan serve
```

Server akan berjalan di: **`http://127.0.0.1:8000`**

### 8. Buka Frontend

Buka file `public/index.html` langsung di browser, atau akses melalui:

```
http://127.0.0.1:8000
```

> **Catatan:** Pastikan server Laravel tetap berjalan saat menggunakan frontend, karena frontend mengonsumsi API dari Laravel.

---

## 🔌 API Endpoint Employee

Base URL: `http://127.0.0.1:8000/api`

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | `/api/employees` | Ambil semua data employee |
| GET | `/api/employees/{id}` | Ambil satu data employee berdasarkan ID |
| POST | `/api/employees` | Tambah data employee baru |
| PUT | `/api/employees/{id}` | Perbarui data employee |
| DELETE | `/api/employees/{id}` | Hapus data employee |

### Contoh Request Body (POST / PUT)

```json
{
    "nama": "Budi Santoso",
    "alamat": "Jl. Merdeka No. 10, Jakarta",
    "divisi": "KASIR"
}
```

### Contoh Response Sukses (200 / 201)

```json
{
    "id": 1,
    "nama": "Budi Santoso",
    "alamat": "Jl. Merdeka No. 10, Jakarta",
    "divisi": "KASIR",
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```

### Contoh Response Error 404

```json
{
    "message": "Employee not found"
}
```

---

## ✨ Fitur Aplikasi

### Backend
- ✅ RESTful API dengan Laravel
- ✅ Validasi input (`nama`, `alamat` wajib diisi; `divisi` hanya `KASIR`, `KOKI`, atau `WAITER`)
- ✅ Response format JSON di semua endpoint
- ✅ Handling error 404 jika data tidak ditemukan

### Frontend
- ✅ **Tabel data** — menampilkan daftar employee secara rapi dengan pagination
- ✅ **Tambah data** — form modal dengan dropdown pilihan divisi
- ✅ **Edit data** — form pre-filled dengan data lama saat tombol Edit diklik
- ✅ **Hapus data** — pop-up konfirmasi sebelum data benar-benar dihapus
- ✅ **Validasi form** — pesan error merah jika field wajib dikosongkan
- ✅ **Toast notifikasi** — notifikasi sukses/gagal setelah setiap aksi
- ✅ **Fitur pencarian** — filter data berdasarkan nama secara real-time

---

## 🗃️ Script Migrasi Database (Manual)

Jika tidak menggunakan Laravel migration, jalankan SQL berikut secara manual:

```sql
CREATE TABLE employees (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(255) NOT NULL,
    alamat      TEXT NOT NULL,
    divisi      ENUM('KASIR', 'KOKI', 'WAITER') NOT NULL,
    created_at  TIMESTAMP NULL DEFAULT NULL,
    updated_at  TIMESTAMP NULL DEFAULT NULL
);
```

---

## 🛠️ Troubleshooting

| Masalah | Solusi |
|---|---|
| `SQLSTATE: Connection refused` | Pastikan MySQL sudah berjalan |
| `Class not found` | Jalankan `composer dump-autoload` |
| API tidak bisa diakses dari frontend | Pastikan CORS diaktifkan di Laravel (`config/cors.php`) |
| Halaman kosong / data tidak muncul | Buka DevTools → Console, periksa error fetch API |
| `php artisan serve` port sudah digunakan | Gunakan `php artisan serve --port=8001` |

---

## 📌 Catatan Tambahan

- Aplikasi ini **hanya mengimplementasikan fitur Employee**. Menu Customer dan Produk tersedia di UI namun belum terhubung ke API.
- Untuk mengaktifkan CORS agar frontend HTML bisa mengakses API Laravel, pastikan package `fruitcake/laravel-cors` atau konfigurasi bawaan Laravel sudah diaktifkan.
- File frontend (`index.html`) bersifat **single-page** dan tidak memerlukan framework tambahan.