# AjiraLink - Deployment Guide

## Production Deployment Checklist

### Pre-Deployment

- [ ] Code review completed
- [ ] All tests passing
- [ ] Database backups created
- [ ] Environment variables configured
- [ ] SSL certificate obtained
- [ ] Server firewall configured
- [ ] Database server secured
- [ ] Email service configured

### Server Setup (Linux/Ubuntu)

```bash
# Update system
sudo apt-get update
sudo apt-get upgrade -y

# Install dependencies
sudo apt-get install -y php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring \
    php8.2-xml php8.2-curl php8.2-zip nginx mysql-server composer git

# Create application directory
sudo mkdir -p /var/www/ajiralink
cd /var/www/ajiralink

# Clone repository
git clone <repository-url> .

# Set permissions
sudo chown -R www-data:www-data /var/www/ajiralink
chmod -R 755 /var/www/ajiralink
chmod -R 775 /var/www/ajiralink/storage
chmod -R 775 /var/www/ajiralink/bootstrap/cache
```

### Application Setup

```bash
# Install dependencies
composer install --no-dev --optimize-autoloader

# Setup environment
cp .env.example .env
php artisan key:generate

# Edit .env with production values
nano .env

# Run migrations
php artisan migrate --force

# Seed database (if needed)
php artisan db:seed

# Clear and optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link

# Set permissions
sudo chown -R www-data:www-data /var/www/ajiralink
```

### Nginx Configuration

Create `/etc/nginx/sites-available/ajiralink`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.com www.your-domain.com;
    root /var/www/ajiralink/public;
    index index.php index.html;

    # Redirect HTTP to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name your-domain.com www.your-domain.com;
    root /var/www/ajiralink/public;
    index index.php index.html;

    # SSL Configuration
    ssl_certificate /etc/ssl/certs/your-cert.crt;
    ssl_certificate_key /etc/ssl/private/your-key.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Security Headers
    add_header Strict-Transport-Security "max-age=31536000" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;

    # Gzip
    gzip on;
    gzip_vary on;
    gzip_min_length 1000;
    gzip_types text/css text/javascript image/svg+xml;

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

    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/ajiralink /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### MySQL Configuration

```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE ajiralink;
CREATE USER 'ajiralink'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON ajiralink.* TO 'ajiralink'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Queue Worker Setup (Supervisor)

Create `/etc/supervisor/conf.d/ajiralink-queue.conf`:

```ini
[program:ajiralink-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/ajiralink/artisan queue:work database --sleep=3 --tries=3
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/ajiralink/storage/logs/queue.log
```

Start supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start all
```

### Scheduler Setup (Cron)

Add to `/etc/crontab`:

```
* * * * * cd /var/www/ajiralink && php artisan schedule:run >> /dev/null 2>&1
```

Or use:
```bash
sudo crontab -e

# Add:
* * * * * cd /var/www/ajiralink && php artisan schedule:run >> /dev/null 2>&1
```

### Monitoring & Logging

```bash
# View Laravel logs
tail -f /var/www/ajiralink/storage/logs/laravel.log

# View Queue logs
tail -f /var/www/ajiralink/storage/logs/queue.log

# Monitor processes
htop
```

### Database Backup

Create `/usr/local/bin/backup-ajiralink.sh`:

```bash
#!/bin/bash

BACKUP_DIR="/backups/ajiralink"
DB_NAME="ajiralink"
DATE=$(date +%Y%m%d_%H%M%S)

mkdir -p $BACKUP_DIR

mysqldump -u ajiralink -p'password' $DB_NAME | gzip > "$BACKUP_DIR/db_$DATE.sql.gz"

# Keep only last 30 days
find $BACKUP_DIR -name "db_*.sql.gz" -mtime +30 -delete
```

Make executable and add to cron:
```bash
chmod +x /usr/local/bin/backup-ajiralink.sh

# Add to crontab
0 2 * * * /usr/local/bin/backup-ajiralink.sh
```

### SSL Certificate (Let's Encrypt)

```bash
sudo apt-get install certbot python3-certbot-nginx
sudo certbot certonly --nginx -d your-domain.com -d www.your-domain.com

# Auto-renewal (runs automatically)
sudo systemctl enable certbot.timer
```

### Health Checks

Create `/var/www/ajiralink/public/health.php`:

```php
<?php
$status = [
    'status' => 'OK',
    'database' => 'OK',
    'queue' => 'OK',
    'timestamp' => date('Y-m-d H:i:s'),
];

try {
    // Check database
    DB::connection()->getPdo();
} catch (\Exception $e) {
    $status['database'] = 'ERROR';
    http_response_code(503);
}

header('Content-Type: application/json');
echo json_encode($status);
```

### Performance Optimization

```bash
# Enable PHP OPcache
# Edit /etc/php/8.2/fpm/php.ini

opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.validate_timestamps=0
opcache.revalidate_freq=0

# Restart PHP-FPM
sudo systemctl restart php8.2-fpm
```

### Monitoring Setup

```bash
# Install Fail2ban for security
sudo apt-get install fail2ban
sudo systemctl enable fail2ban

# Monitor disk space
df -h

# Monitor memory
free -m

# Monitor CPU
top
```

### Email Configuration

Add to .env:
```
MAIL_MAILER=sendmail
# or
MAIL_MAILER=smtp
MAIL_HOST=mail.example.com
MAIL_PORT=587
MAIL_USERNAME=noreply@example.com
MAIL_PASSWORD=password
```

### Rollback Plan

```bash
# Create deployment tag
git tag deployment-v1.0.0

# If rollback needed
git checkout deployment-v1.0.0
php artisan migrate:rollback

# Or keep backup of previous version
cp -r /var/www/ajiralink /var/www/ajiralink.backup.20240601
```

### Post-Deployment

- [ ] Verify website is accessible
- [ ] Check email notifications working
- [ ] Test admin functionality
- [ ] Test job seeker functionality
- [ ] Monitor logs for errors
- [ ] Check performance
- [ ] Verify backups running
- [ ] Test recovery procedures
- [ ] Document configuration
- [ ] Update team on deployment

### Troubleshooting

**503 Service Unavailable:**
```bash
sudo systemctl restart php8.2-fpm nginx
```

**Database Connection Error:**
```bash
# Check MySQL is running
sudo systemctl status mysql

# Verify credentials
mysql -u ajiralink -p'password' -h localhost ajiralink
```

**Queue Not Processing:**
```bash
sudo supervisorctl status
sudo supervisorctl restart all
tail -f /var/www/ajiralink/storage/logs/queue.log
```

**High Memory Usage:**
```bash
php artisan tinker
> \Artisan::call('cache:clear');
> \Artisan::call('config:cache');
```

---

**Deployment Status**: Ready for Production
**Last Updated**: June 2026
