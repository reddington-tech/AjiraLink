# AjiraLink - Architecture & Development Documentation

## Project Overview

AjiraLink is a comprehensive job-matching platform that connects unemployed youth with employment opportunities using an intelligent scoring algorithm.

## Directory Structure

```
AjiraLink/
├── app/
│   ├── Models/              # Eloquent models
│   ├── Http/
│   │   ├── Controllers/     # Application controllers
│   │   ├── Middleware/      # HTTP middleware
│   │   └── Requests/        # Form requests
│   ├── Services/            # Business logic services
│   ├── Mail/                # Mailable classes
│   ├── Jobs/                # Queue jobs
│   └── Policies/            # Authorization policies
├── database/
│   ├── migrations/          # Database migrations
│   ├── seeders/             # Database seeders
│   └── factories/           # Model factories
├── resources/
│   ├── views/               # Blade templates
│   └── css/                 # Stylesheets
├── routes/
│   ├── web.php              # Web routes
│   ├── api.php              # API routes
│   └── auth.php             # Authentication routes
├── config/                  # Configuration files
├── storage/                 # File storage
└── public/                  # Public assets
```

## Core Features

### 1. User Authentication & Authorization
- **Role-Based Access Control**: Admin and Job Seeker roles
- **Email Verification**: Secured registration process
- **Password Reset**: Secure password recovery
- **Account Suspension**: Admin can suspend users

### 2. Profile Management
- Personal information (name, phone, national ID, location, gender, DOB)
- Education history with field of study
- Work experience
- Skills management with tags
- Document uploads (CV, certificates)
- Profile completion tracking

### 3. Intelligent Job Matching
**Scoring Algorithm:**
- Field of Study Match: 50 points (exact match only)
- Education Level: 20 points (meets minimum requirement)
- Skills Match: 30 points (percentage-based)
- **Total: 100 points**

**Qualification Threshold:** 70% match score

### 4. Job Management (Admin)
- Create, edit, delete jobs
- Publish jobs with automatic matching
- Close/archive jobs
- View job matches and applicants
- Track match statistics

### 5. Automatic Email Notifications
- Background job processing
- SMTP email delivery
- HTML email templates
- Scheduled notifications
- Email sent tracking

### 6. Analytics & Reporting
- Admin dashboard with key metrics
- User registration trends
- Job posting statistics
- Match generation statistics
- Email delivery tracking

## Database Schema

### Users Table
- Core authentication and role management

### Profiles Table
- Extended user information
- Profile completion percentage

### Education Table
- User education history
- Field of study tracking

### Skills Table
- Master list of available skills

### User_Skills Table
- Many-to-many relationship between users and skills

### Experience Table
- Work experience history

### Documents Table
- Uploaded files (CV, certificates)
- File metadata tracking

### Jobs Table
- Job postings
- Requirements and specifications
- Status management

### Job_Skills Table
- Many-to-many relationship between jobs and required skills

### Job_Matches Table
- Match scores and breakdowns
- Email notification tracking

### Notifications Table
- In-system notifications
- Read/unread status

### Activity_Logs Table
- User action auditing
- Administrative changes

## Service Layer Architecture

### JobMatchingService
Implements the intelligent matching algorithm:
- `matchJobToAllUsers(Job)` - Batch matching
- `calculateMatchScore(User, Job)` - Score calculation
- `calculateFieldScore()` - Field of study scoring
- `calculateEducationScore()` - Education level scoring
- `calculateSkillsScore()` - Skills percentage matching
- `storeMatches()` - Persist results
- `getQualifiedMatches()` - Retrieve qualified matches

### EmailNotificationService
Manages email notifications:
- `sendJobMatchNotifications()` - Batch sending
- `createSystemNotification()` - In-app notifications
- `sendNotificationToUser()` - Generic notifications

### ProfileService
Manages user profiles:
- `calculateProfileCompletion()` - Completion percentage
- `updateProfileCompletion()` - Update tracking
- `getProfileSummary()` - Profile aggregation

### ActivityLogService
Auditing and logging:
- `log()` - Record user actions
- `getUserActivityLogs()` - Retrieve logs

## Key Design Patterns

### Service Layer Pattern
Business logic separated from controllers for reusability and testing

### Repository Pattern
Data access abstraction (can be implemented for additional abstraction)

### Observer Pattern
Event-driven architecture for profile updates and notifications

### Strategy Pattern
Multiple matching algorithms can be implemented

### Middleware Pattern
Role-based access control and security checks

## Security Features

1. **Authentication**
   - Laravel Breeze built-in
   - Secure password hashing (bcrypt)
   - Session management

2. **Authorization**
   - Role-based middleware (admin, job_seeker)
   - Policy-based authorization
   - Account suspension checks

3. **CSRF Protection**
   - Token validation on all forms
   - SameSite cookie attribute

