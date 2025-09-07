# 🚀 Deployment Guide - EcoPoint

Panduan lengkap untuk deploy EcoPoint ke production.

## 🌐 Deployment Options

### 1. **Shared Hosting (cPanel)**

#### Requirements
- PHP 8.2+
- MySQL 8.0+
- Composer access via SSH/Terminal

#### Steps
```bash
# 1. Upload files (exclude vendor, node_modules)
# 2. Install dependencies
composer install --optimize-autoloader --no-dev

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Database setup
php artisan migrate --force
php artisan db:seed --force

# 5. Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# 6. Storage permissions
php artisan storage:link
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 2. **VPS/Cloud Server (Ubuntu)**

#### Server Setup
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP 8.2
sudo apt install software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-gd

# Install Nginx
sudo apt install nginx

# Install MySQL
sudo apt install mysql-server
sudo mysql_secure_installation

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs
```

#### Application Deployment
```bash
# Clone repository
git clone https://github.com/yourusername/EcoPoint_Sistem_Bank_Sampah_Digital.git
cd EcoPoint_Sistem_Bank_Sampah_Digital

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
mysql -u root -p
CREATE DATABASE ecopoint_production;
EXIT;

# Configure .env
nano .env
```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/EcoPoint_Sistem_Bank_Sampah_Digital/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 3. **Docker Deployment**

#### Dockerfile
```dockerfile
FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install Node.js
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash -
RUN apt-get install -y nodejs

# Set working directory
WORKDIR /var/www

# Copy application files
COPY . .

# Install dependencies
RUN composer install --optimize-autoloader --no-dev
RUN npm install && npm run build

# Set permissions
RUN chown -R www-data:www-data /var/www
RUN chmod -R 755 storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
```

#### docker-compose.yml
```yaml
version: '3.8'

services:
  app:
    build: .
    container_name: ecopoint-app
    volumes:
      - .:/var/www
    networks:
      - ecopoint-network

  nginx:
    image: nginx:alpine
    container_name: ecopoint-nginx
    ports:
      - "80:80"
    volumes:
      - .:/var/www
      - ./docker/nginx/nginx.conf:/etc/nginx/conf.d/default.conf
    networks:
      - ecopoint-network

  mysql:
    image: mysql:8.0
    container_name: ecopoint-mysql
    environment:
      MYSQL_DATABASE: ecopoint_db
      MYSQL_ROOT_PASSWORD: root_password
      MYSQL_USER: ecopoint_user
      MYSQL_PASSWORD: ecopoint_password
    ports:
      - "3306:3306"
    volumes:
      - mysql_data:/var/lib/mysql
    networks:
      - ecopoint-network

volumes:
  mysql_data:

networks:
  ecopoint-network:
    driver: bridge
```

## 🔧 Production Configuration

### Environment Variables (.env)
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=ecopoint_production
DB_USERNAME=ecopoint_user
DB_PASSWORD=secure_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

### Security Checklist
- [ ] Set `APP_DEBUG=false`
- [ ] Use strong database passwords
- [ ] Enable HTTPS/SSL
- [ ] Configure firewall rules
- [ ] Set proper file permissions
- [ ] Enable fail2ban (VPS)
- [ ] Regular backup strategy
- [ ] Monitor application logs

### Performance Optimization
```bash
# Laravel optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Database indexing
php artisan db:seed --class=DatabaseIndexSeeder

# Enable OPcache (php.ini)
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=4000
```

## 📊 Monitoring & Maintenance

### Backup Strategy
```bash
# Database backup
mysqldump -u username -p ecopoint_production > backup_$(date +%Y%m%d).sql

# File backup
tar -czf files_backup_$(date +%Y%m%d).tar.gz /var/www/EcoPoint_Sistem_Bank_Sampah_Digital

# Automated backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u username -p ecopoint_production > /backups/db_$DATE.sql
tar -czf /backups/files_$DATE.tar.gz /var/www/EcoPoint_Sistem_Bank_Sampah_Digital
find /backups -type f -mtime +7 -delete  # Keep only 7 days
```

### Log Monitoring
```bash
# Application logs
tail -f storage/logs/laravel.log

# Nginx logs
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log

# MySQL logs
tail -f /var/log/mysql/error.log
```

## 🚀 Go Live Checklist

- [ ] Domain configured and DNS pointing to server
- [ ] SSL certificate installed
- [ ] Database migrated and seeded
- [ ] Environment variables configured
- [ ] File permissions set correctly
- [ ] Storage linked (`php artisan storage:link`)
- [ ] Caches cleared and optimized
- [ ] Email configuration tested
- [ ] Admin user created
- [ ] Backup strategy implemented
- [ ] Monitoring tools configured

---

**🎉 Your EcoPoint is now live!** Remember to monitor performance and maintain regular backups.
