# AjiraLink - Connecting Skills to Opportunities

A comprehensive, production-ready job-matching platform for unemployed youth built with Laravel 12.

## Features

### 🎯 Intelligent Job Matching Engine
- Score-based matching algorithm
- Field of study evaluation (50 points)
- Education level verification (20 points)
- Skills matching (30 points)
- Automatic threshold matching (70% and above)

### 👥 User Management
- Role-based access control (Admin & Job Seeker)
- Comprehensive profile management
- Education and experience tracking
- Skills and certifications
- Document uploads (CV, certificates)
- Profile completion monitoring

### 💼 Job Management
- Create, edit, and manage job postings
- Skill requirement specification
- Education level requirements
- Experience requirement tracking
- Application deadline management
- Job status management (draft, published, closed)

### 📧 Automated Notifications
- Queue-based email delivery
- HTML email templates
- Smart notification triggers
- Email delivery tracking
- In-system notifications

### 📊 Admin Dashboard
- Real-time analytics
- User registration statistics
- Job posting metrics
- Match generation statistics
- Email delivery tracking
- Recent registrations view

### 🔐 Security Features
- CSRF protection
- XSS prevention
- SQL injection prevention
- Secure file upload validation
- Role-based middleware
- Account suspension capabilities

## Technology Stack

- **Backend**: Laravel 12
- **Language**: PHP 8.2+
- **Database**: MySQL 8.0+
- **Frontend**: Bootstrap 5, Vanilla JavaScript
- **Icons**: Font Awesome 6
- **Data Tables**: DataTables with Bootstrap 5
- **Email**: SMTP with Laravel Mail
- **Queuing**: Database queue driver
- **Authentication**: Laravel Breeze

## Quick Start

### Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & npm

### Installation

1. **Clone the repository**
```bash
cd c:\xampp\htdocs\AjiraLink
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database**
```bash
# Edit .env with your database credentials
DB_DATABASE=ajiralink
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run migrations**
```bash
php artisan migrate
php artisan db:seed
```

6. **Setup storage**
```bash
php artisan storage:link
```

7. **Start application**
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Default Credentials

### Admin Account
- **Email**: admin@ajiralink.com
- **Password**: password

### Sample Job Seekers
- **Email**: john@example.com
- **Email**: jane@example.com
- **Email**: peter@example.com
- **Password**: password (for all)

## Project Structure

```
app/
├── Models/              # Database models
├── Http/
│   ├── Controllers/     # Route controllers
│   ├── Middleware/      # HTTP middleware
│   └── Requests/        # Form requests
├── Services/            # Business logic
├── Mail/                # Mailable classes
└── Jobs/                # Queued jobs

database/
├── migrations/          # Database structure
└── seeders/             # Sample data

resources/
└── views/               # Blade templates

routes/
├── web.php              # Web routes
├── api.php              # API routes
└── auth.php             # Auth routes
```

## Key Features Explained

### Job Matching Algorithm

The system evaluates candidate-job fit using three criteria:

1. **Field of Study** (50 points)
   - Full match = 50 points
   - No match = 0 points

2. **Education Level** (20 points)
   - Meets minimum = 20 points
   - Below minimum = 0 points

3. **Skills** (30 points)
   - Percentage of required skills × 30

**Example:**
- Job requires: ICT, Diploma, PHP + MySQL + Networking
- User has: ICT, Degree, PHP + MySQL + Linux
- Score: 50 + 20 + 20 (2/3 skills) = 90%
- Result: Email sent to user

### Queue Processing

Background jobs handle:
- Job matching calculations
- Email notifications
- Document processing

**Start Queue Worker:**
```bash
php artisan queue:work
```

## API Documentation

### Authentication
All API endpoints require token authentication:
```
Authorization: Bearer {token}
```

### Endpoints

#### Jobs
```
GET    /api/jobs/{job}/match-score
GET    /api/jobs/{job}/qualified-matches
GET    /api/user-matches
```

