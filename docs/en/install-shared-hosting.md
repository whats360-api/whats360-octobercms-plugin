# Installing on a shared PHP host

October CMS 4.x needs PHP 8.2 or newer with `mbstring`, `gd`, `zip`, `curl`,
`openssl`, `pdo`, `tokenizer`, `xml`, `fileinfo` and either `pdo_mysql` or
`pdo_sqlite`. On a shared host you usually get PHP and MySQL through the panel
and no SSH, so the steps below use the file manager and the cron page.

## 1. Get the files onto the host

1. On a machine with composer, run
   `composer create-project october/october october`
   (or upload a project you already have).
2. Zip that folder and upload it through the host's file manager into the
   domain root, then extract it.
3. Copy the two plugin folders from this repository into the project:
   `plugins/whats360/orderalerts` and `plugins/whats360/shopaholic`.

## 2. Create the database

In the panel, create a MySQL database and a user with full rights on it. Write
the four values down: host, database name, user, password.

## 3. Point October at it

Edit `.env` in the project root:

```
APP_ENV=production
APP_URL=https://your-domain.example
APP_KEY=            # filled in step 4
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=the_database_name
DB_USERNAME=the_database_user
DB_PASSWORD=the_database_password
```

## 4. Generate the key and run the migrations

If the host gives you SSH:

```
php artisan key:generate
php artisan october:migrate
```

Without SSH, use the host's terminal or a one-off PHP file that runs the two
commands through the console kernel, then delete it.

## 5. Turn on the scheduler

October needs one cron entry a minute. In the panel's cron page:

```
* * * * * php /path/to/october/artisan schedule:run >> /dev/null 2>&1
```

That single entry runs the plugin's queue command every minute.

## 6. Sign in and set the plugin up

Open `/backend`, sign in, then go to **Settings → Whats360** and fill the
connection tab: the API token, the device (`instance_id`), and the country code.
Then pick the events and write the messages. See `docs/en/screens.md`.

## 7. Check it

Place a test order on the store and watch **Settings → Whats360 Message Log**.
The row should read `sent` with HTTP 200.
