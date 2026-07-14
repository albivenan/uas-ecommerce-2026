# VINZZ Furniture (Jati Pertiwi) — Agent Guide

## Stack
- Laravel 8 + PHP 8.x, MySQL (`furniture_db`), Node 14+
- Tailwind CSS 3 + Alpine.js 3 (CDN) + Font Awesome (CDN)
- Laravel Mix 6 (webpack) builds assets: `resources/js/app.js -> public/js`, `resources/css/app.css -> public/css`
- Auth: custom role-based (admin/customer) via middleware, Sanctum for API tokens
- Cart: session-based (`Session::get('cart', [])`), NOT the DB `Cart` model
- No frontend framework (Vue/React), just Blade + Alpine.js

## Commands
| Action | Command |
|--------|---------|
| Dev server | `php artisan serve` |
| Assets (dev) | `npm run dev` or `npm run development` |
| Assets (prod) | `npm run production` or `npm run prod` |
| Watch assets | `npm run watch` |
| Migrate + seed | `php artisan migrate --seed` |
| Seed only | `php artisan db:seed` |
| Run tests | `vendor/bin/phpunit` |
| Storage link | `php artisan storage:link` |
| Make model | `php artisan make:model ModelName -m` |

No lint, typecheck, or code style commands configured.

## Architecture
- **Public routes**: `HomeController`, `ProductController`, `CategoryController` (index/show)
- **Guest routes**: `AuthController` (login/register), guarded by `prevent.back.login` middleware
- **Customer routes** (`auth` + `role:customer`): `CartController`, `CheckoutController`, `OrderController`
- **Admin routes** (`auth` + `admin`, prefix `admin`, name `admin.*`): `DashboardController`, `OrderManagementController`, `CategoryController`, `ProductManagementController`, `CustomerController` (index/show), `ThemeController`
- Custom middleware: `AdminMiddleware`, `CheckRole`, `CustomerMiddleware`, `PreventBackToLogin`

## Models & DB
- `User` — role: `admin` | `customer`; has `phone`, `address`; methods `isAdmin()`, `isCustomer()`
- `Category` — has many `Product`
- `Product` — belongs to `Category`, fields: name, slug, description, material, dimensions, color, price, stock, image, is_active
- `Order` — auto-generates `order_number` as `ORD-{uniqid}` on create; status: pending/processing/shipped/delivered/cancelled; payment_status: pending/paid/failed
- `OrderDetail` — pivot (order_id, product_id, quantity, price)
- `Theme` — name, primary_color, secondary_color, is_active; shared to all views as `$activeTheme` via `AppServiceProvider`
- Migrations: 10 total, prefixed `2024_03_21_*` (categories, products, orders, order_details, carts) + `2026_04_13_*` (themes)

## Seeders
Run in order: `AdminSeeder` → `CategorySeeder` → `ProductSeeder`
- Admin credentials: `admin@vinzzfurniture.com` / `admin123`

## Cart behavior
Session-based array keyed by product ID. Each item: id, name, price, quantity, image. Count derived from `array_sum(array_column($cart, 'quantity'))`.

## Theming
Dynamic CSS variables via `Theme` model: `--color-primary` (default `#801030`), `--color-secondary` (default `#1a1a1a`). Referenced in Tailwind as `jati-red` / `jati-charcoal`. Activate via `POST /admin/themes/{theme}/activate`.

## Tests
Minimal — only stock `ExampleTest.php` in Unit and Feature suites. DB testing is commented out in phpunit.xml (no sqlite in-memory).

## Conventions
- Views: Blade, in `resources/views/` organized by domain (admin/, cart/, checkout/, orders/, products/, categories/, auth/, profile/, layouts/)
- Layouts: `layouts/app.blade.php` (public), `layouts/admin.blade.php` (admin)
- CSS: Tailwind utility classes, no custom CSS files
- JS: Alpine.js for interactivity (inline `x-data`, `x-show`), no separate JS framework
- Flashes: session keys `success`, `error`, `info` rendered in layout
- Language: Indonesian (UI text, comments, flash messages)
