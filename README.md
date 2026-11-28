<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Deploy ke EthioDeploy

Repository ini sudah menyediakan `Dockerfile` dan `.dockerignore`. Buat/deploy project dari folder backend ini, pilih Dockerfile, lalu atur environment variables di dashboard EthioDeploy (jangan commit `.env`).

Gunakan `.env.ethiodeploy.example` sebagai daftar variabel. Isi dashboard dengan:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://laravel-2610032-20261.ethiodeploy.app`
- `APP_KEY`: hasil `php artisan key:generate --show`, dijalankan dari terminal lokal atau terminal project. Simpan hasilnya hanya di Env Vars.
- `DB_CONNECTION=mysql`
- `DB_HOST`: hostname MySQL add-on saja (tanpa `mysql://`, port, atau path; jangan gunakan `127.0.0.1`).
- `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`: ambil dari kredensial MySQL add-on. Jangan masukkan kredensial ke Git atau chat.
- `CACHE_STORE=file`, `SESSION_DRIVER=file`, `QUEUE_CONNECTION=sync`
- `FILESYSTEM_DISK=public`

Jangan isi `DB_URL` sekaligus dengan variabel `DB_HOST`/`DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD`. Gunakan satu cara konfigurasi saja. Setelah memperbarui Env Vars, buka terminal/console project di EthioDeploy dan jalankan:

```sh
php artisan config:clear
php artisan migrate:status
php artisan migrate --force
php artisan storage:link --force
php artisan optimize:clear
```

`migrate:status` harus dapat terhubung tanpa error 1045 sebelum migrasi dijalankan. Uji deployment dengan membuka `https://laravel-2610032-20261.ethiodeploy.app/up` (harus merespons HTTP 200). Registrasi API berada di `POST /api/register`.

Jika SQL Editor EthioDeploy tetap menampilkan `Access denied ... @127.0.0.1`, periksa/reset kredensial atau koneksi MySQL add-on dari dashboard EthioDeploy. Itu adalah kegagalan autentikasi/host database, bukan error route Laravel. Pastikan aplikasi memakai hostname add-on internal sebagai `DB_HOST`, bukan `localhost` atau `127.0.0.1`.

Catatan: file yang diunggah ke disk `public` dapat hilang jika filesystem container tidak persisten. Gunakan storage persisten/object storage EthioDeploy sebelum mengandalkan foto profil di production.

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
