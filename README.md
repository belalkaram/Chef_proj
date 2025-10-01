# Chef Recipes - Laravel MVC Application

A modern recipe management system built with Laravel, featuring pure MVC architecture, beautiful UI, and dual system support (Web + API).

## Features

### Core Features
- Recipe Management: Full CRUD operations for recipes with images
- Favorites System: Device-based favorites using cookies
- Admin Dashboard: Complete admin panel with user management
- User Authentication: Registration, login, profile management
- Newsletter: Email subscription system
- Notifications: System notifications for admin
- Responsive Design: Modern UI with Tailwind CSS and glass morphism
- Image Handling: Recipe images stored as base64 data

### Architecture Features
- Pure MVC: Traditional Laravel MVC pattern with server-side rendering
- Dual System: Web routes (Blade) + API routes (JSON) for flexibility
- Role-Based Access: Admin and user roles with middleware protection
- Modern UI: Glass morphism design with Tailwind CSS
- Service Layer: Clean architecture with service and repository patterns

## Tech Stack

- Backend: Laravel 11+ with PHP 8.2+
- Database: MySQL (SQLite supported)
- Frontend: Blade templates with Tailwind CSS
- Icons: Font Awesome 6.4+
- Architecture: MVC with Service and Repository patterns
- Authentication: Laravel's built-in authentication system

## Quick Setup

### Option 1: Automated Setup (Recommended)
```bash
# 1. Clone the repository
git clone <repository-url>
cd Chef_proj

# 2. Install dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Configure database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chef_recipes
DB_USERNAME=your_username
DB_PASSWORD=your_password

# 5. Run automated database setup
php setup_database.php

# 6. Start the server
php artisan serve
```

### Option 2: Manual Setup
```bash
# Follow steps 1-4 above, then:
php artisan migrate
php artisan db:seed
php artisan serve
```

## Default Credentials

### Admin Account
- Email: admin@recipevault.com
- Password: password

### Test User Account
- Register a new account or use the admin account

## Database Schema

### Core Tables
- users: User authentication with role support (admin/user)
- recipes: Recipe data with JSON fields for ingredients/steps/tags
- favorites: Device-based favorites system
- newsletters: Email subscription management
- Notifications: Admin notification system

### Laravel System Tables
- sessions: Session management
- password_reset_tokens: Password reset functionality
- cache: Application caching
- jobs: Queue system
- failed_jobs: Failed job tracking

## Route Structure

### Web Routes (Blade Templates)
```
/                    → Recipe index page
/recipes/{id}        → Recipe details page
/user/dashboard      → User dashboard
/user/favorites      → User favorites
/user/activity       → User activity
/admin/*            → Admin panel routes
/login              → User login
/register           → User registration
```

### API Routes (JSON Responses)
```
GET    /api/recipes           → Get all recipes
GET    /api/recipes/{id}      → Get single recipe
POST   /api/recipes           → Create recipe
PUT    /api/recipes/{id}      → Update recipe
DELETE /api/recipes/{id}      → Delete recipe
GET    /api/user/dashboard    → User dashboard data
GET    /api/user/favorites    → User favorites data
GET    /api/user/activity     → User activity data
```

## Architecture

### MVC Pattern
```
User Request → Route → Controller → Service → Model → Database
                ↓
            Blade View ← Data ← Controller
```

### Dual System Benefits
- Web Routes: Perfect for SEO, server-side rendering, traditional browsers
- API Routes: Perfect for mobile apps, React/Vue SPAs, external integrations
- Same Backend: One Laravel application serves both web and API clients

## Project Structure

```
Chef_proj/
├── app/
│   ├── Http/Controllers/          # Web controllers (MVC)
│   ├── Http/Controllers/Api/      # API controllers (JSON)
│   ├── Services/                  # Business logic layer
│   ├── Repositories/             # Data access layer
│   └── Models/                   # Eloquent models
├── resources/views/              # Blade templates
├── routes/
│   ├── web.php                   # Web routes (Blade)
│   └── api.php                   # API routes (JSON)
├── database/migrations/          # Database migrations
├── create_tables.sql            # Complete database setup
└── setup_database.php          # Automated setup script
```

## UI Features

- Glass Morphism Design: Modern translucent UI elements
- Responsive Layout: Works on desktop, tablet, and mobile
- Dark/Light Themes: Automatic theme adaptation
- Smooth Animations: CSS transitions and hover effects
- Font Awesome Icons: Beautiful iconography throughout

## Development

### Adding New Features
1. Create controller in `app/Http/Controllers/`
2. Add routes in `routes/web.php`
3. Create Blade templates in `resources/views/`
4. Add business logic in `app/Services/`

### API Development
1. Create API controller in `app/Http/Controllers/Api/`
2. Add routes in `routes/api.php`
3. Return JSON responses with consistent format

### Database Changes
1. Create migration: `php artisan make:migration`
2. Update `create_tables.sql` for fresh installs
3. Run migration: `php artisan migrate`

## Deployment

### Production Setup
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Configure production database
4. Run `composer install --optimize-autoloader --no-dev`
5. Run `php artisan config:cache`
6. Run `php artisan route:cache`
7. Run `php artisan view:cache`

### Server Requirements
- PHP 8.2+
- MySQL 5.7+ or MariaDB 10.3+
- Composer
- Web server (Apache/Nginx)

## Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/amazing-feature`
3. Make your changes following Laravel conventions
4. Test your changes thoroughly
5. Submit a pull request

## License

This project is open-sourced software licensed under the MIT license.

## Support

If you encounter any issues:

1. Check the Laravel documentation
2. Verify your environment setup
3. Check database connectivity
4. Review error logs in `storage/logs/`

## Future Enhancements

- Recipe rating system
- User recipe collections
- Social sharing features
- Advanced search and filtering
- Recipe import/export
- Multi-language support
- Mobile app using API routes
