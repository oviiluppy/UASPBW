<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="[def]"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


[def]: ttps://github.com/laravel/framework/action

# Telur Kampung

Sistem informasi untuk usaha peternakan telur ayam kampung. Aplikasi web ini membantu mengelola **stok, harga, pelanggan, penjualan, teks promosi, dan laporan** dalam satu tempat.

> Tugas Pemrograman Berbasis Web, Kelompok 4.

## Fitur

| Menu | Fungsi |
|---|---|
| **Dashboard** | Ringkasan stok, harga berlaku, penjualan bulan ini, transaksi hari ini, grafik penjualan 7 hari, dan transaksi terbaru |
| **Persediaan** | Catat telur masuk (hasil panen), kurangi stok (pecah, rusak, busuk), dan riwayat pergerakan stok dengan stok akhir |
| **Harga** | Atur harga jual per kilogram beserta tanggal berlaku, alasan, dan riwayat perubahan harga |
| **Pelanggan** | Tambah, ubah, dan hapus data pembeli (nama dan nomor telepon) |
| **Transaksi** | Catat dan ubah penjualan. Harga per kg dan total terisi otomatis, stok berkurang otomatis |
| **Teks Promosi** | Susun teks promosi otomatis dari stok dan harga terbaru, siap disalin untuk Story WhatsApp |
| **Laporan** | Laporan penjualan dan persediaan berdasarkan periode, bisa dicetak atau disimpan sebagai PDF |

Tampilan responsif: sidebar di komputer, navigasi bawah di ponsel.

## Peran pengguna

| Fitur | Pemilik | Pemasaran |
|---|:---:|:---:|
| Dashboard | semua data | hanya penjualan yang ia catat |
| Persediaan | ✅ | ❌ |
| Harga | ✅ | ❌ |
| Pelanggan | ✅ | ✅ |
| Transaksi | semua transaksi | hanya transaksi yang ia catat |
| Teks Promosi | ✅ | ✅ |
| Laporan | transaksi dan persediaan | hanya penjualan yang ia catat |

## Akun demo

Akun dibuat otomatis oleh seeder.

| Peran | Email | Kata sandi |
|---|---|---|
| Pemilik | `pemilik@email.com` | `password123` |
| Pemasaran | `pemasaran@email.com` | `password123` |

## Teknologi

- PHP 8.1 atau lebih baru
- Laravel 10
- MySQL / MariaDB
- Blade, CSS biasa (tanpa framework CSS), dan sedikit JavaScript
- Font Inter (Google Fonts)

## Cara menjalankan

Kebutuhan: PHP 8.1+, Composer, dan MySQL (misalnya dari XAMPP).

1. **Unduh proyek**
   ```bash
   git clone https://github.com/oviiluppy/UASPBW.git
   cd UASPBW
   ```

2. **Pasang dependensi**
   ```bash
   composer install
   ```

3. **Siapkan file pengaturan**
   ```bash
   copy .env.example .env      # Windows
   # cp .env.example .env      # Mac / Linux
   php artisan key:generate
   ```
   Buka `.env` dan sesuaikan bagian database bila perlu. Bawaannya cocok untuk XAMPP:
   ```
   DB_DATABASE=telur_kampung
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Nyalakan MySQL** (di XAMPP klik *Start* pada MySQL).

5. **Buat tabel dan isi data contoh**
   ```bash
   php artisan migrate --seed
   ```
   Jika Laravel menanyakan apakah database `telur_kampung` ingin dibuat, jawab `yes`.

6. **Jalankan aplikasi**
   ```bash
   php artisan serve
   ```
   Buka <http://127.0.0.1:8000> lalu masuk dengan salah satu akun demo di atas.

Untuk mengulang dari awal dengan data contoh (menghapus semua data):
```bash
php artisan migrate:fresh --seed
```

## Struktur database

| Tabel | Isi |
|---|---|
| `users` | akun pengguna beserta peran (`pemilik` / `pemasaran`) |
| `pelanggan` | data pembeli |
| `harga_telur` | riwayat harga per kg dan tanggal berlaku |
| `transaksi_penjualan` | penjualan (pelanggan, jumlah kg, harga, total, pencatat) |
| `stok_telur` | pergerakan stok masuk dan keluar |
| `promosi` | riwayat teks promosi |

Stok saat ini dihitung dari total stok masuk dikurangi total stok keluar. Setiap penjualan otomatis membuat catatan stok keluar.

## Struktur kode

```
app/Http/Controllers/   logika tiap menu
app/Models/             model Eloquent
app/Support/Fmt.php     format rupiah, kg, dan tanggal
database/migrations/    struktur tabel
database/seeders/       data contoh dan akun demo
resources/views/        tampilan Blade (layouts, partials, dan satu folder per menu)
routes/web.php          daftar rute dan pembatasan peran
public/css/app.css      gaya tampilan
```

## Pemecahan masalah

- **419 Page Expired**: muat ulang halaman login dengan `Ctrl + F5`, lalu coba lagi.
- **Tidak bisa terhubung ke database**: pastikan MySQL sudah *Start* dan isi `.env` sesuai, lalu jalankan `php artisan config:clear`.
- **Tampilan lama masih muncul**: jalankan `php artisan view:clear` dan muat ulang dengan `Ctrl + F5`.