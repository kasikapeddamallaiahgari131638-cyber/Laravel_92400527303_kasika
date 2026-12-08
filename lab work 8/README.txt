LARAVEL ADMIN MIDDLEWARE - CLASSROOM SUBMISSION

Purpose
-------
This middleware protects an admin-only route. Only a logged-in user with
role = "admin" can access /admin/dashboard. Other users receive HTTP 403.

Installation
------------
1. Copy app/Http/Middleware/AdminMiddleware.php into the same path in your
   Laravel project.

2. If your users table does not already have a "role" column, create a
   migration:
       php artisan make:migration add_role_to_users_table --table=users
   Copy the contents of the included migration into the generated file.
   (Use the generated migration filename; do not keep two migrations that
   both add the same role column.)

3. Register the middleware alias:

   Laravel 11 / 12:
   In bootstrap/app.php, add this inside the existing withMiddleware call:
       $middleware->alias([
           'admin' => \App\Http\Middleware\AdminMiddleware::class,
       ]);

   Laravel 10:
   In app/Http/Kernel.php, add this to $middlewareAliases:
       'admin' => \App\Http\Middleware\AdminMiddleware::class,

   Do not replace the entire bootstrap/app.php or Kernel.php file. Add the
   alias to the existing configuration.

4. Add the route from routes/admin-routes.php to routes/web.php.

5. Run:
       php artisan migrate

6. Make sure your users table has a role column and set the intended
   administrator's role value to:
       admin
   New users default to:
       user

7. Ensure authentication is configured and create the view:
       resources/views/admin/dashboard.blade.php

Example dashboard view:
       <h1>Admin Dashboard</h1>

Testing
-------
- Log in as a user whose role is "admin", then visit:
  http://127.0.0.1:8000/admin/dashboard
  Expected: route is accessible.
- Log in as a normal user, then visit the same URL.
  Expected: HTTP 403 Unauthorized Access.
- Visit as a guest.
  Expected: redirected to login by the auth middleware.

Important
---------
- This is a set of files/snippets to add to an existing Laravel application,
  not a complete Laravel project.
- If your users table already has a role column, skip the migration.
- Never upload your .env file, passwords, or database credentials.
