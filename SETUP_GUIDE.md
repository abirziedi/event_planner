# Event Planner - Quick Setup Guide

## Prerequisites
- PHP 8.1+
- Composer
- Node.js & npm
- MySQL or SQLite

## Step-by-Step Setup

### 1. Clone/Navigate to Project
```bash
cd c:\Users\ziedi\projet-commerce
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install JavaScript Dependencies
```bash
npm install
```

### 4. Create .env File
```bash
cp .env.example .env
```

Edit `.env` and configure your database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_planner
DB_USERNAME=root
DB_PASSWORD=
```

Or use SQLite:
```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

### 5. Generate App Key
```bash
php artisan key:generate
```

### 6. Create Database
For SQLite:
```bash
touch database/database.sqlite
```

For MySQL, create the database in your database client first.

### 7. Run Migrations
```bash
php artisan migrate
```

### 8. Seed Database with Initial Data
```bash
php artisan db:seed
```

This will create:
- Admin account (admin@eventplanner.com / password)
- Test user (test@example.com)
- 8 default event categories

### 9. Create Storage Link
```bash
php artisan storage:link
```

This allows public access to uploaded images.

### 10. Build Frontend Assets
```bash
npm run dev
```

For production:
```bash
npm run build
```

### 11. Start Development Server
```bash
php artisan serve
```

The application will be available at: http://localhost:8000

## Additional features configuration

- Run `php artisan migrate` after updating the application to add user blocking, event coordinates, user messages, and review moderation fields.
- The home page shows user reviews to visitors. Signed-in users can rate the application or an event from the “Avis des utilisateurs” section; administrators can hide or delete reviews from Admin > “Avis”.
- Event locations can be selected on an OpenStreetMap map or found by searching for an address or venue. No Google API key is required; event pages still provide a link to open the saved coordinates in Google Maps.
- Email notifications and password-reset links use Laravel's configured mailer. The default `MAIL_MAILER=log` writes messages to `storage/logs/laravel.log` instead of delivering them. Configure `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_SCHEME`, and `MAIL_FROM_ADDRESS` in `.env` to deliver email through your provider. Do not commit mail credentials or API keys.

## Testing the Application

### Admin Login
1. Go to http://localhost:8000/login
2. Enter credentials:
   - Email: admin@eventplanner.com
   - Password: password
3. Access admin panel at http://localhost:8000/admin/dashboard

### Create Sample Event
1. Login as admin
2. Navigate to Admin > Events
3. Click "Add New Event"
4. Fill in event details:
   - Title: "Tech Conference 2025"
   - Description: Add a description
   - Start Date: Select a future date
   - End Date: After start date
   - Location: Enter a city/venue
   - Capacity: 100
   - Category: Technology
   - Price: 50 (or check "Free Event")
   - Image: Upload an image (optional)
5. Click "Create Event"

### User Registration
1. Logout and go to http://localhost:8000
2. Browse available events
3. Click "Register Now" on an event
4. Login (or register new account) if needed
5. Confirm registration

### View Registrations
1. After registering, click "My Registrations"
2. View all registered events
3. Option to cancel registration

## Directory Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── EventController.php          # Event CRUD
│   │   ├── RegistrationController.php   # Registration management
│   │   ├── CategoryController.php       # Category CRUD
│   │   ├── AdminController.php          # Admin dashboard
│   │   └── Auth/
│   │       └── AuthController.php       # Authentication
│   └── Middleware/
├── Models/
│   ├── User.php                         # User model with roles
│   ├── Event.php                        # Event model
│   ├── Category.php                     # Category model
│   └── Registration.php                 # Registration pivot
├── Policies/
│   └── AdminPolicy.php                  # Authorization
└── Providers/

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2025_01_18_000001_create_categories_table.php
│   ├── 2025_01_18_000002_create_events_table.php
│   └── 2025_01_18_000003_create_registrations_table.php
├── factories/
│   └── UserFactory.php
└── seeders/
    └── DatabaseSeeder.php

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php                # Main layout
│   ├── events/
│   │   ├── index.blade.php              # Event listing
│   │   └── show.blade.php               # Event details
│   ├── user/
│   │   └── my-registrations.blade.php   # User registrations
│   ├── admin/
│   │   ├── dashboard.blade.php          # Admin dashboard
│   │   ├── registrations.blade.php      # All registrations
│   │   ├── events/
│   │   │   ├── index.blade.php          # Manage events
│   │   │   ├── create.blade.php         # Create event
│   │   │   └── edit.blade.php           # Edit event
│   │   └── categories/
│   │       ├── index.blade.php          # Manage categories
│   │       ├── create.blade.php         # Create category
│   │       └── edit.blade.php           # Edit category
│   └── auth/
│       ├── login.blade.php              # Login form
│       └── register.blade.php           # Registration form
└── css/ & js/

routes/
└── web.php                              # All routes defined

public/
├── storage/                             # Symlink to storage
└── index.php

config/
└── filesystems.php                      # Storage configuration
```

## Key Features Implemented

### ✅ Event Management
- Full CRUD operations for events
- Event images upload
- Category assignment
- Capacity management
- Free/paid events support
- Event status (active/archived)

### ✅ User Features
- Browse and search events
- Filter by category
- Register/unregister for events
- View personal registrations
- Pagination

### ✅ Admin Features
- Complete event management
- Category CRUD
- View all registrations
- Dashboard with statistics
- Role-based access control

### ✅ Authentication
- Custom auth system (no laravel/ui required)
- User registration with validation
- Login/logout functionality
- Remember me option
- Role differentiation

### ✅ UI/UX
- Bootstrap 5 responsive design
- Modern gradient styling
- Font Awesome icons
- Success/error messages
- Form validation
- Pagination

## Common Commands

```bash
# Clear all caches
php artisan cache:clear

# Create new migration
php artisan make:migration create_table_name

# Create new model
php artisan make:model ModelName

# Create new controller
php artisan make:controller ControllerName

# Run specific seeder
php artisan db:seed --class=DatabaseSeeder

# Reset database
php artisan migrate:fresh --seed

# Check routes
php artisan route:list

# Optimize application
php artisan optimize

# Build production assets
npm run build
```

## Database Relationships

```
User (1) ──→ (M) Event          [created_by]
User (M) ←→ (M) Event           [through Registration]
Event (M) ──→ (1) Category      [category_id]
Registration (M) ──→ (1) User   [user_id]
Registration (M) ──→ (1) Event  [event_id]
```

## Troubleshooting

### Issue: "SQLSTATE[HY000]: General error"
**Solution:** Create database file:
```bash
touch database/database.sqlite
```

### Issue: Images not displaying
**Solution:** Create storage link:
```bash
php artisan storage:link
```

### Issue: Migration errors
**Solution:** Reset migrations:
```bash
php artisan migrate:fresh --seed
```

### Issue: Port 8000 already in use
**Solution:** Use different port:
```bash
php artisan serve --port=8001
```

### Issue: npm run dev fails
**Solution:** Rebuild npm modules:
```bash
rm -rf node_modules package-lock.json
npm install
npm run dev
```

## Next Steps

1. Customize the UI to match Figma design
2. Add email notifications
3. Implement payment gateway
4. Add event reviews/ratings
5. Create API endpoints
6. Set up automated backups
7. Configure email SMTP settings
8. Add more advanced filtering options

## Support

For issues or questions, please refer to:
- Laravel Documentation: https://laravel.com/docs
- Bootstrap Documentation: https://getbootstrap.com/docs
- Font Awesome: https://fontawesome.com/

---

**Created:** January 18, 2025
**Version:** 1.0.0
