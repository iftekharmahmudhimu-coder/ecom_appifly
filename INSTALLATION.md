# Installation Guide

Complete step-by-step guide to install and run the Admin Template locally.

## 📋 Prerequisites

Before installing, make sure you have:

| Requirement | Version | Download |
|-------------|---------|----------|
| PHP | 8.2+ | [php.net](https://www.php.net/downloads) |
| Composer | Latest | [getcomposer.org](https://getcomposer.org/download/) |
| Node.js | 18+ | [nodejs.org](https://nodejs.org/) |
| MySQL/MariaDB | 8.0+ | [mysql.com](https://dev.mysql.com/downloads/) |
| Git | Latest | [git-scm.com](https://git-scm.com/) |

### Recommended Development Tools
- [XAMPP](https://www.apachefriends.org/) - Apache + PHP + MySQL
- [Visual Studio Code](https://code.visualstudio.com/) - Code editor
- [Postman](https://www.postman.com/) - API testing

## 🚀 Installation Steps

### Step 1: Clone the Repository

```bash
git clone https://github.com/iftekharmahmud98/admin-template.git
cd admin-template
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

This will install all required PHP packages including Laravel and its dependencies.

### Step 3: Install JavaScript Dependencies

```bash
npm install
```

This installs all frontend packages (Tailwind CSS, Alpine.js, etc.).

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

This creates a random encryption key in `.env` file required for the application.

### Step 5: Configure Environment Variables

Copy the example environment file:

```bash
cp .env.example .env
```

Edit `.env` and configure:

```env
APP_NAME="Admin Template"
APP_ENV=local
APP_KEY=base64:your-key-here (auto-generated)
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_template
DB_USERNAME=root
DB_PASSWORD=
```

### Step 6: Create Database

#### Option A: Using MySQL CLI
```bash
mysql -u root -p
CREATE DATABASE admin_template;
EXIT;
```

#### Option B: Using phpMyAdmin
1. Open http://localhost/phpmyadmin
2. Click "New"
3. Enter database name: `admin_template`
4. Click "Create"

### Step 7: Run Database Migrations & Seeds

```bash
php artisan migrate --seed
```

This creates all tables and populates with demo data.

**Tables created:**
- users
- cache
- jobs
- permissions
- roles
- model_has_roles
- model_has_permissions
- role_has_permissions

**Demo data includes:**
- 1 admin user
- Sample users
- Sample roles and permissions

### Step 8: Build Frontend Assets

```bash
npm run build
```

This compiles Tailwind CSS and JavaScript using Vite.

### Step 9: Start the Application

#### Terminal 1: Start PHP Server
```bash
php artisan serve
```

Output: Server running on http://127.0.0.1:8000

#### Terminal 2 (Optional): Watch Asset Changes
```bash
npm run dev
```

This watches for CSS/JS changes and rebuilds automatically.

### Step 10: Access the Application

Open your browser and visit:
```
http://localhost:8000
```

## 🔐 Default Credentials

**Admin Account:**
- Email: `admin@example.com`
- Password: `password`

**Other Demo Users:**
- Email: `user@example.com`
- Password: `password`

⚠️ **Security Warning**: Change these credentials in production!

## 🐳 Installation with Docker (Optional)

### Step 1: Build Docker Image
```bash
docker build -t admin-template .
```

### Step 2: Run Container
```bash
docker run -p 8000:8000 -e DB_HOST=host.docker.internal admin-template
```

### Step 3: Access Application
Visit http://localhost:8000

## 🛠️ Development Setup

### Watch Mode (Auto-reload CSS/JS)

```bash
npm run dev
```

This runs Vite in watch mode. Make changes to:
- `resources/css/app.css` - Tailwind styles
- `resources/js/app.js` - JavaScript
- `resources/views/` - Blade templates

Changes are automatically compiled and reflected in browser.

### Build for Production

```bash
npm run build
```

Optimizes CSS and JavaScript for production deployment.

## ✅ Verification Checklist

After installation, verify:

- [ ] Can visit http://localhost:8000
- [ ] Can see login page
- [ ] Can login with provided credentials
- [ ] Can see dashboard
- [ ] Can navigate to all admin pages
- [ ] Sidebar toggles on mobile
- [ ] Tables display data (DataTables loaded)
- [ ] Icons render (Lucide icons working)
- [ ] Responsive design works on mobile

## 🔧 Troubleshooting

### "No application encryption key has been specified"
```bash
php artisan key:generate
```

### "CORS error" or "Mixed Content"
Ensure you're using the correct URL in `APP_URL` in `.env`

### Database connection error
- Check DB credentials in `.env`
- Verify MySQL is running
- Create database manually if not auto-created

### "Class not found" errors
```bash
composer dump-autoload
php artisan cache:clear
php artisan config:clear
```

### Vite assets not loading
```bash
npm run build
```

Check if `public/build/manifest.json` exists.

### DataTables not initializing
- Verify jQuery is loaded: Open browser DevTools Console
- Check for JavaScript errors
- Rebuild assets: `npm run build`

### Tailwind styles not applied
```bash
npm install
npm run build
php artisan cache:clear
```

### Permission denied errors on Linux/Mac
```bash
chmod -R 755 storage bootstrap/cache
```

## 📝 Common Commands

| Command | Purpose |
|---------|---------|
| `php artisan serve` | Start development server |
| `npm run dev` | Watch assets for changes |
| `npm run build` | Build production assets |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate:fresh --seed` | Reset & reseed database |
| `php artisan tinker` | Interactive shell |
| `php artisan route:list` | View all routes |
| `php artisan make:model Model -m` | Create model with migration |

## 🚀 Next Steps

1. Read [FEATURES.md](FEATURES.md) for feature overview
2. Check [FILE_STRUCTURE.md](FILE_STRUCTURE.md) for project organization
3. Customize colors in `tailwind.config.js`
4. Add your branding/logo
5. Create your own controllers and views

## 📞 Need Help?

- Check [README.md](README.md) for overview
- Review Laravel documentation: https://laravel.com/docs
- Check Tailwind CSS docs: https://tailwindcss.com/docs
- Visit Alpine.js guide: https://alpinejs.dev/

## ✨ Ready to Build?

Your admin template is now installed and ready to customize!

Happy coding! 🎉
