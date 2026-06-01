# AjiraLink - Installation Guide

## System Requirements

- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & npm (optional, for frontend compilation)
- Laravel 12
- Apache/Nginx web server

## Installation Steps

### 1. Clone the Repository
```bash
cd c:\xampp\htdocs\AjiraLink
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
```bash
# Copy .env.example to .env
cp .env.example .env

# Edit .env file with your settings
- APP_KEY: Generate with `php artisan key:generate`
- DB_DATABASE: ajiralink
- DB_USERNAME: root
- DB_PASSWORD: [your MySQL password]
- MAIL_MAILER: smtp (or your email service)
- MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE ajiralink;
EXIT;

# Run migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

### 6. Setup Storage Link
```bash
php artisan storage:link
```

### 7. Configure Queue
Edit `.env` to set `QUEUE_CONNECTION=database`

Create queue jobs table:
```bash
php artisan queue:table
php artisan migrate
```

### 8. Build Frontend Assets
```bash
npm run build
# or for development:
npm run dev
```

### 9. Start the Application

**Development:**
```bash
php artisan serve
# Visit: http://localhost:8000
```

**Production:**
Configure Apache/Nginx virtual host to point to `public/` directory

## Default Credentials

**Admin Account:**
- Email: admin@ajiralink.com
- Password: password

**Sample Job Seekers:**
- Email: john@example.com
- Email: jane@example.com
- Email: peter@example.com
- Password: password (for all)

## Queue Worker Setup

For production email notifications to work:

```bash
# Start queue worker
php artisan queue:work

# Or with supervisor for persistence
[supervisor config example]
```

## Scheduler Setup

Add to server crontab for automated scheduling:

```bash
* * * * * cd /path/to/ajiralink && php artisan schedule:run >> /dev/null 2>&1
```

## Email Configuration

### For Development (Mailtrap):
1. Sign up at mailtrap.io
2. Get SMTP credentials
3. Update .env:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

### For Production:
Use your email service provider credentials (SendGrid, AWS SES, etc.)

## File Upload Configuration

Ensure proper directory permissions:

```bash
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
chmod -R 755 public/uploads/
```

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check DB credentials in .env
- Ensure database exists: `mysql -u root -p -e "SHOW DATABASES;"`

### Storage Link Error
```bash
php artisan storage:link --force
```

### Permission Denied Errors
```bash
sudo chown -R www-data:www-data /var/www/ajiralink
chmod -R 775 storage bootstrap/cache
```

### Queue Not Processing
```bash
# Check queue
php artisan queue:work --daemon

# Check failed jobs
php artisan queue:failed
php artisan queue:retry all
```

## API Documentation

### Authentication
All API endpoints require Sanctum authentication:
```
Authorization: Bearer {token}
```

### Job Matching API
- `GET /api/jobs/{job}/match-score` - Calculate match score
- `GET /api/jobs/{job}/qualified-matches` - Get qualified matches
- `GET /api/user-matches` - Get user's matches

### Skills API
- `GET /api/skills` - List all skills
- `GET /api/skills/search?q=php` - Search skills
- `POST /api/skills` - Create skill (admin only)

### User API
- `GET /api/profile` - Get user profile
- `GET /api/analytics` - Get system analytics (admin only)

## Performance Optimization

### Database Optimization
```bash
# Index optimization
php artisan tinker
> DB::statement('ANALYZE TABLE users, jobs, job_matches, notifications;')
```

### Cache Configuration
Edit `.env`:
```
CACHE_DRIVER=redis
SESSION_DRIVER=redis
```

### Load Testing
```bash
php artisan tinker
> \Artisan::call('db:seed', ['--class' => 'LargeDataSeeder']);
```

## Security Considerations

1. **CSRF Protection**: Enabled by default in all forms
2. **SQL Injection Prevention**: Using Eloquent ORM & prepared statements
3. **XSS Protection**: Blade template escaping enabled
4. **File Upload Validation**: Type and size restrictions implemented
5. **Rate Limiting**: Configure in `app/Http/Middleware`
6. **Environment Variables**: Never commit .env file

## Maintenance

### Regular Backups
```bash
mysqldump -u root -p ajiralink > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Clean Old Files
```bash
php artisan storage:cleanup
```

### Monitor Logs
```bash
tail -f storage/logs/laravel.log
```

### Update Dependencies
```bash
composer update
npm update
```

## Support & Documentation

- Laravel Docs: https://laravel.com/docs
- Bootstrap 5: https://getbootstrap.com/docs/5.0
- Font Awesome: https://fontawesome.com/docs

## License

This project is private and proprietary to AjiraLink.

---

**Last Updated**: June 2026
