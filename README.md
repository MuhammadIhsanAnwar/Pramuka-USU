<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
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

## Penjadwalan Heregistrasi

Penonaktifan akun Peserta Didik yang melewati tenggat dijalankan setiap menit oleh Laravel Scheduler. Pastikan server menjalankan `schedule:run` setiap menit, misalnya dengan cron:

```cron
* * * * * cd /path/to/Pramuka-USU && php artisan schedule:run >> /dev/null 2>&1
```

Sebagai fallback, akun yang terlambat juga dinonaktifkan saat mencoba membuka panel pengguna.

Akun yang dihapus dari panel menggunakan soft delete (`users.deleted_at`), sehingga akun tidak dapat digunakan lagi dan tidak muncul pada daftar normal, tetapi riwayat presensi, agenda, berita, galeri, heregistrasi, serta data profil tetap tersimpan beserta atribusinya. Menonaktifkan akun juga hanya mengubah status aktif dan tidak menghapus data terkait.

Saat memperbarui instalasi lama, jalankan `php artisan migrate` agar migrasi kompatibilitas menambahkan `users.deleted_at` bila kolom tersebut belum tersedia.

## Optimasi Produksi

Setelah environment production dan koneksi database tersedia, jalankan migrasi lalu bangun cache Laravel pada server:

```bash
php artisan migrate --force
php artisan optimize
```

`optimize` membangun cache konfigurasi, route, event, dan Blade view. Setelah mengubah environment atau route, jalankan `php artisan optimize:clear` lalu `php artisan optimize` kembali. Jangan membuat cache konfigurasi dari environment lokal untuk kemudian menyalinnya ke server.

Atur `CACHE_STORE=file` pada environment production agar pembacaan cache tidak menambah query database; untuk beberapa server aplikasi atau Redis yang tersedia, gunakan `CACHE_STORE=redis` dan konfigurasi Redis pada environment server. Pastikan direktori `storage/framework/cache` dapat ditulis oleh PHP.

Untuk menggunakan CDN, atur `ASSET_URL` ke origin/CDN yang menyajikan isi folder `public` (termasuk `storage` bila foto publik juga akan melalui CDN). Biarkan kosong bila aset disajikan oleh web server aplikasi.

Listing publik menggunakan paginasi; gambar konten yang berada di bawah lipatan halaman dimuat secara lazy. Web server Apache juga mengirim cache browser untuk aset statis; file JavaScript/CSS Vite yang sudah memiliki hash dapat disimpan lebih lama.

## Pencarian Semantik

Ikon pencarian di navbar mengindeks konten publik Tentang, Sejarah, Berita, Agenda, Galeri, dan Kontak. Pada MySQL/MariaDB, indeks RDF lokal dijalankan melalui SPARQL dengan ARC2; tabel triplestore dibuat otomatis saat pencarian pertama, jadi pengguna database aplikasi perlu memiliki izin membuat tabel. SQLite tetap didukung untuk pengujian dan memakai matcher semantik lokal.

## Folder Arsip dan Galeri

Admin dapat membuat folder dari menu Manajemen Konten. Folder Arsip menerima hingga 100 berkas (maksimal 20 MB per berkas), sedangkan folder Galeri menyediakan aksi untuk mengunggah hingga 100 foto sekaligus (maksimal 4 MB per foto). Foto yang diunggah tetap menjadi item galeri terpisah agar tampil di halaman publik; album galeri lama juga tetap dipertahankan sebagai folder.

## Surat Masuk dan Surat Keluar

Surat Masuk diurutkan dari tanggal surat yang paling lama ke paling baru, sehingga surat terbaru berada di bagian bawah. Admin dapat mengedit data maupun berkas surat masuk. Surat Keluar dikelola di panel admin dengan jenis Surat Dinas, Surat Keputusan, Nota Dinas, atau Surat UKM. Pemberitahuan email dapat ditujukan ke semua pengguna aktif, Pembina, Peserta Didik, atau pengguna yang dipilih; penerima dapat mengunduh berkas setelah masuk ke akun.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
