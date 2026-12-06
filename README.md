# Crafted For You

**A handmade, personalized gift-box e-commerce system for local Nepali artisans.**

Customers can browse handmade products, compose their own gift box (size, wrapping style, contents and personal message), and track the order through a real craft workflow. Store owners manage the catalogue, artisans, box options and orders from a custom admin panel.

Built with **Laravel 12**, **PHP 8.2+**, **MySQL**, **Tailwind CSS**, **Alpine.js** and **Vite**.

---

## Highlights

- **Custom gift-box builder** with live capacity meter, live price preview and server-authoritative pricing.
- **Guest + customer carts** that merge automatically when a guest logs in.
- **Six-state order pipeline** (`pending → crafting → packed → shipped → delivered`, plus `cancelled`) with an audit trail of every change.
- **Admin panel** for products, categories, artisans, box sizes, box styles, personalization options and orders.
- **Stock safety** — stock is reduced when an order is placed and restored when it is cancelled by the customer or the shop.
- **Custom design system** — cream, kraft and terracotta palette, serif display headings and handcrafted details.
- **67 automated tests** covering the builder, cart, checkout, orders, admin area and authentication.

---

## Tech stack

| Layer | Choice |
| --- | --- |
| Backend | Laravel 12, PHP 8.2+ |
| Database | MySQL (SQLite in tests) |
| Frontend | Blade, Tailwind CSS 3, Alpine.js |
| Build | Vite 7 |
| Auth | Laravel Breeze |
| Tests | Pest 3 |

---

## Getting started

### Requirements

- PHP 8.2 or newer with `pdo_mysql`
- Composer
- Node.js 20+ and npm
- MySQL 8 (or MariaDB)

### Installation

```bash
# 1. Install PHP dependencies
composer install

# 2. Create the environment file
copy .env.example .env        # Windows
# cp .env.example .env        # macOS / Linux

# 3. Generate the application key
php artisan key:generate

# 4. Create a MySQL database named "craftedforyou" and update .env if needed
#    DB_DATABASE=craftedforyou
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Create the tables and load the demo catalogue
php artisan migrate --seed

# 6. Install front-end dependencies and build assets
npm install
npm run build

# 7. Start the app
php artisan serve
```

Open <http://localhost:8000>.

For local development with hot reload:

```bash
npm run dev
```

### Demo accounts

All seeded accounts use the password `password`.

| Role | Email |
| --- | --- |
| Admin | `admin@craftedforyou.test` |
| Customer | `aarav@example.com` |
| Customer | `samiksha@example.com` |

---

## Running the tests

```bash
php artisan test
```

The suite uses an in-memory SQLite database, so it does not touch your development data.

```bash
# A single file
php artisan test tests/Feature/CheckoutTest.php

# With coverage (requires Xdebug or PCOV)
php artisan test --coverage
```

---

## Project structure

```
app/
├── Http/
│   ├── Controllers/          # Storefront, checkout, orders, admin
│   ├── Middleware/           # AdminMiddleware
│   └── Requests/             # Form validation
├── Models/                   # Product, Cart, Order, Artisan, ...
├── Services/GiftBoxService.php  # Server-side box pricing and capacity
└── Support/                  # Money formatting and helpers

database/
├── migrations/               # Schema
└── seeders/                  # Demo catalogue, users and orders

resources/
├── css/app.css               # Design system (buttons, cards, badges)
├── js/app.js                 # Alpine bootstrap
└── views/
    ├── layouts/              # Storefront and admin shells
    ├── components/           # Navbar, footer, product card, ...
    ├── shop/                 # Catalogue and product detail
    ├── giftbox/              # Gift-box builder
    ├── cart/ checkout/       # Purchase flow
    ├── orders/               # Customer order history
    └── admin/                # Admin CRUD screens

docs/                         # Project documentation, diagrams and slides
tests/                        # Pest feature and unit tests
```

---

## Key design decisions

### The server owns the price

The browser shows a live estimate, but `GiftBoxService` recalculates the box price from the database on every request. Posted prices are never trusted, so a customer cannot tamper with the total.

### Boxes are snapshots

When a gift box is ordered, its configuration and contents are copied into `order_items.configuration`. Later catalogue changes cannot rewrite history.

### Guest carts survive login

A guest cart is remembered by session id and merged into the customer's cart on login, including the contents of any gift boxes.

### Orders are a workflow, not a status field

Every transition is validated against an allowed-transition map and written to `order_status_histories`, including who changed it and when.

---

## Documentation

- [Project review & improvement plan](docs/PROJECT-REVIEW.md)
- [Project documentation](docs/Crafted-For-You-Project-Documentation.html)
- [Image credits](docs/IMAGE-CREDITS.md)
- [Presentation](docs/Crafted-For-You-Presentation.pptx)
- [ER diagram](docs/er-diagram.drawio)
- [DFD level 0](docs/dfd-level-0.drawio) / [DFD level 1](docs/dfd-level-1.drawio)
- [Use-case diagram](docs/use-case-diagram.drawio)

---

## Notes

- eSewa and Khalti are **simulated** in this academic build. A generated transaction id is stored and the order is marked paid; no real gateway is called.
- Email is written to the log (`MAIL_MAILER=log`) rather than delivered.
- Product, category and artisan photographs are free **Pexels** stock images used as demo placeholders. See [image credits](docs/IMAGE-CREDITS.md). The original SVG illustrations are still in `public/images` if you prefer them.
- Two downloaded static templates (`public/admin` and `public/Frontend`) were moved to `_unused-templates/`. The old `public/admin/index.html` was shadowing the Laravel `/admin` route, which made the real admin panel unreachable in a browser.

---

*Academic project — sixth semester, 2026.*
