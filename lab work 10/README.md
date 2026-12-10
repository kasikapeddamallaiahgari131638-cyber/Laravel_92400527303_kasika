# Laravel Product API + Blade Practical

This is a practical source-code package to add to an existing Laravel application.
It is not a complete Laravel framework installation; create a Laravel project first,
then copy these files into it, keeping the folder structure.

## Requirements
- PHP and Composer
- Laravel
- MySQL (or another Laravel-supported database)
- Node/browser not required for the Fetch API pages

## Setup
1. Create/open your Laravel project.
2. Copy the contents of this ZIP into the Laravel project root, merging folders.
3. Configure `.env` with your database name, username and password.
4. If `routes/api.php` does not exist, run `php artisan install:api`.
5. Run:
   ```bash
   php artisan migrate
   php artisan route:list --path=api
   php artisan serve
   ```
6. Open:
   - Home: http://127.0.0.1:8000
   - Product list: http://127.0.0.1:8000/products
   - Add product: http://127.0.0.1:8000/products/create

## API endpoints
- GET `/api/products` - list products
- POST `/api/products` - create a product
- GET `/api/products/{product}` - show one product
- PUT/PATCH `/api/products/{product}` - update a product
- DELETE `/api/products/{product}` - delete a product

POST JSON example:
```json
{
  "name": "Laptop",
  "price": 45000,
  "description": "HP Laptop"
}
```

## GitHub
Do not upload `.env`, passwords, `vendor/`, or `node_modules/`.
The Laravel `.gitignore` should exclude these files.
