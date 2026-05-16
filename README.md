# Symfony Commerce Platform

Legacy e-commerce administration panel built with Symfony.

## Features

- Catalog management: products, categories, brands, tags, properties and images
- Content management: pages, blog posts, sliders, tickers and custom blocks
- Shop workflows: cart, wishlist, coupons, orders and gifts in order
- Admin dashboard and file manager
- Email notifications for registration, orders and feedback
- External ERP/1C synchronization hooks
- Yandex Market feed template

## Stack

- PHP 8.1+
- Symfony 6.2
- Doctrine ORM and migrations
- Twig
- Symfony Security, Mailer, Messenger and Forms
- PHPUnit

## Installation

```bash
composer install
cp .env.example .env
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
symfony server:start
```

Configure local services in `.env` before running the application:

- `DATABASE_URL`
- `MAILER_DSN`
- `EXTERNAL_1C_API_URL`
- `EXTERNAL_1C_LOGIN`
- `EXTERNAL_1C_PASSWORD`

## Status

This is a sanitized legacy portfolio version. It intentionally excludes production credentials, deployment configuration, uploaded media and client-specific branding.

The project needs dependency updates before production use.
