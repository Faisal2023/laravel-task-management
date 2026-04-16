# Laravel Task Management

A simple Laravel task-management application.

## Local Setup

### Requirements
- PHP 8.5+ with extensions: `fileinfo`, `zip`, `pdo_sqlite`, `sqlite3`
- Composer
- Node.js and npm
- Git

### Install dependencies

```bash
composer install
npm install
```

### Environment

Copy the example environment file:

```bash
cp .env.example .env
```

Generate the app key:

```bash
php artisan key:generate
```

### Database

This project uses SQLite by default. Create the SQLite file and run migrations:

```bash
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

### Build assets

```bash
npm run build
```

### Run locally

```bash
php artisan serve
```

Then open the URL shown in the console, usually `http://127.0.0.1:8000`.

## Git workflow

### Initialize repository

```bash
git init
git add .
git commit -m "Initial commit"
```

### Push to GitHub

```bash
git remote add origin https://github.com/<username>/<repo>.git
git push -u origin master
```

## Login credentials

A test user is seeded by default:

- Email: `test@example.com`
- Password: `password`

## Notes

- Do not commit your `.env` file.
- For production, update `.env` values and use a production-ready database connection.
