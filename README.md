# Graceland Tourism

Premium Rwanda travel & safari platform built with **pure PHP 8.3+ MVC** (no Laravel/CodeIgniter/Symfony).

## Features

- Public website: Home, About, Destinations, Packages, Safaris, Experiences, Accommodation, Blog, Gallery, Contact, FAQ
- Step-by-step booking wizard with extras, coupons, VAT, invoices & email confirmation
- Customer dashboard: bookings, wishlist, invoices, notifications, profile, loyalty points
- Admin dashboard: analytics (Chart.js), bookings, packages, destinations, customers, reviews, messages, settings
- REST API with JWT auth
- AI trip planner & chat assistant (rule-based, API-ready)
- Security: CSRF, XSS escaping, PDO prepared statements, password hashing, rate limiting, RBAC roles
- SEO: meta tags, Open Graph, Schema.org, sitemap, robots.txt, clean URLs
- Dark/light mode, GSAP/AOS animations, Swiper, Leaflet maps, WhatsApp widget

## Requirements

- PHP 8.3+ with extensions: pdo_mysql, mbstring, json, openssl
- MySQL 5.7+ / MariaDB 10.4+
- Apache with `mod_rewrite` (WAMP)
- Composer (optional but recommended)

## Quick Start (WAMP)

### 1. Database

In phpMyAdmin or MySQL CLI:

```sql
SOURCE c:/wamp64/www/graceland/database/schema.sql;
SOURCE c:/wamp64/www/graceland/database/seed.sql;
```

Or from PowerShell:

```powershell
cd c:\wamp64\www\graceland
& "c:\wamp64\bin\mysql\mysql8.3.x\bin\mysql.exe" -u root < database\schema.sql
& "c:\wamp64\bin\mysql\mysql8.3.x\bin\mysql.exe" -u root < database\seed.sql
```

### 2. Environment

```powershell
copy .env.example .env
```

Edit `.env` if your MySQL password is not empty:

```
DB_PASSWORD=your_password
APP_URL=http://localhost/graceland/public
```

### 3. Composer (optional)

```powershell
composer install
```

Works without Composer via a built-in PSR-4 autoloader.

### 4. Open the site

http://localhost/graceland/public/

### Demo accounts

| Role     | Email                         | Password  |
|----------|-------------------------------|-----------|
| Admin    | admin@gracelandtourism.com    | password  |
| Customer | customer@example.com          | password  |

> After first login, change these passwords. Generate a new hash with:  
> `php -r "echo password_hash('YourPass', PASSWORD_BCRYPT);"`

## Project Structure

```
graceland/
├── app/
│   ├── Controllers/   # Public, Admin, Customer, Api
│   ├── Models/
│   ├── Views/
│   ├── Middleware/
│   ├── Helpers/
│   └── Services/      # Auth, Booking, Mail, JWT, AI
├── config/
├── core/              # App, Router, Database, Controller, Model...
├── database/          # schema.sql, seed.sql
├── public/            # Web root (index.php, assets)
├── routes/web.php
└── storage/
```

## API Examples

```http
POST /api/auth/login
Content-Type: application/json

{"email":"customer@example.com","password":"password"}
```

```http
GET /api/packages
GET /api/destinations/volcanoes-national-park
GET /api/search?q=gorilla
POST /api/ai/chat  {"message":"visa requirements?"}
```

Authenticated routes need: `Authorization: Bearer <token>`

## Payments

Configure in `.env`:

- Stripe (`STRIPE_*`)
- PayPal (`PAYPAL_*`)
- MTN MoMo / Airtel Money

Demo mode completes payments instantly so you can test the full booking flow without gateway keys.

## Deployment

1. Point the document root to `/public`
2. Set `APP_ENV=production` and `APP_DEBUG=false`
3. Generate strong `APP_KEY` and `JWT_SECRET`
4. Enable HTTPS and uncomment the HTTPS redirect in `public/.htaccess`
5. Import schema + seed (or migrate production data)
6. Set writable permissions on `storage/` and `public/uploads/`
7. Configure real SMTP and payment credentials
8. Update `robots.txt` / `sitemap.xml` with your domain

## License

Proprietary — Graceland Tourism.
