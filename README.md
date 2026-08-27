# Intens API Laravel

Aplikasi web dan REST API berbasis Laravel untuk mengelola katalog buku, menampilkan halaman minat pribadi, serta membuat ringkasan teks menggunakan Google Gemini.

## Fitur Utama

- **Manajemen buku**: tambah, lihat, ubah, dan hapus data buku melalui antarmuka web.
- **AI summarization**: ringkas teks menjadi 2-3 kalimat menggunakan model Gemini 2.5 Flash.
- **Health check API**: endpoint sederhana untuk memeriksa status aplikasi.
- **Halaman web**: beranda, halaman musik, mobile, film, dan profil.
- **Database migration**: skema database dapat dibuat ulang secara konsisten melalui Artisan.

## Teknologi

| Komponen | Teknologi |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Database default | SQLite |
| Frontend assets | Vite, Tailwind CSS, Axios |
| AI provider | Google Gemini API, model `gemini-2.5-flash` |
| Testing | PHPUnit 11 melalui Laravel Test Runner |

## Prasyarat

Pastikan perangkat Anda sudah memiliki:

- PHP 8.2 atau lebih baru dengan ekstensi yang dibutuhkan Laravel.
- Composer.
- Node.js dan npm.
- SQLite, atau database lain yang didukung Laravel.
- API key Google Gemini jika ingin memakai fitur summarization.

## Instalasi Lokal

### 1. Masuk ke direktori proyek

```bash
cd c:\laragon\www\intens-api-laravel
```

### 2. Instal dependency dan siapkan aplikasi

```bash
composer run setup
```

Perintah tersebut akan menginstal dependency PHP, membuat `.env`, menghasilkan application key, menjalankan migration, menginstal dependency JavaScript, dan melakukan build aset frontend.

Jika ingin menjalankan setiap langkah secara terpisah:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

### 3. Konfigurasi Gemini

Tambahkan API key ke `.env`:

```dotenv
GEMINI_API_KEY=isi_dengan_api_key_anda
```

Jangan commit file `.env` atau membagikan API key ke repository publik.

### 4. Jalankan aplikasi

Untuk mode pengembangan lengkap, jalankan:

```bash
composer run dev
```

Perintah ini menjalankan server Laravel, queue listener, log viewer, dan Vite secara bersamaan. Alternatifnya, jalankan proses secara manual:

```bash
php artisan serve
npm run dev
```

Aplikasi dapat diakses di [http://localhost:8000](http://localhost:8000), kecuali port diubah oleh konfigurasi lokal.

## Endpoint

Semua route pada `routes/api.php` otomatis memiliki prefix `/api`.

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| `GET` | `/api/health-check` | Memeriksa status API. |
| `GET` | `/api/testing-api` | Endpoint uji akses API. |
| `POST` | `/api/ai/summarize` | Membuat ringkasan teks dengan Gemini. |

### Contoh request summarization

```bash
curl -X POST http://localhost:8000/api/ai/summarize ^
  -H "Content-Type: application/json" ^
  -d "{\"text\":\"Laravel adalah framework PHP untuk membangun aplikasi web modern. Framework ini menyediakan routing, ORM, migration, dan banyak fitur pendukung lainnya.\"}"
```

Field `text` wajib berupa string dengan panjang minimal 10 karakter.

Respons berhasil:

```json
{
  "success": true,
  "summary": "Ringkasan teks dikembalikan oleh Gemini."
}
```

Respons validasi gagal menggunakan HTTP `422` dan memiliki field `errors`. Kegagalan koneksi ke Gemini menggunakan HTTP `500`.

## Halaman Web

| URL | Keterangan |
| --- | --- |
| `/` | Beranda dan daftar data kelas. |
| `/books` | Daftar buku. |
| `/books/create` | Form penambahan buku. |
| `/musicpage` | Halaman musik. |
| `/mobilepage` | Halaman mobile design. |
| `/moviepage` | Halaman film. |
| `/profile` | Halaman profil. |

Data buku memiliki field `title`, `author`, `year`, dan `description`. Semua field tersebut wajib diisi; `year` harus berupa bilangan bulat.

## Database

Konfigurasi default menggunakan SQLite. Jalankan migration dengan:

```bash
php artisan migrate
```

Untuk mengisi data awal user contoh:

```bash
php artisan db:seed
```

Pada environment pengembangan atau testing, gunakan perintah berikut dengan hati-hati karena akan menghapus dan membuat ulang tabel:

```bash
php artisan migrate:fresh --seed
```

## Testing dan Code Style

Jalankan seluruh test dengan:

```bash
composer run test
```

Untuk memeriksa atau memperbaiki code style PHP menggunakan Laravel Pint:

```bash
vendor/bin/pint --test
vendor/bin/pint
```

## Struktur Direktori

```text
app/
  Http/Controllers/       Controller web dan API
  Models/                 Model Eloquent
database/
  migrations/             Definisi tabel database
  seeders/                Data awal aplikasi
resources/views/          Template Blade
routes/
  web.php                 Route halaman web
  api.php                 Route REST API
tests/                    Unit test dan feature test
```

## Referensi

- [Dokumentasi Laravel](https://laravel.com/docs)
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [Google Gemini API](https://ai.google.dev/gemini-api/docs)
- [Vite](https://vite.dev/guide/)

## Lisensi

Proyek ini menggunakan lisensi MIT. Lihat detailnya pada konfigurasi proyek atau file lisensi jika tersedia.