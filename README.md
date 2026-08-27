# Intens API Laravel

Aplikasi web dan REST API berbasis Laravel untuk mengelola katalog buku, menampilkan halaman minat pribadi, serta membuat ringkasan teks menggunakan Google Gemini.

## Fitur Utama

- **Manajemen buku**: tambah, lihat, ubah, dan hapus data buku melalui antarmuka web.
- **Halaman web**: beranda, halaman musik, mobile, film, dan profil.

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

Data buku memiliki field `title`, `author`, `year`, dan `description`. Semua field tersebut wajib diisi;

## Database

Konfigurasi default menggunakan SQLite.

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


 ```text
     .-.   .-.
    (   `-'   )          "Send me a small contribution❤️"
     `-.   .-'      
        `-'
```