#### Skills
```
GET    /api/skills
GET    /api/skills/search?q=php
POST   /api/skills
```

#### Users
```
GET    /api/profile
GET    /api/analytics
```

## Configuration

### Environment Variables

```env
# App
APP_NAME=AjiraLink
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:YOUR_KEY_HERE

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=ajiralink
DB_USERNAME=root
DB_PASSWORD=

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_USERNAME=
MAIL_PASSWORD=

# Queue
QUEUE_CONNECTION=database

# Matching
MATCH_SCORE_THRESHOLD=70
```

## Admin Features

### Dashboard
- View system statistics
- See recent registrations
- Quick access to management areas

### User Management
- View all job seekers
- Search and filter users
- Suspend/activate accounts
- View detailed user profiles

### Job Management
- Create new job postings
- Edit existing jobs
- Publish jobs (triggers matching)
- Close/archive jobs
- View matched candidates
- Track email notifications

## Job Seeker Features

### Profile Management
- Personal information
- Education history
- Work experience
- Skills management
- Document uploads
- Profile completion tracking

### Job Search
- Browse all published jobs
- View match scores
- Filter by location and type
- See job details
- Application links

### Notifications
- Real-time job alerts
- Match notifications
- In-app notifications
- Email notifications

## Database Migrations

Key tables created:
- `users` - User authentication
- `profiles` - Extended user info
- `education` - Education history
- `skills` - Available skills
- `user_skills` - User skill assignments
- `experience` - Work experience
- `documents` - Uploaded files
- `jobs` - Job postings
- `job_skills` - Job requirements
- `job_matches` - Match results
- `notifications` - System notifications
- `activity_logs` - Audit trail

## Email Templates

### Job Match Notification
- Beautiful HTML email
- Job details included
- Match score highlighted
- Call-to-action button
- Professional branding

## Security Considerations

1. **CSRF Protection**: All forms protected
2. **SQL Injection**: Eloquent ORM prevents injection
3. **XSS Protection**: Blade template escaping
4. **File Validation**: Type and size restrictions
5. **Authentication**: Secure password hashing
6. **Authorization**: Role-based middleware
7. **Rate Limiting**: Configurable throttling

## Performance Optimization

- Database query optimization
- Eager loading relationships
- Indexed database columns
- Session caching
- Query result caching
- Asset minification
- Image optimization

## Troubleshooting

### Queue Not Working
```bash
php artisan queue:work
php artisan queue:failed
php artisan queue:retry all
```

### Storage Permissions
```bash
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### Database Connection
```bash
# Verify MySQL is running
# Check .env credentials
# Ensure database exists
```

### Email Not Sending
- Verify SMTP credentials
- Check mail configuration
- Review Laravel logs
- Test with Mailtrap

## Deployment

### Production Checklist
- [ ] Set APP_DEBUG=false
- [ ] Use HTTPS/SSL
- [ ] Configure proper database
- [ ] Setup queue worker
- [ ] Configure scheduler
- [ ] Setup monitoring
- [ ] Enable security headers
- [ ] Test email delivery
- [ ] Backup configuration
- [ ] Test disaster recovery

### Deploy Commands
```bash
composer install --no-dev
php artisan config:cache
php artisan route:cache
php artisan migrate --force
```

## Development

### Running Tests
```bash
php artisan test
```

### Viewing Logs
```bash
tail -f storage/logs/laravel.log
```

### Tinker Shell
```bash
php artisan tinker
```

## Contributing

Please follow Laravel best practices and SOLID principles when contributing.

## Support

For issues and feature requests, please open an issue on the project repository.

## License

This project is proprietary and confidential. All rights reserved.

## Changelog

### Version 1.0.0 (June 2026)
- Initial release
- Complete job matching system
- Admin and job seeker functionality
- Email notifications
- API endpoints
- Database schema
- Security features
- Documentation

---

**Built with ❤️ for AjiraLink**  
**Connecting Skills to Opportunities**
