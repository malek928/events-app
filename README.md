# Events app

An event booking website built with Symfony 7.4 and SQLite.

## Features
- Register, login and account page with the client’s bookings
- Event search by title, category and city
- Cart and booking with stock control
- Event reviews (one per user per event)
- Admin area: categories, venues, events, ticket types, bookings, reviews, clients and dashboard

## Requirements
- PHP 8.2 or newer, with the SQLite extensions enabled
- Composer
- An internet connection (Bootstrap and Chart.js load from a CDN)

## Install
```
git clone https://github.com/malek928/events-app.git
cd events-app
composer install
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
php bin/console app:create-admin
php -S localhost:8000 -t public
```
Open http://localhost:8000. The admin area is at `/admin`. The admin password needs at least 8 characters.

**Warning:** `doctrine:fixtures:load` erases the local database before adding the demo data.

## Security
- CSRF tokens on forms, login, logout, delete and cart actions
- Output escaped by Twig
- Queries use parameters through Doctrine
- Passwords are hashed, and login attempts are limited
- `/admin` requires `ROLE_ADMIN`

## Production mode
In `.env.local`, set `APP_ENV=prod` and `APP_DEBUG=0`, then run `php bin/console cache:clear`.
