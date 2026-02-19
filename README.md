# Laravel Video Demo — Minimal Landing Example

This repository is a simplified extract of our current Laravel application.
It is intentionally minimal and contains only:
- 1 route
- 1 controller
- 1 action
- 1 Blade view (landing page)

Business logic and production-specific modules were removed as much as possible.

---

## Route

The demo route is:

`GET /{design_id}/{country}`

Defined in `routes/web.php`:

- Controller: `App\Http\Controllers\SampleLandingController`
- Action: `asyncLandingpageView`
- Constraint: only `design_id = 231922` is accepted (via `where()`)

Example URL:

- `http://127.0.0.1:8000/231922/US?key=test`

---

## Files / Structure

- `routes/web.php`  
  Contains a single route.

- `app/Http/Controllers/SampleLandingController.php`  
  Contains a single action: `asyncLandingpageView`.

- `public/landers/landingpages/231922/en.blade.php`  
  Landing page Blade template.

---

## Setup (Local)

### Requirements
- PHP 8.2+ (recommended)
- Composer

### Install & run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
