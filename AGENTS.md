# AGENTS.md

Project-wide instructions and engineering guidelines for AI coding agents working in `sektoral`.

## Project Overview

- **Name:** `sektoral`
- **Description:** *(Describe the purpose and core domain of the project here.)*
- **Tech Stack:** PHP ^8.3, Laravel Framework 13 (`laravel/framework ^13.17`), Vite, PHPUnit 12, Laravel Pint.

## Repository Structure

```text
sektoral/
├── AGENTS.md        # General agent & engineering guidelines
├── GEMINI.md        # Gemini / Antigravity-specific workspace rules
├── app/             # Application code (Models, Http, Services, etc.)
├── bootstrap/       # Framework bootstrap & providers
├── config/          # Laravel configuration files
├── database/        # Migrations, factories, and seeders
├── public/          # Web root & entry point (index.php)
├── resources/       # Views, CSS, and JS assets
├── routes/          # Web, console, and API routes
├── storage/         # Logs, cache, and compiled views
├── tests/           # Feature and unit tests
├── artisan          # Laravel CLI entry point
├── composer.json    # PHP dependencies & scripts
└── package.json     # Frontend dependencies & Vite scripts
```

## Development Workflow

1. **Inspect before editing:** Search for existing patterns, helpers, and conventions before adding new modules or dependencies.
2. **Keep changes scoped:** Make minimal, focused edits that directly address the task without unrelated refactors.
3. **Verify every change:** Run relevant linters, type-checks, and tests after making edits. Do not report a task as complete until checks pass or any failures/skips are explicitly stated.

## Coding Standards

- Prefer small, single-purpose functions and modules with shallow nesting and early returns.
- Avoid duplicating logic—extract shared helpers when two or more places share the same behavior.
- Preserve existing comments and docstrings unless they become inaccurate due to your changes.
- Never commit secrets, API keys, `.env` files, or credentials. Provide `.env.example` for required environment variables.

## Common Commands

- **Install dependencies:** `composer install` and `npm install`
- **Run dev server:** `composer run dev` (or `php artisan serve` + `npm run dev`)
- **Run tests:** `composer test` (or `php artisan test`)
- **Format / Lint:** `./vendor/bin/pint`

---

<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>
