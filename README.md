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

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## REST API

Jalankan migrasi database dengan `php artisan migrate`. Route yang memerlukan login menggunakan token Sanctum di header `Authorization: Bearer <token>`.

### Autentikasi

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/api/login` | Publik; body `login` (username/email), `password`, opsional `device_name` |
| POST | `/api/logout` | User login; menghapus token yang sedang dipakai |
| GET | `/api/user` | User login; membaca profil sendiri |

### Game, user, pesanan, dan tiket

| Method | Endpoint | Akses |
|---|---|---|
| GET | `/api/games` | Publik; katalog game aktif beserta opsi dan stok |
| GET | `/api/games/{slug}` | Publik; detail game aktif |
| GET, POST | `/api/orders` | User; baca pesanan sendiri atau membuat pesanan |
| GET, POST | `/api/tickets` | User; baca tiket sendiri atau membuat tiket |
| GET, POST | `/api/admin/users` | Admin; daftar atau membuat user (role `admin`, `helper`, atau `user`) |
| GET, PUT/PATCH, DELETE | `/api/admin/users/{id}` | Admin; baca, ubah, atau hapus user |
| GET, POST | `/api/admin/games` | Admin; daftar atau membuat game |
| GET, PUT/PATCH, DELETE | `/api/admin/games/{id}` | Admin; baca, ubah, atau hapus game |
| POST | `/api/admin/games/{id}/packages` | Admin; menambah opsi top-up |
| PATCH, DELETE | `/api/admin/games/{id}/packages/{packageId}` | Admin; mengubah stok/harga/opsi atau menghapus opsi |
| GET | `/api/helper/tickets` | Helper; membaca tiket |
| PATCH | `/api/helper/tickets/{id}` | Helper; mengubah `reply` dan/atau `status` |

Saat membuat game, kirim data game (`name`, `slug`, `genre`, `icon`, `image`, `tag`, `color`, `currency`, `id_label`, `region`) dan opsional array `packages` berisi `name`, `amount`, `price`, serta `stock`. Opsi top-up dan stok disimpan di database dan digunakan oleh katalog serta proses pesanan.

### Audit perubahan database (MySQL/MariaDB)

File `database/triggers/mysql_audit_triggers.sql` membuat tabel `database_audit_logs` serta trigger `INSERT`, `UPDATE`, dan `DELETE` untuk tabel `users`, `games`, `game_packages`, `orders`, dan `support_tickets`. Jalankan file setelah migrasi aplikasi dengan memilih database aplikasi yang benar, misalnya:

```powershell
Get-Content database\triggers\mysql_audit_triggers.sql | mysql -u <database_user> -p <database_name>
```

Trigger mencatat akun database (`CURRENT_USER()`), ID record, waktu, dan snapshot terpilih. Field password/token dan isi tiket tidak dicatat. Untuk aplikasi dengan koneksi database terpisah, trigger hanya mencatat perubahan pada database tempat trigger dipasang; data audit ini terpisah dari tabel `audit_logs` Laravel. Jangan berikan hak `UPDATE`/`DELETE` pada tabel audit ke akun aplikasi kecuali diperlukan untuk retensi.

## Deploy ke Vercel

Aplikasi Laravel ini dijalankan sebagai container FrankenPHP, bukan sebagai situs statis dengan output `dist`. File `Dockerfile.vercel`, `Caddyfile`, dan `vercel.json` mengatur runtime Laravel serta build aset Vite.

Jika project Vercel yang sudah ada masih memakai framework preset statis, ubah preset-nya menjadi **Container** (atau jalankan `vercel project update --framework container --yes`), lalu deploy ulang. Atur `APP_KEY`, `APP_URL` dengan URL `https://` produksi, `SESSION_SECURE_COOKIE=true`, dan kredensial database MySQL di **Project Settings > Environment Variables**. TLS diterminasi oleh Vercel; jangan paksa cookie secure pada localhost HTTP. Jangan masukkan `.env` ke image atau repository. Untuk sesi/cache yang harus bertahan antar-request atau instance, gunakan penyimpanan eksternal yang sesuai; filesystem container bersifat sementara.

Koneksi Laravel `audit` memerlukan tabel `audit_logs` di database production yang dikonfigurasi untuk koneksi tersebut. Migrasi PHP-nya berada di subfolder, jadi `php artisan migrate` biasa tidak menjalankannya. Jika tabel belum ada dan secret production tidak tersedia untuk Artisan lokal, jalankan `database/migrations/audit/create_audit_logs_table.sql` melalui SQL console pada database production yang benar. File SQL hanya membuat skema dan mencatat migrasi, bukan menyalin data audit lokal. Push ke GitHub saja tidak mengeksekusi SQL.

### Content Security Policy (CSP)

Middleware `SecurityHeaders` mengirim `Content-Security-Policy` dalam mode enforcement: browser memblokir resource yang tidak sesuai dengan allowlist. Inline script dan style dipindahkan ke file JavaScript/CSS same-origin agar tidak memerlukan `'unsafe-inline'`; kebijakan mengizinkan font Google yang digunakan layout. Setelah perubahan policy atau aset, uji beranda, login/daftar, halaman game, pembayaran, dashboard, audit log, dan alur OAuth di staging serta periksa Console browser untuk resource yang sah tetapi terblokir. Jika ada integrasi baru, tambahkan hanya origin/directive yang benar-benar diperlukan. HSTS tetap perlu diaktifkan terpisah hanya setelah domain selalu tersedia lewat HTTPS dan seluruh subdomain yang tercakup juga siap.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
