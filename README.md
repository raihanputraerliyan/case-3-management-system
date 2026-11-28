# Case 3 Management System

Aplikasi web dan REST API untuk manajemen katalog produk berbasis **Laravel 12** dan **Livewire**. Project ini menyediakan antarmuka dashboard interaktif untuk mengelola data produk (termasuk fitur *Soft Delete / Trash & Restore*, komentar produk, serta *database caching* dan *queue job*) sekaligus endpoint REST API yang diamankan dengan **Laravel Sanctum**.

## Fitur Utama

- **Autentikasi Web**: Halaman landing, login, register, dan logout berbasis Livewire.
- **Manajemen Produk (CRUD)**: Tambah, lihat detail, ubah, pencarian (*real-time search*), dan pagination produk.
- **Trash & Restore (Soft Delete)**: Mengarsipkan produk ke Trash, memulihkan (*restore*), atau menghapus secara permanen (*force delete*).
- **Komentar Produk**: Komponen Livewire terpisah untuk komentar pada produk.
- **Cache & Queue**: Caching data produk menggunakan driver `database` beserta pembersihan cache melalui job (`ProcessCacheCleanup`).
- **REST API (Sanctum)**: Endpoint autentikasi (`/api/register`, `/api/login`, `/api/logout`, `/api/user`) dan manajemen produk (`/api/products`, `/api/products/trash`, `/api/products/{id}/restore`, `/api/products/{id}/force`).

## Tech Stack

- **Backend**: PHP `^8.5`, Laravel Framework `^12.0`
- **UI & Frontend**: Livewire `^4.4`, Livewire Flux `^2.20`, Tailwind CSS `^4.0`, Vite `^7.0`
- **Autentikasi API**: Laravel Sanctum `^4.3`
- **Database**: MySQL (Laragon) / SQLite
- **Dev & Testing**: PHPUnit `^11.5`, Laravel Pint, Laravel Pail, Concurrently

## Prasyarat

- PHP >= 8.5
- Composer
- Node.js & NPM
- MySQL (disarankan menggunakan **Laragon**) atau SQLite

## Cara Instalasi

### 1. Clone / Masuk ke Direktori Project

```bash
cd c:\laragon\www\case3-clean
```

### 2. Install Dependency Backend & Frontend

```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)

Salin file `.env.example` menjadi `.env`, lalu buat application key:

```bash
copy .env.example .env
php artisan key:generate
```

Jika menggunakan **MySQL (Laragon)**, buat database baru (misalnya `case3_clean_db`) lalu sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=case3_clean_db
DB_USERNAME=root
DB_PASSWORD=
```

> Catatan: Karena `SESSION_DRIVER=database`, `CACHE_STORE=database`, dan `QUEUE_CONNECTION=database` aktif di `.env`, tabel database **wajib** dimigrasi sebelum aplikasi dijalankan.

### 4. Migrasi & Seeding Database

Jalankan migrasi untuk membuat seluruh tabel (`users`, `sessions`, `cache`, `jobs`, `products`, `personal_access_tokens`, `komentar`) sekaligus mengisi data awal:

```bash
php artisan migrate --seed
```

### 5. Build Aset Frontend & Jalankan Aplikasi

Untuk build aset produksi:

```bash
npm run build
```

Untuk menjalankan mode pengembangan (queue worker + Vite hot reload):

```bash
composer run dev
```

Jika menggunakan **Laragon**, buka aplikasi melalui virtual host [http://case3-clean.test](http://case3-clean.test), atau jalankan server bawaan Laravel:

```bash
php artisan serve
```

Lalu akses [http://127.0.0.1:8000](http://127.0.0.1:8000).

> **Tip**: Tersedia juga script instalasi cepat dari `composer.json` dengan perintah `composer run setup` (pastikan konfigurasi `.env` / database sudah sesuai sebelum menjalankannya).

## Akun Demo Lokal

Setelah menjalankan `php artisan migrate --seed`, akun berikut tersedia untuk login:

| Peran | Email | Password |
| :--- | :--- | :--- |
| Administrator | `admin@example.com` | `password123` |
| Staff Pengguna | `user@example.com` | `password123` |

> Segera ubah atau hapus kredensial demo ini sebelum men-deploy aplikasi ke lingkungan produksi.

## Menjalankan Pengujian

```bash
composer run test
```
