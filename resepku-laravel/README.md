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

## ResepKu API (JWT)

Run `php artisan migrate --seed` to prepare the database, create the local test account, and import the 16 recipes and photos from the PHP website. The Laravel copy is stored in `database/seeders/data/resep.json` and `public/images`; the original PHP website remains unchanged. For local testing, the seeder creates `test@example.com` with password `password`; do not use these credentials in production.

1. Send `POST /api/login` with JSON containing `email` and `password`.
2. Copy the returned `access_token`.
3. Send `Authorization: Bearer <access_token>` with requests to `GET`, `POST`, `PUT`, or `DELETE /api/programs` and `/api/resep`.

The `programs` endpoint uses the existing recipe data model. Set `JWT_SECRET` to a strong, unique value in production; when it is unset, the application uses `APP_KEY`. Tokens expire after 60 minutes by default, configurable with `JWT_TTL`.

## Week 12–14: Upload, API integration, and SEO

- Run `php artisan storage:link` once so uploaded public recipe images can be served from `/storage`.
- Recipe images accept JPG, PNG, or WebP up to 2 MB. The database stores the generated storage path; the recipe page generates descriptive slugs and image alt text.
- The recipe page includes a JWT login panel that fetches and manages recipes through the protected API. The token stays in page memory and is cleared on logout.
- Set `FRONTEND_ORIGINS` to the exact frontend origin(s), separated by commas; do not use `*` in production. For the class example, use `http://localhost:3000`.
- `/robots.txt` and `/sitemap.xml` are generated by Laravel. Set `APP_URL` to the public site URL; production URLs are generated with HTTPS. Configure the production web server or proxy to provide a valid TLS certificate and redirect HTTP to HTTPS.

Run the application with `php artisan serve` and verify the feature suite with `php artisan test`.