4. **Data Protection**
   - SQL injection prevention (Eloquent ORM)
   - XSS protection (Blade escaping)
   - File upload validation
   - Input sanitization

5. **API Security**
   - Sanctum token authentication
   - Rate limiting
   - CORS configuration

## Queue & Scheduler

### Queue Jobs
- `ProcessJobMatching` - Batch job matching
- `ProcessDocumentUpload` - File processing

**Configuration:**
```
QUEUE_CONNECTION=database
```

### Scheduled Tasks
- Profile cleanup
- Notification reminders
- Analytics aggregation

**Definition Location:** `app/Console/Kernel.php`

## API Endpoints

### Authentication
```
POST /register
POST /login
POST /logout
GET /verify-email/{id}/{hash}
POST /email/verification-notification
GET /forgot-password
POST /password/email
GET /reset-password/{token}
POST /password/reset
```

### Admin Routes
```
GET /admin/dashboard
GET /admin/users (with filters)
GET /admin/users/{user}
POST /admin/users/{user}/suspend
POST /admin/users/{user}/activate
GET /admin/jobs
POST /admin/jobs (create)
GET /admin/jobs/{job}
PUT /admin/jobs/{job} (update)
DELETE /admin/jobs/{job}
POST /admin/jobs/{job}/publish
POST /admin/jobs/{job}/close
```

### Job Seeker Routes
```
GET /seeker/dashboard
GET /seeker/profile
POST /seeker/profile/personal-info
POST /seeker/profile/education
POST /seeker/profile/experience
POST /seeker/profile/skills
POST /seeker/profile/document
GET /seeker/jobs
GET /seeker/jobs/{job}
GET /seeker/notifications
POST /seeker/notifications/{notification}/read
```

### API Routes
```
GET /api/profile
GET /api/analytics
GET /api/jobs/{job}/match-score
GET /api/jobs/{job}/qualified-matches
GET /api/user-matches
GET /api/skills
POST /api/skills
GET /api/skills/search
```

## Frontend Technology Stack

- **Bootstrap 5**: Responsive UI framework
- **Font Awesome**: Icon library
- **DataTables**: Advanced table sorting/filtering
- **Vanilla JavaScript**: Client-side interactivity
- **CSS3**: Modern styling with gradients and animations

## Color Scheme

- **Primary (Green)**: #2ecc71 - Success, positive actions
- **Secondary (Blue)**: #3498db - Information, secondary actions
- **Dark**: #2c3e50 - Text, dark backgrounds
- **Light**: #ecf0f1 - Backgrounds, borders

## Code Standards

### PHP Coding Standards
- PSR-4 Autoloading
- PSR-12 Code Style
- Type Hints on all methods
- Comprehensive documentation

### Blade Template Standards
- Safe escaping by default
- Component-based structure
- Reusable layouts
- Form validation display

### Database Naming Conventions
- Plural table names
- Lowercase with underscores
- Foreign key pattern: `{model}_id`
- Pivot tables: `{model1}_{model2}`

## Testing

### Unit Tests
```bash
php artisan test --filter=Unit
```

### Feature Tests
```bash
php artisan test --filter=Feature
```

### Test Coverage
```bash
php artisan test --coverage
```

## Performance Considerations

1. **Database Indexing**: Frequently queried columns indexed
2. **Query Optimization**: Eager loading with `with()`
3. **Caching**: Session and cache drivers configured
4. **Job Queuing**: Long-running tasks queued
5. **File Storage**: Organized directory structure

## Future Enhancements

1. **Advanced Filtering**: ML-based job recommendations
2. **Video Interviews**: Built-in interview scheduling
3. **Skills Verification**: Third-party skill certification
4. **Application Tracking**: Candidate journey tracking
5. **Analytics Dashboard**: Advanced reporting
6. **Mobile App**: Native iOS/Android applications
7. **API Rate Limiting**: Comprehensive rate limiting
8. **Two-Factor Authentication**: Enhanced security

## Deployment

### Production Checklist

- [ ] Set `APP_DEBUG=false` in .env
- [ ] Set `APP_ENV=production` in .env
- [ ] Configure HTTPS/SSL
- [ ] Set strong `APP_KEY`
- [ ] Configure database backups
- [ ] Setup queue worker with supervisor
- [ ] Configure cron for scheduler
- [ ] Setup monitoring and logging
- [ ] Configure email service
- [ ] Optimize application cache
- [ ] Enable security headers
- [ ] Test disaster recovery

### Deployment Command
```bash
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```

## Support & Maintenance

- Regular security updates
- Performance monitoring
- Database maintenance
- Error tracking and reporting
- User feedback integration

---

**Version**: 1.0.0
**Last Updated**: June 2026
**Developed by**: AjiraLink Development Team
