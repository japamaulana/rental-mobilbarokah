# Barokah Warna-Warni (Rental Mobil)

Website katalog rental mobil berbasis Laravel 12 dan PostgreSQL. Pengunjung bisa melihat dan mencari mobil, membaca serta menulis ulasan, lalu memesan lewat WhatsApp. Admin mengelola mobil dan memoderasi ulasan dari panel admin.

## Fitur

- **Katalog mobil** dengan pencarian dan filter (nama, transmisi, rentang harga, rentang tahun) yang berjalan tanpa reload halaman, plus paginasi. Tanpa JavaScript, filter tetap bekerja sebagai form biasa.
- **Halaman detail mobil** dengan rating rata-rata dan ulasan penyewa.
- **Ulasan dengan moderasi**: ulasan baru disimpan sebagai *menunggu* dan baru tampil setelah disetujui admin.
- **Panel admin**: dashboard, CRUD mobil dengan upload foto, dan moderasi ulasan (setujui, sembunyikan, hapus). Bisa dipakai dari ponsel.
- **Pemesanan via WhatsApp**: nomor tujuan diatur lewat `WHATSAPP_NUMBER`.

## Desain

Arah visual (palet hijau dari brosur, font Barlow, motif pelat nomor untuk harga, dial ENERGY 2 / RHYTHM 2 / MOTION 1) tercatat di [DESIGN.md](DESIGN.md). Nama brand, alamat, telepon, dan tautan sosial diatur di satu tempat: `config/rental.php`.

## Tech stack

- Laravel 12, PHP 8.2+
- PostgreSQL (SQLite in-memory untuk test)
- Blade, Tailwind CSS v4, Vite
- Font Barlow dan Bootstrap Icons di-host sendiri (tanpa CDN)

## Instalasi

Prasyarat: PHP 8.2+ dengan ekstensi `pdo_pgsql`, Composer, Node.js 20+, dan PostgreSQL.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Isi koneksi database di `.env` (`DB_*`), lalu isi `ADMIN_USERNAME` dan `ADMIN_PASSWORD` (minimal 12 karakter). Seeder akan berhenti dengan error kalau password belum diisi.

Kalau belum punya PostgreSQL, bisa jalankan lewat Docker:

```bash
docker run -d --name rental-mobil-db -p 5432:5432 \
  -e POSTGRES_DB=rental_mobil_db -e POSTGRES_USER=rental_user -e POSTGRES_PASSWORD=ganti_password \
  postgres:16
```

Lalu siapkan database dan aset:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Untuk development, `composer run dev` menjalankan server, queue, log, dan Vite sekaligus.

Gambar mobil bawaan seeder dibaca dari `public/images/cars/`. Folder ini tidak ikut di-commit, jadi salin gambarnya secara manual atau upload ulang lewat panel admin.

## Panel admin

Login di `/secret-admin-login` dengan akun dari `ADMIN_USERNAME` dan `ADMIN_PASSWORD`. Percobaan login dibatasi 5 kali per menit untuk setiap kombinasi username dan IP.

## Test

```bash
php artisan test
```

Feature test mencakup katalog, filter, angka hero dari data asli, judul halaman, ulasan dan moderasinya, login admin, rate limit, CRUD mobil (termasuk penghapusan file gambar), dan header keamanan.

## Konfigurasi

| Variabel | Fungsi | Default |
|---|---|---|
| `ADMIN_USERNAME` / `ADMIN_PASSWORD` | Akun admin awal yang dibuat seeder | `admin` / wajib diisi |
| `WHATSAPP_NUMBER` | Nomor tujuan tombol "Pesan" | `628128892853` |
| `PHONE_DISPLAY` | Nomor yang ditulis di halaman | `0812-8892-853` |
| `RATE_LIMIT_LOGIN` | Percobaan login per menit | `5` |
| `RATE_LIMIT_REVIEW` | Kiriman ulasan per menit per IP | `5` |
| `RATE_LIMIT_SEARCH` | Permintaan pencarian per menit per IP | `30` |

Detail keamanan ada di [SECURITY.md](SECURITY.md).

## Lisensi

MIT. Dibuat oleh Japa Maulana.
