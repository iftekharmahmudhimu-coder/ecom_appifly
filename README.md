# Admin Template - Professional Admin Panel

A modern, responsive, and feature-rich admin panel template built with Laravel 12, Tailwind CSS, and Alpine.js. Perfect for e-commerce, SaaS, and business applications.

## 🌟 Features

### Core Features
- ✅ **Authentication System** - Secure login, registration, password reset
- ✅ **Responsive Design** - Mobile-first, works on all devices
- ✅ **Modern UI** - Clean, professional interface with Tailwind CSS
- ✅ **Sidebar Navigation** - Collapsible sidebar with active state tracking
- ✅ **Breadcrumb Navigation** - Easy page tracking and navigation
- ✅ **Alert System** - Success, error, warning, and info notifications
- ✅ **User Management** - CRUD operations for users
- ✅ **Orders Management** - Track and manage orders
- ✅ **Products Management** - Manage product catalog
- ✅ **Settings Panel** - Application configuration with tabs
- ✅ **Profile Management** - User profile editing

### Technical Features
- ✅ **Laravel 12** - Latest Laravel framework
- ✅ **Tailwind CSS** - Utility-first CSS framework
- ✅ **Alpine.js** - Lightweight reactive framework
- ✅ **Blade Components** - Reusable UI components
- ✅ **DataTables** - Advanced table functionality with search and responsive
- ✅ **Lucide Icons** - Beautiful, consistent icon library
- ✅ **Form Components** - Reusable form inputs with validation
- ✅ **Vite** - Next-gen build tool
- ✅ **Git Version Control** - Complete repository setup

## 📋 Requirements

- PHP 8.2+
- Composer
- Node.js 18+ & npm
- MySQL 8.0+ or SQLite
- Laravel 12

## 🚀 Quick Installation

### Step 1: Clone Repository
```bash
git clone https://github.com/iftekharmahmud98/admin-template.git
cd admin-template
```

### Step 2: Install Dependencies
```bash
composer install
npm install
```

### Step 3: Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Configure Database
Edit `.env` and update:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_template
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Run Migrations
```bash
php artisan migrate --seed
```

### Step 6: Build Assets
```bash
npm run build
```

### Step 7: Start Application
```bash
php artisan serve
```

**Visit**: http://localhost:8000

### 🔐 Default Login Credentials
- **Email**: `admin@example.com`
- **Password**: `password`

## 📚 Detailed Documentation

- [Installation Guide](INSTALLATION.md) - Complete setup instructions
- [Features Documentation](FEATURES.md) - Detailed feature overview
- [File Structure](FILE_STRUCTURE.md) - Project directory structure

## 🛠️ Development Mode

```bash
# Terminal 1: Start Vite dev server
npm run dev

# Terminal 2: Start Laravel server
php artisan serve
```

## 🎨 Customization

### Change App Name
Edit `.env`:
```env
APP_NAME="Your Application"
```

### Customize Colors
Edit `tailwind.config.js` to change primary colors and branding.

### Update Logo
Replace logo in `resources/views/partials/admin-sidebar.blade.php`

## 📁 Key Folders

- `app/Http/Controllers/Admin/` - Admin controllers
- `resources/views/admin/` - Admin pages
- `resources/views/components/` - Reusable components
- `routes/` - Application routes
- `database/seeders/` - Demo data

## 🔗 Main Routes

| Route | Method | Purpose |
|-------|--------|---------|
| `/login` | GET | Login page |
| `/dashboard` | GET | Main dashboard |
| `/admin/users` | GET | Users list |
| `/admin/orders` | GET | Orders list |
| `/admin/products` | GET | Products list |
| `/admin/settings` | GET | Settings |
| `/profile` | GET | User profile |

## 📦 Built With

- [Laravel 12](https://laravel.com)
- [Tailwind CSS](https://tailwindcss.com)
- [Alpine.js](https://alpinejs.dev)
- [DataTables](https://datatables.net)
- [Lucide Icons](https://lucide.dev)
- [Vite](https://vitejs.dev)

## 🚀 Deployment

### Build for Production
```bash
npm run build
php artisan config:cache
php artisan route:cache
```

### Deploy Steps
1. Upload to server
2. Run `composer install --no-dev`
3. Run `npm run build`
4. Configure `.env` on server
5. Run migrations: `php artisan migrate --force`
6. Set file permissions

## 📞 Support

For issues, questions, or suggestions:
- Create an issue on GitHub
- Check documentation files
- Review code comments

## 📄 License

MIT License - See LICENSE file

## 👨‍💻 Author

**Iftekhar Mahmud** - [GitHub](https://github.com/iftekharmahmud98)

## 🙏 Credits

Built with Laravel, Tailwind CSS, and Alpine.js


Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
