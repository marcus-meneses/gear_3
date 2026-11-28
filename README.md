# Gear Framework

A lightweight, modular MVC PHP framework with built-in services, lifecycle hooks, role-based route authorization, and a Bash scaffolding CLI.

## Requirements

- PHP 8.1+ (with `pdo` and `pdo_mysql`)
- Apache with `mod_rewrite` (or equivalent front-controller rewrite to `index.php`)
- MySQL / MariaDB (optional, required for `DataAccess` / `Model` services)

## Quick Start

1. Copy `.env.example` to `.env` and fill in your environment settings:
   ```bash
   cp .env.example .env
   ```
2. Point your web server document root to this directory (or run `php -S localhost:8000` for local testing).
3. Use the included CLI to scaffold modules, models, views, and widgets:
   ```bash
   ./gear help
   ./gear new module blog
   ```

## Project Structure

- `index.php` / `gear.php` — Front controller and bootstrap
- `core/primitives/` — Base `App`, `Controller`, `Model`, `View`, `Service`, `Plugin`, and `PrimitiveException` classes
- `core/exceptions/` — Framework exception classes
- `core/cli/` — Bash CLI for scaffolding and configuration
- `application/config/` — App configuration (`config.php`), autoloading (`autoload.php`), and route permissions (`routes.php`)
- `application/modules/` — Application modules (`controller.php`, `models/`, `views/`, `widgets/`)
- `application/services/` — Reusable services (`mysql`, `dataAccess`, `authentication`, `authorization`, `sessions`, `hooks`, `exceptions`, `log`, `forms`, `files`, `email`, `requests`, and Brazilian payment/shipping integrations)
- `public/` — Static assets and themes

## Lifecycle Hooks

`$App->hooksService` supports prioritized listeners (`addHook`), removal (`removeHook`), event dispatching (`trigger`), and value filtering (`filter`).

Built-in lifecycle hooks fired by `App`:
- `app.boot` — `($app)` after `App` initialization
- `app.before_dispatch` — `($controller, $action, $data)` before controller action runs
- `app.after_dispatch` — `($controller, $action, $data)` after controller action runs
- `app.shutdown` — `($app)` during `App` teardown
