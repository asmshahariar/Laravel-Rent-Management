# RentHub - Deployment Instructions

## Overview
RentHub is a Laravel 10-based home rental platform for Sylhet, Bangladesh. This document provides comprehensive deployment instructions for both shared hosting and VPS environments.

## Prerequisites

### System Requirements
- PHP 8.1 or higher
- MySQL 5.7 or higher
- Composer
- Node.js 16+ and npm
- Web server (Apache/Nginx)

### Laravel Requirements
- OpenSSL PHP Extension
- PDO PHP Extension
- Mbstring PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- BCMath PHP Extension
- Fileinfo PHP Extension

## Environment Setup

### 1. Clone the Repository
```bash
git clone <repository-url>
cd renthub
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node.js dependencies
npm install

# Build assets for production
npm run build
```

### 3. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Environment Variables
Edit the `.env` file with your production settings:

```env
APP_NAME="RentHub"
APP_ENV=production
APP_KEY=base64:your-generated-key
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=renthub_production
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Email Configuration (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"

# Payment Gateway Configuration
# Stripe
STRIPE_KEY=pk_live_your_stripe_key
STRIPE_SECRET=sk_live_your_stripe_secret
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret

# SSLCommerz (Bangladesh)
SSLCOMMERZ_STORE_ID=your_store_id
SSLCOMMERZ_STORE_PASSWORD=your_store_password
SSLCOMMERZ_SANDBOX=false

# bKash
BKASH_APP_KEY=your_bkash_app_key
BKASH_APP_SECRET=your_bkash_app_secret
BKASH_USERNAME=your_bkash_username
BKASH_PASSWORD=your_bkash_password
BKASH_SANDBOX=false

# Nagad
NAGAD_MERCHANT_ID=your_nagad_merchant_id
NAGAD_MERCHANT_NUMBER=your_nagad_merchant_number
NAGAD_PUBLIC_KEY=your_nagad_public_key
NAGAD_PRIVATE_KEY=your_nagad_private_key
NAGAD_SANDBOX=false

# File Storage (AWS S3 - Optional)
AWS_ACCESS_KEY_ID=your_aws_access_key
AWS_SECRET_ACCESS_KEY=your_aws_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your_s3_bucket
AWS_USE_PATH_STYLE_ENDPOINT=false

# Session and Cache
SESSION_DRIVER=database
CACHE_DRIVER=database
QUEUE_CONNECTION=database

# Security
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=strict
```

## Deployment Options

## Option 1: Shared Hosting Deployment

### Step 1: Upload Files
1. Upload all files to your hosting account
2. Move the `public` folder contents to your domain's public folder (usually `public_html`)
3. Update the `index.php` file paths to point to the correct Laravel installation directory

### Step 2: Update index.php
Edit `public_html/index.php`:
```php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```

### Step 3: Set Permissions
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### Step 4: Database Setup
1. Create a MySQL database through your hosting control panel
2. Import the database schema or run migrations (if possible)
3. Update `.env` with database credentials

### Step 5: Run Artisan Commands (if SSH access available)
```bash
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

## Option 2: VPS/Dedicated Server Deployment

### Step 1: Server Setup (Ubuntu/CentOS)

#### Install Required Software
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP 8.1
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip php8.1-gd php8.1-bcmath -y

# Install MySQL
sudo apt install mysql-server -y

# Install Nginx
sudo apt install nginx -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs
```

