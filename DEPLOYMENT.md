# Graceland Tourism — Deployment Guide

## Production checklist

1. **Web server** — Document root = `public/`. Enable `mod_rewrite`, `mod_headers`, `mod_expires`, `mod_deflate`.
2. **PHP** — 8.3+, OPcache on, `display_errors=Off`, `session.cookie_secure=1` behind HTTPS.
3. **Database** — Import `database/schema.sql`. Seed only on staging. Create a restricted DB user (not root).
4. **Secrets** — Unique `APP_KEY`, `JWT_SECRET`, never commit `.env`.
5. **Mail** — Production SMTP (SendGrid, Mailgun, or transactional provider).
6. **Payments** — Live Stripe/PayPal/MoMo keys; verify webhooks.
7. **Backups** — Schedule `storage/backups/` DB dumps + media.
8. **SSL** — Force HTTPS; HSTS optional.
9. **Monitoring** — Watch `storage/logs/`, set up uptime checks.
10. **CDN** — Point static assets or use Cloudflare in front of origin.

## Apache vhost example

```apache
<VirtualHost *:443>
    ServerName www.gracelandtourism.com
    DocumentRoot /var/www/graceland/public
    <Directory /var/www/graceland/public>
        AllowOverride All
        Require all granted
    </Directory>
    SSLEngine on
    # SSLCertificateFile / SSLCertificateKeyFile ...
</VirtualHost>
```

## Nginx example

```nginx
server {
    listen 443 ssl;
    server_name www.gracelandtourism.com;
    root /var/www/graceland/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~ ^/(storage|config|app|core|database)/ {
        deny all;
    }
}
```

## Testing locally

1. Browse all public pages
2. Register → login → book a package → confirm email log in `storage/logs/mail.log`
3. Login as admin → dashboard charts & booking status updates
4. Hit `/api/packages` and `/api/auth/login`
5. Toggle dark mode; test mobile nav

## Security notes

- All SQL uses PDO prepared statements
- Views escape via `e()`
- CSRF on all web mutations
- Passwords hashed with Argon2id (fallback bcrypt)
- Admin routes gated by role_id RBAC
- Rate limiting table for API abuse protection
