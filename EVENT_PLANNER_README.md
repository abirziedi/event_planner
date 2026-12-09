# Event Planner - Project Documentation

## Overview
Event Planner is a comprehensive Laravel application for managing and discovering events. It features two main user roles: Administrators and Regular Users.

## Installation & Setup

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 4. Create Storage Link
```bash
php artisan storage:link
```

### 5. Build Frontend Assets
```bash
npm run dev
```

### 6. Start the Development Server
```bash
php artisan serve
```

## Default Credentials

### Admin Account
- **Email:** admin@eventplanner.com
- **Password:** password

### Test User
- **Email:** test@example.com
- **Password:** (Generated from factory)

## Project Structure

### Models
- **User** - User accounts with roles (admin/user)
- **Event** - Event listings with details
- **Category** - Event categories
- **Registration** - User event registrations (many-to-many pivot)

### Controllers
- **EventController** - Event CRUD and listing
- **RegistrationController** - User registration management
- **CategoryController** - Category CRUD (admin only)
- **AdminController** - Admin dashboard and statistics
- **Auth/AuthController** - Authentication handling

### Routes

#### Public Routes
- `GET /` - Browse all events
- `GET /events/{event}` - View event details
- `GET /login` - Login page
- `GET /register` - Registration page

#### User Routes (Authenticated)
- `GET /my-registrations` - View registered events
- `POST /events/{event}/register` - Register for an event
- `POST /events/{event}/unregister` - Cancel registration

#### Admin Routes (Admin Only)
- `GET /admin/dashboard` - Admin dashboard with statistics
- `GET /admin/events` - Manage events
- `GET /admin/events/create` - Create new event
- `POST /admin/events` - Store new event
- `GET /admin/events/{event}/edit` - Edit event
- `PUT /admin/events/{event}` - Update event
- `DELETE /admin/events/{event}` - Delete event
- `GET /admin/categories` - Manage categories
- `GET /admin/categories/create` - Create category
- `POST /admin/categories` - Store category
- `PUT /admin/categories/{category}` - Update category
- `DELETE /admin/categories/{category}` - Delete category
- `GET /admin/registrations` - View all registrations

## Features

### Event Management
- Create, edit, and delete events
- Set event capacity and track registrations
- Upload event images
- Categorize events
- Archive/deactivate events
- Support for free and paid events

### User Features
- Browse and search events
- Filter events by category
- View event details
- Register for events with available seats
- Cancel registrations
- View personal event registrations
- Pagination support

### Admin Features
- Complete event management (CRUD)
- Category management
- View all user registrations
- Dashboard with statistics
- Monitor event capacity and registrations

## Database Schema

### Users Table
- id
- name
- email (unique)
- password (hashed)
- role (admin/user)
- profile_image (nullable)
- phone (nullable)
- timestamps

### Events Table
- id
- title
- description
- start_date (datetime)
- end_date (datetime)
- place
- price
- is_free (boolean)
- capacity (integer)
- image (nullable)
- category_id (foreign key)
- created_by (foreign key to users)
- is_active (boolean)
- timestamps

### Categories Table
- id
- name (unique)
- timestamps

### Registrations Table
- id
- user_id (foreign key)
- event_id (foreign key)
- unique constraint on (user_id, event_id)
- timestamps

## Business Rules

1. **Capacity Management**
   - Events have a maximum capacity
   - Users cannot register if capacity is reached
   - Capacity is automatically reduced when users register

2. **Registration Constraints**
   - Users must be authenticated to register
   - A user cannot register for the same event twice
   - Users can cancel registrations (optional)

3. **Admin Restrictions**
   - Only admins can create, edit, delete events
   - Only admins can manage categories
   - Only admins can view all registrations

4. **Event Lifecycle**
   - Events can be marked as active or archived
   - Only active events appear in public listings
   - Past events remain in registrations history

## Validation Rules

### Event Creation/Update
- Title: Required, max 255 characters
- Description: Required
- Start Date: Required, datetime format
- End Date: Required, must be after start date
- Place: Required, max 255 characters
- Capacity: Required, minimum 1
- Category: Required, must exist
- Image: Optional, max 2MB, formats: JPEG, PNG, JPG, GIF
- Price: Optional, minimum 0, 2 decimal places

### Category Creation/Update
- Name: Required, max 255 characters, unique

## UI/UX Features

- Responsive Bootstrap 5 design
- Modern gradient styling
- Card-based event display
- Search and filter functionality
- Pagination for large datasets
- Success and error flash messages
- User-friendly error handling
- Sticky sidebar on event details page
- Progress bars for event capacity
- Status badges for event states

## Security Features

- Password hashing (bcrypt)
- CSRF protection
- Role-based access control
- Input validation and sanitization
- Mass assignment protection
- Foreign key constraints

## File Upload

- Event images stored in `storage/app/public/events/`
- Accessible via `storage/` symlink
- Maximum file size: 2MB

## Future Enhancements

- Email notifications for registrations
- Event reviews and ratings
- Ticket generation and QR codes
- Payment gateway integration
- Social media sharing
- Advanced analytics
- Recurring events
- Waitlist functionality
- Event cancellation and refunds

## Troubleshooting

### Migrations Failed
- Ensure `.env` database credentials are correct
- Run `php artisan migrate:fresh` to reset database

### Storage Link Issues
- Run `php artisan storage:link` again
- Check `storage/app/public/` directory exists

### Images Not Showing
- Verify storage symlink is created
- Check file permissions on `storage/` directory

## Support

For issues or questions, please contact: support@eventplanner.com
