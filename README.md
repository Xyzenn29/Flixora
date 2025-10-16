<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## CineVerse - Cinema Ticket Booking App 🎬

A modern, interactive cinema ticket booking web application built with Laravel 12, Tailwind CSS, Blade, and Alpine.js featuring glassmorphism design, neon effects, and comprehensive booking management.

## ✨ Features

### User Features
- 🎫 **Ticket Booking System** with interactive seat selection
- 🎬 **Film Browsing** with trailers, ratings, and reviews
- ⭐ **Review System** with 5-star ratings
- 📱 **QR Code Generation** for e-tickets
- 📥 **PDF E-Ticket Download** with booking details
- 👤 **Profile Management** with photo upload and password change
- 📊 **Personal Dashboard** with booking history

### Admin Features
- 📊 **Analytics Dashboard** with statistics
- 🎬 **Film Management** (CRUD operations)
- 🕐 **Showtime Scheduling** management
- 🎟️ **Ticket Management** with status updates
- 👥 **User Management** and monitoring
- ⭐ **Review Moderation** system

### Design Features
- 🌈 **Glassmorphism UI** with blur effects
- ✨ **Neon Glow Effects** (cyan, pink, purple)
- 🎨 **3D Tilt Animations** on hover
- 📱 **Fully Responsive** design
- 🎭 **Smooth Animations** with AOS library
- ⚡ **Alpine.js** for interactive components

## 🛠️ Tech Stack

- **Backend:** Laravel 12
- **Frontend:** Blade Templates, Tailwind CSS v4, Alpine.js
- **Database:** SQLite (configurable)
- **Authentication:** Laravel Breeze (custom)
- **PDF Generation:** DomPDF
- **QR Codes:** Simple QR Code
- **Animations:** AOS (Animate On Scroll)

## 📦 Installation

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite (or MySQL/PostgreSQL)

### Setup Steps

1. **Install PHP Dependencies**
```bash
composer install
```

2. **Install Node Dependencies**
```bash
npm install
```

3. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Setup**
```bash
php artisan migrate:fresh --seed
```

5. **Build Assets**
```bash
npm run build
# OR for development with hot reload:
npm run dev
```

6. **Start Development Server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 👤 Default Login Credentials

### Admin Account
- **Email:** admin@gmail.com
- **Password:** admin123

### User Account
- **Email:** user@gmail.com
- **Password:** user123

## 📁 Project Structure

```
cinema/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/              # Authentication controllers
│   │   │   ├── HomeController.php # Landing page
│   │   │   ├── UserController.php # User dashboard
│   │   │   ├── AdminController.php# Admin management
│   │   │   ├── TicketController.php# Booking & tickets
│   │   │   └── ReviewController.php# Review system
│   │   ├── Middleware/
│   │   │   ├── IsAdmin.php        # Admin middleware
│   │   │   └── IsUser.php         # User middleware
│   │   └── Requests/
│   └── Models/
│       ├── User.php               # User with roles
│       ├── Film.php               # Film model
│       ├── Showtime.php           # Showtime model
│       ├── Ticket.php             # Ticket model
│       └── Review.php             # Review model
├── database/
│   ├── migrations/                # Database migrations
│   └── seeders/
│       └── DatabaseSeeder.php     # Sample data seeder
├── resources/
│   ├── css/
│   │   └── app.css               # Custom CSS with glassmorphism
│   ├── js/
│   │   └── app.js                # Alpine.js & AOS setup
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php     # Base layout
│       │   └── dashboard.blade.php# Dashboard layout
│       ├── auth/                 # Login/Register views
│       ├── user/                 # User dashboard views
│       ├── admin/                # Admin management views
│       └── welcome.blade.php     # Landing page
└── routes/
    ├── web.php                   # Application routes
    └── auth.php                  # Authentication routes
```

## 🎨 Design System

### Color Palette
- **Primary:** Cyan (#00FFFF)
- **Secondary:** Pink (#FF0055)
- **Accent:** Purple (#8A2BE2)
- **Background:** Dark (#0f0f1b)

### Custom CSS Classes
- `.glass` - Glassmorphism effect
- `.glass-dark` - Dark glass variant
- `.neon-blue` - Blue neon glow
- `.neon-pink` - Pink neon glow
- `.neon-purple` - Purple neon glow
- `.hover-glow` - Glow on hover
- `.tilt` - 3D tilt effect
- `.fade-in` - Fade in animation
- `.pulse-glow` - Pulsing glow animation

## 🔐 Security Features

- Role-based access control (Admin/User)
- Protected routes with middleware
- CSRF protection
- Password hashing with bcrypt
- Rate limiting on authentication

## 📱 Responsive Design

The application is fully responsive with breakpoints:
- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

## 🚀 Deployment

For production deployment:

1. Update `.env` with production settings
2. Set `APP_ENV=production`
3. Set `APP_DEBUG=false`
4. Configure production database
5. Run migrations: `php artisan migrate --force`
6. Build assets: `npm run build`
7. Optimize: `php artisan optimize`

## 📄 License

This project is open-sourced software.

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

## 📧 Contact

For questions or support, please contact the development team.

---

**Built with ❤️ using Laravel & TailwindCSS**

# Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
