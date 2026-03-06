# Installation Guide (Buyer Setup)

This guide follows the product documentation for **Web and Admin setup** and maps it to this Laravel project.

Official docs reference:  
https://readyecommerce.app/docs/assets/docs-file/docs-page.html#section-3

## 1) Server Requirements

- PHP 8.1 or higher (project recommends 8.2+)
- MySQL/MariaDB
- Composer
- Node.js 18+ and npm
- Required PHP extensions: `bcmath`, `ctype`, `curl`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`

## 2) Upload Project Files

- Upload/extract source files into your hosting directory.
- Ensure these are writable:
  - `storage/`
  - `bootstrap/cache/`
  - `.env`

## 3) Install Dependencies

```bash
composer install
npm install
npm run build
```

## 4) Open Installer

Visit:

```text
https://your-domain.com/install
```

Installer steps:

1. **Purchase Verification**
   - Buyer email
   - Domain
   - Codecanyon username
   - Purchase code
2. **Application Setup**
   - App name
   - App URL
   - Timezone
   - Environment (`local`, `staging`, `production`)
   - Debug mode
3. **Database Setup**
   - Connection, host, port, database, username, password
4. **Final Installation**
   - Runs `php artisan key:generate`
   - Runs `php artisan migrate --force`
   - Runs `php artisan db:seed --force`
   - Runs `php artisan storage:link`

## 5) Admin Login

After successful install:

- Admin URL: `/login`
- Default email: `admin@example.com`
- Default password: `password`

Change these credentials immediately from the admin panel.

## 6) Post-Install (Recommended)

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

For shared hosting, run available commands from terminal/SSH or hosting control panel tools.

## 7) Troubleshooting

- Installer shows permission error:
  - Fix folder/file permissions for `storage`, `bootstrap/cache`, `.env`
- Migration fails:
  - Recheck database credentials in installer or `.env`
  - Confirm database exists and DB user has create/alter privileges
- Blank styles or missing assets:
  - Run `npm install && npm run build`
- Cached old config:
  - Run `php artisan config:clear && php artisan cache:clear`

