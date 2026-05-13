# Payment Monitor (Laravel 12)

Web tool for monitoring payments. Built with Laravel 12, Yajra DataTables, jQuery + AJAX, role-based access (spatie/laravel-permission), following SOLID principles.

## Features
- Login / register (Laravel UI scaffolding extended)
- Roles: `admin`, `manager`, `viewer` (spatie/laravel-permission)
- Payments CRUD with permission-gated create/edit/delete
- Server-side Yajra DataTable for payments listing
- jQuery + AJAX for create/edit/delete (modal-based)
- SOLID: Repository + Service contracts (`PaymentRepositoryInterface`, `PaymentServiceInterface`), thin controllers, single-responsibility classes, dependency injection via service provider

## Roles & permissions
| Role    | View | Create | Edit | Delete |
|---------|------|--------|------|--------|
| admin   | yes  | yes    | yes  | yes    |
| manager | yes  | yes    | yes  | no     |
| viewer  | yes  | no     | no   | no     |

`Create new record depends on role` is enforced via the `payments.create` permission and the `can:payments.create` middleware on the route, plus a server-side check in `PaymentService::create()`.

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
# configure DB in .env
php artisan migrate --seed
php artisan serve
```

Default users (created by seeder):
- admin@example.com / password (admin)
- manager@example.com / password (manager)
- viewer@example.com / password (viewer)

## SOLID notes
- **S**: `PaymentRepository` only persists; `PaymentService` only orchestrates business rules; `PaymentsDataTable` only formats DataTable response; controllers only translate HTTP <-> service.
- **O**: New behaviors (e.g. notifications) extend service via decorators, no controller change.
- **L**: Any `PaymentRepositoryInterface` impl can replace the Eloquent one.
- **I**: Separate `PaymentRepositoryInterface` and `PaymentServiceInterface`.
- **D**: Controllers depend on interfaces; bindings registered in `RepositoryServiceProvider`.
