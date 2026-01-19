# Admin Panel File Structure

```
resources/
├── views/
│   ├── layouts/
│   │   └── admin.blade.php                 # Main admin layout
│   ├── partials/
│   │   ├── admin-sidebar.blade.php         # Sidebar navigation
│   │   └── admin-navbar.blade.php          # Top navigation bar
│   ├── components/
│   │   ├── admin-alert.blade.php           # Alert component
│   │   ├── admin-stat-card.blade.php       # Stat card component
│   │   └── admin-datatable.blade.php       # DataTable wrapper
│   └── admin/
│       ├── dashboard.blade.php             # Admin dashboard
│       ├── users/
│       │   ├── index.blade.php             # Users list
│       │   ├── create.blade.php            # Create user form
│       │   └── edit.blade.php              # Edit user form
│       ├── orders/
│       │   └── index.blade.php             # Orders list
│       ├── products/
│       │   └── index.blade.php             # Products list
│       └── settings/
│           └── index.blade.php             # Settings page
│
app/
└── Http/
    └── Controllers/
        └── Admin/
            ├── DashboardController.php     # Dashboard logic
            ├── UsersController.php         # Users CRUD
            ├── OrdersController.php        # Orders CRUD
            ├── ProductsController.php      # Products CRUD
            └── SettingsController.php      # Settings management
│
routes/
└── web.php                                 # Admin routes defined

```

## 🎯 Component Usage Examples

### Alert Component
```blade
<x-admin-alert type="success" title="Success">
    Your action was completed successfully!
</x-admin-alert>

<x-admin-alert type="error" title="Error" dismissible="false">
    An error occurred while processing your request.
</x-admin-alert>
```

### Stat Card Component
```blade
<x-admin-stat-card 
    title="Total Users" 
    value="1,234" 
    icon="M12 4.354a4 4 0 110 8.646 4 4 0 010-8.646M3 20.394A9.963 9.963 0 0112 21c4.6 0 8.756-2.688 10.946-6.606"
    trend="+12"
    bgColor="bg-blue-50"
/>
```

### DataTable Component
```blade
<x-admin-datatable title="Users List">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <!-- rows -->
        </tbody>
    </table>
</x-admin-datatable>
```

## 🎨 Color Scheme

- **Primary**: Indigo-600 (#4F46E5)
- **Secondary**: Gray palette
- **Success**: Green-600 (#16A34A)
- **Error**: Red-600 (#DC2626)
- **Warning**: Yellow-600 (#CA8A04)
- **Info**: Blue-600 (#2563EB)

## 📱 Responsive Breakpoints

- Mobile: < 640px
- Tablet: 640px - 1024px
- Desktop: > 1024px

All components are fully responsive using Tailwind CSS!
