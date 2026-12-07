# CampRent API
### REST API Sistem Penyewaan Alat Camping

## 1. Deskripsi Proyek

CampRent API merupakan aplikasi berbasis REST API yang digunakan untuk mengelola sistem penyewaan alat camping. API ini dibangun menggunakan Laravel dan MySQL sebagai database.

Aplikasi ini menyediakan fitur pengelolaan data pelanggan, alat camping, transaksi penyewaan, serta detail barang yang disewa.

## 2. Teknologi yang Digunakan

- PHP 8.3
- Laravel 13
- MySQL
- Composer
- Postman untuk pengujian API

## 3. Fitur Utama

1. **Manajemen Pelanggan**
   - Menampilkan seluruh data pelanggan.
   - Menambahkan pelanggan.
   - Melihat detail pelanggan.
   - Memperbarui data pelanggan.
   - Menghapus pelanggan.

2. **Manajemen Alat Camping**
   - Menampilkan seluruh alat camping.
   - Menambahkan alat camping.
   - Melihat detail alat camping.
   - Memperbarui data alat camping.
   - Menghapus alat camping.

3. **Manajemen Penyewaan**
   - Membuat transaksi penyewaan.
   - Melihat daftar penyewaan.
   - Melihat detail transaksi penyewaan.
   - Memperbarui transaksi.
   - Menghapus transaksi.

4. **Manajemen Detail Penyewaan**
   - Menambahkan barang ke transaksi penyewaan.
   - Melihat detail barang yang disewa.
   - Menghapus detail penyewaan.
   - Menghitung subtotal dan total harga secara otomatis.
   - Mengurangi stok alat camping ketika barang disewa dan mengembalikannya ketika detail penyewaan dihapus.

## 4. Struktur Database

Database yang digunakan bernama `camprent_db` dan memiliki empat tabel utama:

| Tabel | Fungsi |
|---|---|
| `pelanggans` | Menyimpan data pelanggan |
| `alat_campings` | Menyimpan data alat camping |
| `penyewaans` | Menyimpan transaksi penyewaan |
| `detail_penyewaans` | Menyimpan rincian barang dalam transaksi |

### Relasi Antar Tabel

- Pelanggan memiliki banyak penyewaan.
- Penyewaan dimiliki oleh satu pelanggan.
- Penyewaan memiliki banyak detail penyewaan.
- Detail penyewaan terhubung dengan satu alat camping.
- Alat camping dapat muncul pada banyak detail penyewaan.

## 5. Instalasi dan Konfigurasi

### A. Persyaratan

Pastikan perangkat sudah memiliki:
- PHP 8.3 atau versi yang kompatibel.
- Composer.
- MySQL.
- Laragon atau lingkungan server PHP lainnya.

### B. Instalasi Project

Clone repository atau buka folder project, kemudian jalankan:

```bash
composer install
```

Salin file `.env.example` menjadi `.env`, kemudian buat application key:

```bash
php artisan key:generate
```

### C. Konfigurasi Database

Buat database bernama `camprent_db`, kemudian sesuaikan konfigurasi pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=camprent_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### D. Migrasi Database

Jalankan perintah berikut:

```bash
php artisan migrate
```

### E. Menjalankan Server

```bash
php artisan serve
```

Secara default, aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

Base URL API:

```text
http://127.0.0.1:8000/api
```

## 6. Dokumentasi Endpoint API

Seluruh endpoint menggunakan prefix `/api`.

### A. Pelanggan

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/pelanggan` | Menampilkan semua pelanggan |
| POST | `/api/pelanggan` | Menambahkan pelanggan |
| GET | `/api/pelanggan/{id}` | Melihat detail pelanggan |
| PUT/PATCH | `/api/pelanggan/{id}` | Memperbarui pelanggan |
| DELETE | `/api/pelanggan/{id}` | Menghapus pelanggan |

**Contoh JSON untuk POST:**

```json
{
  "nama": "Budi Santoso",
  "no_hp": "081234567890",
  "alamat": "Bandung"
}
```

### B. Alat Camping

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/alat-camping` | Menampilkan semua alat |
| POST | `/api/alat-camping` | Menambahkan alat |
| GET | `/api/alat-camping/{id}` | Melihat detail alat |
| PUT/PATCH | `/api/alat-camping/{id}` | Memperbarui alat |
| DELETE | `/api/alat-camping/{id}` | Menghapus alat |

