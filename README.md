<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Rekap API

The authenticated `/api/rekap` endpoints accept `multipart/form-data`. Configure a long, random `REKAP_API_TOKEN` in the server's `.env` file and send it as an `Authorization: Bearer <token>` header. Keep the token secret and use HTTPS outside local development.

- `POST /api/rekap`: create a recap entry. Required text fields are `tanggal_surat` and `tanggal_kegiatan` (`YYYY-MM-DD`), `no_surat` (unique), `perihal`, `tempat`, `nama_kegiatan`, and `asal_surat`. Optional text fields are `kategori` (`undangan`, `surat_dinas`, `lainnya`), `tujuan`, `perlakuan`, and `ocr_text`. The required `file_excel` accepts `xls`, `xlsx`, or `csv` up to 20 MB. The optional `file_surat` accepts `pdf`, `jpg`, `jpeg`, or `png` up to 20 MB. Optional `dokumen[]` accepts additional archive files (`pdf`, `doc`, `docx`, `xls`, `xlsx`, `csv`, `txt`, `jpg`, `jpeg`, `png` up to 20 MB).
- `PUT` / `PATCH /api/rekap/{rekap}`: update or revise an existing recap and optionally replace `file_excel` or `file_surat`.
- `POST /api/rekap/{rekap}/dokumen`: attach an additional important document (`judul`, optional `jenis`, optional `catatan`, required `file`) to an existing recap.

Storage disk is configured via `REKAP_STORAGE_DISK` (falls back to `FILESYSTEM_DISK`, default `local` at `storage/app/private`). For serverless deployments such as Vercel, set `REKAP_STORAGE_DISK=s3` (compatible with S3 / Cloudflare R2) and configure an external database (`DB_CONNECTION`).

Run the database migrations with `php artisan migrate`. For example:

```sh
curl -X POST http://localhost:8000/api/rekap \
  -H "Authorization: Bearer $REKAP_API_TOKEN" \
  -F "tanggal_surat=2026-12-06" \
  -F "no_surat=001/ABC/XII/2026" \
  -F "perihal=Undangan kegiatan" \
  -F "tempat=Jakarta" \
  -F "nama_kegiatan=Rapat koordinasi" \
  -F "tanggal_kegiatan=2026-12-10" \
  -F "asal_surat=Instansi pengirim" \
  -F "file_excel=@rekap.xlsx" \
  -F "file_surat=@surat.pdf"
```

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
