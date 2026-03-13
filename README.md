# Books Management

A Laravel simple application for managing **Books**, **Authors**, and **Publishers** with JWT-authenticated REST API and a Livewire-based web UI.

## Stack

- **Laravel** 12
- **PHP** 8.2+
- **JWT** (tymon/jwt-auth) for API authentication
- **Livewire** for the web interface (lists and modals)
- **L5-Swagger** for OpenAPI documentation

## Features

- **REST API** (`/api/*`): CRUD for books, authors, publishers; register, login, logout, and `me` via JWT
- **Web app**: Login/register, dashboard, and Livewire pages for Publishers, Authors, and Books (create/update modals, calling the API with JWT)
- **API docs**: Swagger UI at `/api/documentation` (generate with `php artisan l5-swagger:generate`)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
```

Optional: build frontend assets and run dev server:

```bash
npm install && npm run build
# or for development
npm run dev
php artisan serve
```

## Seeded data

After `php artisan migrate --seed`:

- **1 user**: `test@example.com` / `password`
- **3 publishers**, **3 authors**, **3 books** (see `database/seeders/`)

To reset and reseed:

```bash
php artisan migrate:fresh --seed
```

## License

The Laravel framework is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
