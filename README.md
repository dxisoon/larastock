# 📦 LaraStock

A full-stack inventory management web application built with Laravel 13, designed to solve the "overselling" problem by providing real-time stock synchronization and automated low-stock alerts.

## 🚀 Features

- **Role-Based Access Control** — Admin and Staff roles with different permissions
- **Product Management** — Full CRUD with auto-generated SKUs and image uploads
- **Category & Supplier Management** — Organize products and track suppliers
- **Stock Movement Logs** — Every inward/outward stock change is recorded with who did it and when
- **Low Stock Alerts** — Visual red/yellow badges when stock hits a threshold
- **POS Order Simulation** — Point-of-sale interface that deducts stock automatically
- **Live Dashboard** — Real-time stats, low stock alerts, and recent movement feed
- **Audit Trail** — Full transaction history for accountability

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Back-end | PHP 8.3 + Laravel 13 |
| Database | MySQL / MariaDB |
| Front-end | Blade + Tailwind CSS |
| Auth | Laravel Breeze (RBAC) |
| Build tool | Vite |
| Testing | Pest |
| Version control | Git + GitHub |

## ⚙️ Local Setup
```bash
# Clone the repo
git clone https://github.com/dxisoon/larastock.git
cd larastock

# Install PHP dependencies
composer install

# Install Node dependencies
npm install && npm run build

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Configure your database in .env, then run migrations
php artisan migrate

# Seed sample data
php artisan db:seed --class=LarastockSeeder

# Link storage for image uploads
php artisan storage:link

# Start the server
php artisan serve
```

## 👤 Default Roles

After registering, promote a user to Admin via tinker:
```bash
php artisan tinker
App\Models\User::where('email', 'your@email.com')->update(['role' => 'admin']);
```

## 📁 Project Structure
```
app/
├── Http/Controllers/     # DashboardController, ProductController, OrderController...
├── Models/               # User, Product, Category, Supplier, Order, StockMovement...
database/
├── migrations/           # 8 custom migrations
├── seeders/              # LarastockSeeder with realistic sample data
resources/views/
├── layouts/              # Main app layout with sidebar
├── products/             # CRUD views
├── orders/               # POS and order history
├── stock_movements/      # Movement log and adjustment form
├── categories/           # Category management
└── suppliers/            # Supplier management
```

## 🧑‍💻 Author

Built by [dxisoon](https://github.com/dxisoon) as a portfolio project demonstrating MVC architecture, relational database design, authentication, and business logic in Laravel.