# AjiraLink - Setup Guide

This guide will help you set up AjiraLink for local development and testing.

## System Requirements

Before you start, ensure you have:
- PHP 8.2 or higher
- MySQL 8.0 or higher  
- Composer
- Node.js & npm (optional, for asset compilation)
- Git

## Local Development Setup (Windows with XAMPP)

### Step 1: Prepare Environment

```bash
# Navigate to project directory
cd c:\xampp\htdocs\AjiraLink

# Create .env file
copy .env.example .env

# Open .env and configure:
# - APP_KEY (generate below)
# - Database credentials
# - Email settings (optional for testing)
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install frontend dependencies (optional)
npm install
```

### Step 3: Generate Application Key

```bash
php artisan key:generate
```

### Step 4: Database Setup

```bash
# 1. Start XAMPP Control Panel
# 2. Start Apache and MySQL

# 3. Create database via phpMyAdmin
# - Go to http://localhost/phpmyadmin
# - Create new database: ajiralink

# OR use command line:
mysql -u root -p -e "CREATE DATABASE ajiralink;"
```

### Step 5: Run Migrations

```bash
php artisan migrate
```

### Step 6: Seed Sample Data

```bash
php artisan db:seed
```

### Step 7: Setup Storage

```bash
php artisan storage:link
```

### Step 8: Start Development Server

```bash
php artisan serve
```

Visit: http://localhost:8000

## Default Login Credentials

### Admin Account
```
Email: admin@ajiralink.com
Password: password
```

### Job Seeker Accounts
```
Email: john@example.com
Email: jane@example.com
Email: peter@example.com
Password: password (for all)
```

## First Steps

### 1. Login as Admin
- Click "Login" or visit http://localhost:8000/login
- Use admin credentials
- You'll see the Admin Dashboard

### 2. Explore Admin Features
- Navigate to "User Management" to see job seekers
- Visit "Job Management" to create jobs
- View analytics and statistics

### 3. Create a Sample Job
- Go to Admin > Job Management
- Click "Create New Job"
- Fill in job details:
  - Title: "Senior PHP Developer"
  - Organization: "Tech Company"
  - Location: "Nairobi"
  - Job Type: "Full Time"
  - Description: Add job details
  - Education Level: "Degree"
  - Field of Study: "ICT"
  - Required Skills: PHP, Laravel, MySQL
  - Deadline: Set future date
- Save as Draft first

### 4. Publish and Test Matching
- Click "Publish" on the job
- The system will automatically:
  - Calculate match scores for all users
  - Send emails to qualified candidates (if configured)
  - Create notifications

### 5. Login as Job Seeker
- Logout and login as john@example.com (password: password)
- View your dashboard
- Check recommended jobs
- See your match scores
- Browse all jobs
- Check notifications

## Queue Processing (Optional)

For background job processing:

```bash
# Start queue worker in a new terminal
php artisan queue:work

# The worker will process:
# - Job matching calculations
# - Email notifications
# - Document uploads
```

Without queue worker, jobs are processed synchronously (slower).

## Email Testing

### Option 1: Use Mailtrap (Free)

1. Sign up at https://mailtrap.io
2. Get SMTP credentials
3. Update .env:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```
4. Test sending by publishing a job

### Option 2: Use Log Driver

```env
MAIL_MAILER=log
```

View sent emails in: `storage/logs/laravel.log`

## Building Frontend Assets

### Development Mode

```bash
npm run dev
```

Automatically recompiles on file changes.

### Production Build

```bash
npm run build
```

Optimized for performance.

## Common Commands

```bash
# Database
php artisan migrate              # Run migrations
php artisan migrate:rollback     # Rollback migrations
php artisan db:seed             # Seed database
php artisan tinker              # Interactive shell

# Cache & Config
php artisan config:cache        # Cache configuration
php artisan cache:clear         # Clear cache
php artisan config:clear        # Clear config cache

# Queue
php artisan queue:work          # Start queue worker
php artisan queue:failed        # View failed jobs
php artisan queue:retry all     # Retry all failed jobs

# Views
php artisan view:cache          # Cache views
php artisan view:clear          # Clear view cache

# Routes
php artisan route:list          # List all routes
php artisan route:cache         # Cache routes
```

## Project Structure Tour

```
app/
├── Models/           # Database models (User, Job, etc.)
├── Http/
│   ├── Controllers/  # Request handlers
│   └── Middleware/   # Route middleware
├── Services/         # Business logic (JobMatchingService, etc.)
├── Mail/             # Email classes
└── Jobs/             # Queue jobs

database/
├── migrations/       # Database structure
└── seeders/         # Sample data

resources/
└── views/           # HTML templates (Blade)
    ├── admin/       # Admin templates
    ├── jobseeker/   # Job seeker templates
    └── auth/        # Authentication templates

routes/
├── web.php          # Web routes
├── api.php          # API routes
└── auth.php         # Auth routes
```

## Tips & Tricks

### View Database with phpMyAdmin
- Visit: http://localhost/phpmyadmin
- Username: root
- Password: (leave blank or your XAMPP password)

### Access Storage Files
- Uploaded files stored in: `storage/app/public/`
- Accessible via: `public/storage/` URL

### Debug Mode
In .env, set `APP_DEBUG=true` for detailed error messages (development only).

### Database Debugging
```bash
php artisan tinker
> App\Models\User::all();
> App\Models\Job::all();
> App\Models\JobMatch::all();
```

### Clear Everything
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan migrate:refresh --seed
```

## Troubleshooting

### Port 8000 Already in Use
```bash
# Use different port
php artisan serve --port=8001
```

### Database Connection Error
1. Verify MySQL is running (XAMPP Control Panel)
2. Check .env credentials
3. Test connection: `mysql -u root -p`

### Storage Permission Error
```bash
# Fix permissions
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### Composer Error
```bash
# Clear composer cache
composer clear-cache
composer install
```

### npm Error
```bash
# Clear npm cache
npm cache clean --force
npm install
```

## Next Steps

1. **Explore the Admin Interface**
   - Create multiple jobs
   - Manage users
   - View match statistics

2. **Test as Job Seeker**
   - Complete your profile
   - Upload documents
   - Search jobs
   - Check notifications

3. **Review Code**
   - Study JobMatchingService
   - Understand EmailNotificationService
   - Review Controllers and Models
   - Check Blade templates

4. **Customize**
   - Update branding
   - Modify colors/theme
   - Add new fields
   - Extend functionality

## Documentation

- **README.md** - Project overview
- **INSTALLATION_GUIDE.md** - Detailed setup
- **ARCHITECTURE.md** - Technical architecture
- **DEPLOYMENT.md** - Production deployment
- **Laravel Docs** - https://laravel.com/docs

## Getting Help

1. Check error messages in browser
2. Check logs: `storage/logs/laravel.log`
3. Use Tinker: `php artisan tinker`
4. Review documentation files
5. Check Laravel official documentation

---

**Happy coding with AjiraLink!**  
**Connecting Skills to Opportunities**