**Contoh JSON untuk POST:**

```json
{
  "nama_alat": "Tenda Dome 4 Orang",
  "kategori": "Tenda",
  "stok": 10,
  "harga_sewa": 50000
}
```

### C. Penyewaan

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/penyewaan` | Menampilkan semua penyewaan |
| POST | `/api/penyewaan` | Membuat penyewaan |
| GET | `/api/penyewaan/{id}` | Melihat detail penyewaan |
| PUT/PATCH | `/api/penyewaan/{id}` | Memperbarui penyewaan |
| DELETE | `/api/penyewaan/{id}` | Menghapus penyewaan |

**Contoh JSON untuk POST:**

```json
{
  "pelanggan_id": 1,
  "tanggal_sewa": "2026-12-07",
  "tanggal_kembali": "2026-12-09",
  "status": "menunggu"
}
```

Pilihan status penyewaan:
- `menunggu`
- `disewa`
- `selesai`
- `dibatalkan`

### D. Detail Penyewaan

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/detail-penyewaan` | Menampilkan semua detail penyewaan |
| POST | `/api/detail-penyewaan` | Menambahkan detail penyewaan |
| GET | `/api/detail-penyewaan/{id}` | Melihat detail penyewaan |
| PUT/PATCH | `/api/detail-penyewaan/{id}` | Endpoint pembaruan detail |
| DELETE | `/api/detail-penyewaan/{id}` | Menghapus detail penyewaan |

**Contoh JSON untuk POST:**

```json
{
  "penyewaan_id": 4,
  "alat_camping_id": 1,
  "jumlah": 2
}
```

Ketika detail penyewaan ditambahkan, sistem akan mengambil harga alat camping, menghitung subtotal, mengurangi stok alat, dan memperbarui total harga transaksi.

Catatan: Perubahan jumlah pada detail penyewaan belum didukung. Jika jumlah ingin diubah, hapus detail tersebut dan tambahkan kembali dengan jumlah yang baru.

## 7. Pengujian API

Pengujian dilakukan menggunakan Postman dengan metode HTTP seperti GET dan POST.

Beberapa pengujian yang telah dilakukan:

| Pengujian | Hasil |
|---|---|
| Menambahkan pelanggan | Berhasil |
| Menampilkan data pelanggan | Berhasil |
| Menambahkan alat camping | Berhasil |
| Membuat transaksi penyewaan | Berhasil |
| Menambahkan detail penyewaan | Berhasil |
| Menghitung subtotal | Berhasil |
| Memperbarui total harga transaksi | Berhasil |
| Mengurangi stok alat camping | Berhasil |
| Menampilkan detail transaksi beserta relasinya | Berhasil |

### Contoh Hasil Pengujian Transaksi

Data pengujian:
- Pelanggan: Budi Santoso
- Alat: Tenda Dome 4 Orang
- Harga sewa: Rp50.000
- Jumlah: 2 unit

Hasil perhitungan:

```text
Subtotal = Harga Sewa × Jumlah
Subtotal = 50.000 × 2
Subtotal = Rp100.000
```

Stok alat camping:

```text
Stok awal = 10
Jumlah disewa = 2
Stok akhir = 8
```

Hasil pengujian menunjukkan bahwa sistem berhasil menghitung total harga sebesar Rp100.000 dan mengurangi stok alat camping dari 10 menjadi 8 unit.

## 8. Penutup

CampRent API merupakan implementasi REST API sederhana untuk sistem penyewaan alat camping menggunakan Laravel dan MySQL. Aplikasi ini menyediakan pengelolaan data pelanggan, alat camping, transaksi penyewaan, serta detail barang yang disewa. Melalui pengujian menggunakan Postman, fitur utama API telah berhasil dijalankan sesuai dengan kebutuhan sistem.