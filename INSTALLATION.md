# 🛠️ Panduan Instalasi EcoPoint

Dokumen ini berisi panduan instalasi detail untuk EcoPoint - Sistem Bank Sampah Digital.

## 📋 System Requirements

### Minimum Requirements
- **PHP:** 8.2 atau lebih tinggi
- **Memory:** 512MB RAM minimum, 1GB recommended
- **Storage:** 500MB free disk space
- **MySQL:** 8.0+ atau MariaDB 10.3+
- **Web Server:** Apache 2.4+ atau Nginx 1.18+

### Development Requirements
- **Node.js:** 18.x LTS atau lebih tinggi
- **NPM:** 9.x atau Yarn 1.22+
- **Composer:** 2.4+
- **Git:** 2.30+

---

## 🚀 Installation Methods

### Method 1: Manual Installation

#### Step 1: Clone Repository
```bash
# Via HTTPS
git clone https://github.com/yourusername/EcoPoint_Sistem_Bank_Sampah_Digital.git

# Via SSH (jika sudah setup SSH key)
git clone git@github.com:yourusername/EcoPoint_Sistem_Bank_Sampah_Digital.git

cd EcoPoint_Sistem_Bank_Sampah_Digital
```

#### Step 2: Install Dependencies
```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node.js dependencies
npm install --production
```

#### Step 3: Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate storage link
php artisan storage:link
```

#### Step 4: Configure Database
Edit file `.env`:
```env
# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecopoint_db
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Application Configuration
APP_NAME=EcoPoint
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="EcoPoint System"
```

#### Step 5: Database Setup
```bash
# Create database (via MySQL CLI)
mysql -u root -p
CREATE DATABASE ecopoint_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON ecopoint_db.* TO 'your_username'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Run migrations and seeds
php artisan migrate:fresh --seed
```

#### Step 6: Build Assets
```bash
# Build production assets
npm run build

# Or build with specific environment
NODE_ENV=production npm run build
```

#### Step 7: Set Permissions
```bash
# Linux/macOS
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Windows (run as Administrator in PowerShell)
icacls storage /grant "IIS_IUSRS:(F)" /t
icacls bootstrap\cache /grant "IIS_IUSRS:(F)" /t
```

#### Step 8: Final Configuration
```bash
# Clear and cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### Method 2: Docker Installation

#### Prerequisites
- Docker 20.10+
- Docker Compose 2.0+

#### Quick Start with Docker
```bash
# Clone repository
git clone https://github.com/yourusername/EcoPoint_Sistem_Bank_Sampah_Digital.git
cd EcoPoint_Sistem_Bank_Sampah_Digital

# Copy environment file
cp .env.example .env

# Start containers
docker-compose up -d

# Install dependencies inside container
docker-compose exec app composer install
docker-compose exec app npm install

# Setup application
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate:fresh --seed
docker-compose exec app npm run build
```

#### Docker Compose Configuration
Create `docker-compose.yml`:
```yaml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    ports:
      - "8000:8000"
    volumes:
      - .:/var/www/html
    environment:
      - APP_ENV=local
      - DB_HOST=db
      - DB_DATABASE=ecopoint_db
      - DB_USERNAME=ecopoint
      - DB_PASSWORD=secret
    depends_on:
      - db

  db:
    image: mysql:8.0
    ports:
      - "3306:3306"
    environment:
      MYSQL_DATABASE: ecopoint_db
      MYSQL_USER: ecopoint
      MYSQL_PASSWORD: secret
      MYSQL_ROOT_PASSWORD: root
    volumes:
      - mysql_data:/var/lib/mysql

  nginx:
    image: nginx:alpine
    ports:
      - "80:80"
    volumes:
      - .:/var/www/html
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
    depends_on:
      - app

volumes:
  mysql_data:
```

---

## 🌐 Web Server Configuration

### Apache Configuration

Create virtual host file `/etc/apache2/sites-available/ecopoint.conf`:
```apache
<VirtualHost *:80>
    ServerName ecopoint.local
    DocumentRoot /var/www/ecopoint/public

    <Directory /var/www/ecopoint/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/ecopoint_error.log
    CustomLog ${APACHE_LOG_DIR}/ecopoint_access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2ensite ecopoint.conf
sudo a2enmod rewrite
sudo systemctl reload apache2
```

### Nginx Configuration

