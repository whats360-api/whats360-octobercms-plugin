# Building the upload package for a host without SSH

A shared host usually gives no composer and no terminal. The package below is a
complete October project with `vendor/` already in it, so it only needs to be
uploaded, given a database, and migrated once.

## Build it

From a machine with PHP and composer:

```
composer create-project october/october october
cp -r <this repo>/plugins/whats360 october/plugins/
cd october && php artisan october:migrate     # optional: proves it boots
```

Then zip the folder, leaving out the files that must not travel:

```
zip -r whats360-october-live.zip october \
  -x 'october/.env' 'october/database/*.sqlite' 'october/storage/logs/*' \
     'october/storage/framework/cache/*' 'october/storage/framework/sessions/*' \
     'october/storage/framework/views/*'
```

Drop `install-web.php` (below) into the project root before zipping.

## install-web.php

```php
<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

header('Content-Type: text/plain; charset=utf-8');

if (trim((string) env('APP_KEY')) === '') {
    \Illuminate\Support\Facades\Artisan::call('key:generate', ['--force' => true]);
    echo \Illuminate\Support\Facades\Artisan::output();
}

\Illuminate\Support\Facades\Artisan::call('october:migrate', ['--no-interaction' => true]);
echo \Illuminate\Support\Facades\Artisan::output();

echo "Done. Delete this file now.\n";
```

## On the host

1. Upload the zip into a subfolder of the domain (or a subdomain root) and
   extract it. Do not touch any folder that already serves a site.
2. Create an empty MySQL database and user.
3. Write `.env` next to `artisan` with `APP_URL`, the four `DB_*` values, and
   `APP_ENV=production`. Leave `APP_KEY` empty.
4. Open `install-web.php` once in the browser. It sets the key and runs the
   migrations. Delete it immediately afterwards.
5. Open `/backend`, create the admin user, then set the plugin up under
   **Settings → Whats360**.

## What to remove afterwards

The whole folder can be deleted when the test is done. Nothing is written
outside it except the database the panel created.