### Step 2: Configure Nginx
Create `/etc/nginx/sites-available/renthub`:
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/renthub/public;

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
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/renthub /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Step 3: SSL Certificate (Let's Encrypt)
```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

### Step 4: Database Setup
```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE renthub_production;
CREATE USER 'renthub_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON renthub_production.* TO 'renthub_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 5: Deploy Application
```bash
# Clone repository
cd /var/www
sudo git clone <repository-url> renthub
cd renthub

# Set ownership
sudo chown -R www-data:www-data /var/www/renthub
sudo chmod -R 755 /var/www/renthub/storage
sudo chmod -R 755 /var/www/renthub/bootstrap/cache

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# Setup environment
cp .env.example .env
php artisan key:generate

# Run migrations and seeders
php artisan migrate --force
php artisan db:seed --force

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

## Post-Deployment Setup

### 1. Create Admin User
```bash
php artisan make:filament-user
```

### 2. Set up Cron Jobs
Add to crontab (`crontab -e`):
```bash
* * * * * cd /var/www/renthub && php artisan schedule:run >> /dev/null 2>&1
```

### 3. Configure Queue Worker (Optional)
Create systemd service `/etc/systemd/system/renthub-worker.service`:
```ini
[Unit]
Description=RentHub Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/renthub/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

Enable and start:
```bash
sudo systemctl enable renthub-worker
sudo systemctl start renthub-worker
```

## Security Considerations

### 1. File Permissions
```bash
# Set proper permissions
sudo chown -R www-data:www-data /var/www/renthub
sudo find /var/www/renthub -type f -exec chmod 644 {} \;
sudo find /var/www/renthub -type d -exec chmod 755 {} \;
sudo chmod -R 755 /var/www/renthub/storage
sudo chmod -R 755 /var/www/renthub/bootstrap/cache
```

### 2. Environment Security
- Never commit `.env` file to version control
- Use strong database passwords
- Enable HTTPS in production
- Set `APP_DEBUG=false` in production
- Use secure session cookies

### 3. Database Security
- Use dedicated database user with limited privileges
- Enable MySQL firewall rules
- Regular database backups

## Monitoring and Maintenance

### 1. Log Monitoring
Monitor Laravel logs:
```bash
tail -f /var/www/renthub/storage/logs/laravel.log
```

### 2. Performance Optimization
```bash
# Enable OPcache in PHP
# Configure Redis for caching (optional)
# Set up CDN for static assets
```

### 3. Backup Strategy
```bash
# Database backup
mysqldump -u renthub_user -p renthub_production > backup_$(date +%Y%m%d_%H%M%S).sql

# File backup
tar -czf renthub_backup_$(date +%Y%m%d_%H%M%S).tar.gz /var/www/renthub
```

## Troubleshooting

### Common Issues

1. **Permission Errors**
   ```bash
   sudo chown -R www-data:www-data storage bootstrap/cache
   sudo chmod -R 755 storage bootstrap/cache
   ```

2. **500 Internal Server Error**
   - Check Laravel logs in `storage/logs/`
   - Verify `.env` configuration
   - Ensure all required PHP extensions are installed

3. **Database Connection Issues**
   - Verify database credentials in `.env`
   - Check MySQL service status
   - Ensure database exists and user has proper permissions

4. **Asset Loading Issues**
   - Run `npm run build` to compile assets
   - Check if `storage:link` was created
   - Verify file permissions

## Payment Gateway Testing

### Test Credentials

#### SSLCommerz Sandbox
```env
SSLCOMMERZ_STORE_ID=testbox
SSLCOMMERZ_STORE_PASSWORD=qwerty
SSLCOMMERZ_SANDBOX=true
```

#### bKash Sandbox
```env
BKASH_APP_KEY=4f6o0cjiki2rfm34kfdadl1eqq
BKASH_APP_SECRET=2is7hdktrekvrbljjh44ll3d9l1dtjo4pasmjvs5vl5qr3fug4b
BKASH_USERNAME=sandboxTokenizedUser02
BKASH_PASSWORD=sandboxTokenizedUser02@12345
BKASH_SANDBOX=true
```

## Support and Documentation

- Laravel Documentation: https://laravel.com/docs/10.x
- Filament Documentation: https://filamentphp.com/docs
- Payment Gateway Documentation:
  - SSLCommerz: https://developer.sslcommerz.com/
  - bKash: https://developer.bka.sh/
  - Stripe: https://stripe.com/docs

## License
This project is proprietary software. All rights reserved.
