# Laravel Asynchronous Image Upload

This is a drop-in starter feature for a Laravel 10/11/12 application. It uploads an image, creates a database record, and processes the image in a queued job.

## 1. Copy files into your Laravel project

Copy the folders from this ZIP into the root of your Laravel project, preserving the folder structure.

`routes/web.php` is provided as `routes/web.php.addition.txt` so your existing routes are not overwritten. Copy its route lines into your existing `routes/web.php`.

## 2. Configure the database and queue

In `.env`, configure your database and set:

```env
QUEUE_CONNECTION=database
```

If your Laravel version does not already have a jobs table migration, use the included `create_jobs_table` migration. If your project already has a jobs table migration/table, do not add or run the included jobs migration again.

## 3. Run commands

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

In a second terminal:

```bash
php artisan queue:work
```

Open: http://127.0.0.1:8000/uploads

## 4. What happens

- The upload is validated and saved to `storage/app/public/uploads`.
- A row is created with `pending` status.
- `ProcessImageJob` runs in the background and records image MIME type, file size, width, and height.
- The status changes to `completed`, or `failed` if processing fails.

For production, use a persistent queue worker (Supervisor/systemd or your hosting provider's queue process manager). Do not rely on `php artisan queue:work` running in a temporary terminal.
