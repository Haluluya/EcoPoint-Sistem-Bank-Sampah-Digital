# 🚀 Quick Start Guide - EcoPoint

Panduan singkat untuk menjalankan EcoPoint dalam 5 menit!

## 📋 Prerequisites
- PHP 8.2+
- Composer 
- Node.js 18+
- MySQL 8.0+

## ⚡ One-Command Setup

```bash
# Clone repository
git clone https://github.com/yourusername/EcoPoint_Sistem_Bank_Sampah_Digital.git
cd EcoPoint_Sistem_Bank_Sampah_Digital

# Install & Setup (Windows)
composer install && npm install && copy .env.example .env && php artisan key:generate

# Install & Setup (Linux/Mac)  
composer install && npm install && cp .env.example .env && php artisan key:generate
```

## 🗄️ Database Setup

### Option 1: Using Laragon (Windows)
```bash
# Database will be auto-created by Laragon
php artisan migrate:fresh --seed
```

### Option 2: Manual Setup
```bash
# Create database first
mysql -u root -p
CREATE DATABASE ecopoint_db;
EXIT;

# Run migrations
php artisan migrate:fresh --seed
```

## 🎨 Build & Run

```bash
# Build frontend assets
npm run build

# Start server
php artisan serve
```

## 🔑 Default Login

### Admin Access
- **URL**: http://localhost:8000/login
- **Email**: admin@ecopoint.com  
- **Password**: admin123

### Customer Access
- **Email**: nasabah@ecopoint.com
- **Password**: nasabah123

## 🎯 Key URLs

| Feature | URL | Description |
|---------|-----|-------------|
| 🏠 **Dashboard** | `/dashboard` | Main dashboard (role-based) |
| 💰 **Transactions** | `/transactions` | Manage waste transactions |
| 🎁 **Rewards** | `/rewards` | Reward marketplace |
| 🏢 **Waste Banks** | `/waste-banks` | Bank management |
| 👥 **Admin Panel** | `/admin/*` | Admin-only features |

## 🔧 Quick Troubleshooting

### Storage Permission Error
```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache  # Linux/Mac
```

### Frontend Assets Not Loading
```bash
npm run build
php artisan config:clear
```

### Database Connection Error
```bash
# Check .env file
DB_DATABASE=ecopoint_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

**🎉 You're ready to go!** Visit http://localhost:8000 and start exploring EcoPoint!
