# Tahanan Coffee House — Laravel

This repository is a Laravel rebuild of the Tahanan POS interface. It demonstrates the MVC flow with four pages, controller-provided static sample data, Blade templates, and shared navigation.

## Pages

- `/` — landing page
- `/about` — about page
- `/customers` — customer accounts (five static records)
- `/users` — user accounts (five static records)

## Run locally

```bash
composer install
php artisan key:generate
php artisan serve
```

Open `http://127.0.0.1:8000` in a browser.

## Verify

```bash
php artisan route:list
php artisan test
```
