# Repository Guidelines

## Project Structure & Module Organization

This is a Laravel library management application with a Python AI service. PHP code lives in `app/`; routes are in `routes/`; Blade views and frontend assets are under `resources/`. Migrations, factories, and seeders are in `database/`. AI modules are in `ai_service/`. PHPUnit tests are in `tests/Feature` and `tests/Unit`; public entry points and built assets are in `public/`. Do not commit generated dependencies (`vendor/`, `node_modules/`).

## Build, Test, and Development Commands

- `composer install` installs PHP dependencies; `npm install` installs frontend dependencies.
- `composer run setup` installs dependencies, prepares the environment, migrates, and builds assets. Review `.env.example` and configure local services.
- `composer run dev` starts the Laravel server, queue listener, log tail, and Vite development server.
- `npm run build` compiles frontend assets for production.
- `composer test` (or `php artisan test`) clears cached configuration and runs the PHPUnit suite. The test database is configured as in-memory SQLite in `phpunit.xml`.
- `vendor/bin/pint` formats PHP code using Laravel Pint.

## Coding Style & Naming Conventions

Follow Laravel conventions: PSR-4 classes under `App\\` map to `app/`; use PascalCase classes, camelCase methods and variables, and snake_case database fields. Tests use descriptive `test_...` methods in `*Test.php` files. Use four spaces and UTF-8 with LF endings (`.editorconfig`); YAML uses two spaces. Keep Python modules in `ai_service/` and follow existing naming.

## Testing Guidelines

Add feature tests for routes, authorization, and library workflows; use unit tests for isolated logic. Place them in `tests/Feature` or `tests/Unit`, following existing PHPUnit conventions. Use `RefreshDatabase` for database tests. Run `php artisan test` before submitting; cover bug fixes and new behavior.

## Commit & Pull Request Guidelines

Git history contains only generic setup messages, so no commit convention is established. Use concise imperative subjects, such as `Add book copy barcode search`. Pull requests should describe the change, note configuration or migration steps, link related issues, and include UI screenshots when relevant. Report tests and builds run.

## Security & Configuration

Keep secrets in the local `.env` file and never commit credentials or production data. Use `.env.example` to document required configuration keys without real secret values. Review migration and seeder changes for safe behavior before applying them to shared databases.
