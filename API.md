# FlipPlay REST API

Laravel 12 API untuk katalog media dan koleksi pengguna. Semua endpoint menggunakan prefix `/api` dan menerima/mengembalikan JSON.

## Menjalankan

Dari folder `backend`, pastikan MySQL XAMPP hidup dan database `fliplay_db` tersedia di phpMyAdmin. Contoh perintah SQL untuk membuatnya: `CREATE DATABASE fliplay_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`. Atur `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` sesuai pengaturan MySQL kamu. Pada komputer ini PHP XAMPP tersedia di `C:\xampp\php\php.exe`.

```powershell
$php = 'C:\xampp\php\php.exe'
& $php artisan migrate --seed
& $php artisan serve
```

Seed menyiapkan empat media demo dan pengguna `id=1` bernama **Teman FlipPlay**.

## Endpoint

| Method | Path | Keterangan |
| --- | --- | --- |
| GET | `/api/media` | Daftar media; paginasi 15 data |
| GET | `/api/media?q=frieren` | Cari judul media |
| GET | `/api/media/{media}` | Detail media dan relasi pengguna |
| POST | `/api/media` | Tambah media (Form Request) |
| PUT/PATCH | `/api/media/{media}` | Ubah media (Form Request) |
| DELETE | `/api/media/{media}` | Hapus media |
| GET | `/api/users/{user}/collection` | Lihat koleksi pengguna beserta media |
| POST | `/api/users/{user}/collection` | Tambah media ke koleksi |
| DELETE | `/api/users/{user}/collection/{media}` | Hapus media dari koleksi |

### Body media (POST/PATCH)

```json
{
  "title": "Contoh Anime",
  "description": "Deskripsi anime.",
  "year": 2024,
  "genre": "Fantasy",
  "episodes": 12
}
```

Judul unik, deskripsi wajib, tahun 1900 hingga lima tahun ke depan, genre wajib, dan episode minimal satu. Kesalahan validasi dikembalikan dengan status `422`.

### Body tambah koleksi

```json
{
  "media_id": 1
}
```

Permintaan duplikat pada koleksi yang sama mengembalikan status `409`. Penghapusan media menghapus relasi pivot secara otomatis.

## Pemeriksaan

- `& $php artisan route:list --path=api`
- `& $php artisan test`

Feature tests mencakup daftar dan pencarian, CRUD, validasi judul duplikat, relasi koleksi, dan pencegahan duplikasi koleksi.
