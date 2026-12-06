# HomeKey — Real Estate Listing Management

Laravel 12 server-rendered property listings. Visitors register and sign in; authenticated members browse community listings and create, update, or delete their own advertisements.

## Requirements

- PHP 8.2+ with PDO SQLite (or PDO MySQL), fileinfo, and mbstring extensions
- Composer 2

## Setup and run

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000. On Windows PowerShell, create the SQLite file with `New-Item database/database.sqlite -ItemType File` instead of `touch`. To use MySQL, configure `DB_CONNECTION=mysql` and the `DB_*` values in `.env` before migrating. Bootstrap is loaded from its public CDN.

Run tests with `./vendor/bin/phpunit`.

## Functionality and security

- Unique-email registration, confirmed passwords and Laravel's `hashed` model cast.
- Session login, session ID regeneration, login throttling, and logout session invalidation/CSRF token rotation.
- Auth middleware protects listing pages; listing changes are scoped through the authenticated user's properties relationship.
- Server-side validation, CSRF form tokens, escaped Blade output and Eloquent parameter binding.
- Uploaded property photos are restricted to JPG/PNG/WebP, 5 MB maximum, and stored on Laravel's public disk.

The `users` and `properties` tables are created by Laravel migrations. `User::properties()` and `Property::user()` provide the one-to-many relationship.

## LMS submission

Exclude `vendor/` and `node_modules/` from the Laravel ZIP and include an exported `.sql` database. Name the ZIP and report `124707846.zip` and `124707846.pdf`. The report must include your own diagrams, screenshots, test results and project discussion.