Create configuration file `/etc/nginx/sites-available/ecopoint`:
```nginx
server {
    listen 80;
    server_name ecopoint.local;
    root /var/www/ecopoint/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/ecopoint /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 🔒 Security Configuration

### SSL Certificate (Let's Encrypt)
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Get certificate
sudo certbot --nginx -d yourdomain.com

# Auto-renewal (add to crontab)
0 12 * * * /usr/bin/certbot renew --quiet
```

### Environment Security
```bash
# Set proper .env permissions
chmod 600 .env

# Hide sensitive files
echo ".env" >> .gitignore
echo "/vendor" >> .gitignore
echo "/node_modules" >> .gitignore
```

### Firewall Configuration
```bash
# UFW (Ubuntu)
sudo ufw allow 22    # SSH
sudo ufw allow 80    # HTTP
sudo ufw allow 443   # HTTPS
sudo ufw enable

# Fail2ban for additional security
sudo apt install fail2ban
```

---

## 📊 Performance Optimization

### PHP Configuration
Edit `php.ini`:
```ini
memory_limit = 256M
max_execution_time = 300
upload_max_filesize = 20M
post_max_size = 20M
max_input_vars = 3000

# OPcache
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=60
```

### Laravel Optimizations
```bash
# Cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Enable OPcache in production
echo "opcache.enable=1" >> /etc/php/8.2/apache2/php.ini
```

### Database Optimization
```sql
-- Add indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_transactions_user_date ON transactions(user_id, transaction_date);
CREATE INDEX idx_transactions_status ON transactions(status);
```

---

## 🧪 Testing Installation

### Basic Functionality Test
```bash
# Run application tests
php artisan test

# Check routes
php artisan route:list

# Verify database connection
php artisan migrate:status

# Test email configuration
php artisan tinker
Mail::raw('Test email', function($msg) { $msg->to('test@example.com'); });
```

### Health Check Script
Create `health-check.php`:
```php
<?php
// Database connection test
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=ecopoint_db", "username", "password");
    echo "✅ Database connection: OK\n";
} catch (PDOException $e) {
    echo "❌ Database connection: FAILED\n";
}

// Check writable directories
$dirs = ['storage/app', 'storage/logs', 'bootstrap/cache'];
foreach ($dirs as $dir) {
    if (is_writable($dir)) {
        echo "✅ Directory {$dir}: Writable\n";
    } else {
        echo "❌ Directory {$dir}: Not writable\n";
    }
}

// Check PHP extensions
$extensions = ['pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ PHP Extension {$ext}: Loaded\n";
    } else {
        echo "❌ PHP Extension {$ext}: Missing\n";
    }
}
?>
```

---

## 🔧 Troubleshooting

### Common Issues

#### 1. "Class not found" errors
```bash
# Clear autoloader cache
composer dump-autoload

# Clear application cache
php artisan cache:clear
php artisan config:clear
```

#### 2. Permission denied errors
```bash
# Fix storage permissions
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

#### 3. Database connection failed
```bash
# Check MySQL service
sudo systemctl status mysql

# Test connection manually
mysql -u username -p -h localhost ecopoint_db
```

#### 4. Assets not loading
```bash
# Rebuild assets
npm run build

# Check public directory permissions
ls -la public/
```

#### 5. 500 Internal Server Error
```bash
# Check error logs
tail -f storage/logs/laravel.log

# Enable debug mode temporarily
APP_DEBUG=true php artisan serve
```

### Performance Issues

#### High Memory Usage
```bash
# Increase PHP memory limit
echo "memory_limit = 512M" >> /etc/php/8.2/apache2/php.ini

# Enable OPcache
echo "opcache.enable=1" >> /etc/php/8.2/apache2/php.ini
```

#### Slow Database Queries
```bash
# Enable query log
php artisan tinker
DB::enableQueryLog();
DB::getQueryLog();
```

---

## 📚 Additional Resources

### Documentation Links
- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [MySQL 8.0 Reference](https://dev.mysql.com/doc/refman/8.0/en/)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)

### Community Support
- [Laravel Community](https://laravel.com/community)
- [Stack Overflow](https://stackoverflow.com/questions/tagged/laravel)
- [EcoPoint GitHub Issues](https://github.com/yourusername/ecopoint/issues)

### Professional Support
- Email: support@ecopoint.com
- Phone: +62-xxx-xxxx-xxxx
- Business Hours: 09:00 - 17:00 WIB (Monday - Friday)

---

*Last updated: September 7, 2025*
