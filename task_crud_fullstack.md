# Dokumentasi Task Fullstack: Sistem Manajemen CRUD

Dokumen ini berisi spesifikasi teknis untuk pembuatan endpoint Backend dan halaman Frontend untuk entitas Customer, Produk, dan Employee.

## 1. Spesifikasi Database & Model

Berikut adalah detail atribut untuk masing-masing tabel:

### A. Tabel Customer
| Atribut | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | Integer / UUID | Primary Key, Auto Increment |
| `nama` | String | Nama lengkap customer |
| `no_telp` | String | Nomor telepon aktif |
| `type` | Enum | `REGULAR`, `VIP` |

### B. Tabel Produk
| Atribut | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | Integer / UUID | Primary Key, Auto Increment |
| `nama` | String | Nama produk |
| `harga` | Decimal / Integer | Harga satuan produk |
| `type` | Enum | `MAKANAN`, `MINUMAN` |

### C. Tabel Employee (Staff)
| Atribut | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | Integer / UUID | Primary Key, Auto Increment |
| `nama` | String | Nama karyawan |
| `alamat` | Text | Alamat domisili |
| `divisi` | Enum | `KASIR`, `KOKI`, `WAITER` |

---

## 2. Backend Task (API Endpoint)

Buatlah RESTful API untuk ketiga entitas di atas dengan standar endpoint sebagai berikut (Ganti `:entity` dengan `customers`, `products`, atau `employees`):

| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| **GET** | `/api/:entity` | Mengambil semua data (List) |
| **GET** | `/api/:entity/:id` | Mengambil satu data spesifik berdasarkan ID |
| **POST** | `/api/:entity` | Menambahkan data baru |
| **PUT** | `/api/:entity/:id` | Memperbarui data yang sudah ada |
| **DELETE** | `/api/:entity/:id` | Menghapus data |

**Persyaratan Backend:**
- Validasi input (contoh: harga tidak boleh negatif, nama tidak boleh kosong).
- Response dalam format JSON.
- Handling error jika data tidak ditemukan (404).

---

## 3. Frontend Task (User Interface)

Buatlah satu halaman atau dashboard yang memiliki navigasi untuk berpindah antar tabel. Setiap halaman tabel harus memiliki fitur:

### Fitur Utama:
1.  **Read (Table View):** Menampilkan data dalam bentuk tabel yang rapi.
2.  **Create (Form Add):** Modal atau halaman formulir untuk menambah data baru. 
    - Gunakan *Dropdown/Select* untuk kolom `type` dan `divisi`.
3.  **Update (Form Edit):** Tombol edit di setiap baris tabel yang membuka form dengan data lama yang sudah terisi (Pre-filled).
4.  **Delete (Action):** Tombol hapus dengan konfirmasi (Pop-up confirmation) sebelum data benar-benar dihapus.

### Komponen UI yang Disarankan:
- **Navigation Bar:** Untuk pindah menu Customer, Produk, dan Employee.
- **Form Validation:** Pesan error jika user mengosongkan field wajib.
- **Toast/Notification:** Notifikasi sukses saat berhasil menambah, mengedit, atau menghapus data.

---

## 4. Checklist Penyerahan
- [ ] Source code Backend (Node.js/Python/PHP/Go/dll).
- [ ] Source code Frontend (React/Vue/Angular/HTML-JS/dll).
- [ ] Script SQL atau Migrasi Database.
- [ ] Dokumentasi cara menjalankan aplikasi (README).
