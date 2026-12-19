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
