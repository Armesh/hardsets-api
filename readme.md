<p align="center"><img src="https://laravel.com/assets/img/components/logo-laravel.svg"></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/d/total.svg" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/v/stable.svg" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/license.svg" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel attempts to take the pain out of development by easing common tasks used in the majority of web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, yet powerful, providing tools needed for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of any modern web application framework, making it a breeze to get started learning the framework.

If you're not in the mood to read, [Laracasts](https://laracasts.com) contains over 1100 video tutorials on a range of topics including Laravel, modern PHP, unit testing, JavaScript, and more. Boost the skill level of yourself and your entire team by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for helping fund on-going Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell):

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[British Software Development](https://www.britishsoftware.co)**
- [Fragrantica](https://www.fragrantica.com)
- [SOFTonSOFA](https://softonsofa.com/)
- [User10](https://user10.com)
- [Soumettre.fr](https://soumettre.fr/)
- [CodeBrisk](https://codebrisk.com)
- [1Forge](https://1forge.com)
- [TECPRESSO](https://tecpresso.co.jp/)
- [Runtime Converter](http://runtimeconverter.com/)
- [WebL'Agence](https://weblagence.com/)
- [Invoice Ninja](https://www.invoiceninja.com)

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Known-working software versions for Hardsets

Use these versions to reproduce the working local Docker setup. Docker provides them; you don't need to install them separately on Windows.

| Software | Version | Configuration |
| --- | --- | --- |
| PHP | 7.2.34 | Apache runtime and CLI build stage |
| MySQL | 8.0.33 | Use `mysql_native_password` for compatibility with PHP 7.2 |
| Redis | 8.4 | Docker image: `redis:8.4-bookworm` |
| Laravel | 5.7.13 | Locked in `composer.lock` |
| Composer | 1.10.14 | Docker verifies the SHA-256 checksum and installs dependencies from `composer.lock` |

**Local use only:** PHP 7.2 and Laravel 5.7 are no longer supported.

## Run Hardsets locally with Docker

Start Docker Desktop in Linux container mode. Keep `.env` and `hardsetsDB.sql` beside `compose.yaml`, then run from this directory:

```powershell
docker compose up -d --build
docker compose logs -f app
```

Once Apache starts, open <http://127.0.0.1:6006/>. API routes are under `/api`.
Ctrl+C stops following the logs, not the containers. Edit the project `.env` for local settings.
Compose mounts it read-only at `/var/www/html/.env`. After edits, run `docker compose up -d --force-recreate app`.
For a different port, update both `HARDSETS_PORT` and `APP_URL`. Set `WEB_UI_URL` to your frontend URL.

From Windows, connect to MySQL at `127.0.0.1:3307` using `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` from `.env`.
To change the Windows port, edit `MYSQL_HOST_PORT` and run `docker compose up -d`. Leave Laravel's `DB_HOST=mysql` and `DB_PORT=3306` unchanged.

- Stop: `docker compose down`. Start again: `docker compose up -d`. Rebuild after code changes with `docker compose up -d --build`.
- MySQL stores its live files in the Git-ignored `./mysql-data/` folder on Windows. Removing containers or running `docker compose down -v` does not delete this folder.
- An empty folder initializes from `hardsetsDB.sql`, not from any previous Docker volume. Existing volume data is not migrated automatically. Keep `DB_DATABASE=hardsets` to match the dump. Changing the password in `.env` alone does not update an existing MySQL user.
- Keep the Git-ignored `.env` private and backed up. It contains the Laravel and JWT keys. The app runs `php artisan cache-hardsets` on startup. Email goes to the Laravel log.

## Custom Notes
Use Composer 1.10.14
Need install Redis also in server

composer install
php artisan key:generate
php artisan cache-hardsets

See readme_pic1.jpg for files you need create when adding a new element.
When add new route in api.php, you need make the permission for it also in db, and assign the new permission to a role. Then you have to 
php artisan cache:clear

On first initialization, MySQL runs `hardsetsDB.sql` followed by `after-import.sql` so new exercise IDs start at 1000.
For a database initialized before this change, run `after-import.sql` once in your MySQL client. Restarting containers will not run it again.

Do note the model boot functions in AppServiceProvider

SelectShow Exercises table and function
Prepare user guide quickstart page/video
