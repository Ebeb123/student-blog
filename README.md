# Laravel Student Blog

A mini-blog application built for a BSIT lab exercise.

## Features
- **Blade Layouts**: Uses a master layout with `@yield` and `@extends`.
- **Resourceful Routing**: Managed via `PostController`.
- **Security**: Includes custom `EnsureUserIsAdmin` middleware and CSRF protection.
- **Validation**: Uses `StorePostRequest` for form data integrity.

## How to Run
1. Clone the repo: `git clone [your-link-here]`
2. Install dependencies: `composer install` and `npm install`
3. Setup environment: `cp .env.example .env` and `php artisan key:generate`
4. Run the server: `php artisan serve`