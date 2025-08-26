# Laravel E-commerce Project Structure

## Project Overview
A comprehensive Laravel-based E-commerce platform for men's products with multi-role authentication and full CRUD operations.

## Directory Structure

### App Directory
```
app/
├── Actions/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/              # Authentication controllers
│   │   │   ├── ForgotPasswordController.php
│   │   │   ├── LoginController.php
│   │   │   ├── LogoutController.php
│   │   │   ├── RegisterController.php
│   │   │   ├── ResetPasswordController.php
│   │   │   └── VerificationController.php
│   │   ├── Users/             # User-specific controllers
│   │   │   ├── CartController.php
│   │   │   ├── CartItemController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── NewsController.php
│   │   │   ├── OrderController.php
│   │   │   ├── ProductController.php
│   │   │   └── UserController.php
│   │   ├── AboutController.php
│   │   ├── AdminController.php
│   │   ├── ContactController.php
│   │   ├── Controller.php
│   │   ├── HomeController.php
│   │   ├── NewsCommentsController.php
│   │   ├── OwnerController.php
│   │   └── UsermsgController.php
│   ├── Middleware/
│   │   └── IsAdmin.php        # Admin authentication middleware
│   ├── Requests/
│   │   ├── Auth/              # Form request validation
│   │   │   ├── LoginRequest.php
│   │   │   └── RegisterRequest.php
│   │   ├── Component/
│   │   │   ├── CategoryRequest.php
│   │   │   └── ProductRequest.php
│   │   ├── NewsRequest.php
│   │   └── UpdateNewsRequest.php
│   └── Resources/
│       └── UserResource.php   # API resource
├── Mail/
│   └── VerifyEmail.php        # Email verification
├── Models/                    # Eloquent models
│   ├── Cart.php
│   ├── CartItem.php
│   ├── Category.php
│   ├── Message.php
│   ├── News.php
│   ├── NewsComments.php
│   ├── Order.php
│   ├── OrderItem.php
│   ├── OwnerData.php
│   ├── Product.php
│   ├── User.php
│   └── Usermsg.php
├── Notifications/
│   ├── CustomVerifyEmail.php  # Custom email notifications
│   └── VerifyEmail.php
└── Providers/
    └── AppServiceProvider.php
```

### Database Directory
```
database/
├── factories/                 # Model factories
│   ├── CategoryFactory.php
│   ├── OwnerDataFactory.php
│   └── UserFactory.php
├── migrations/               # Database migrations
│   ├── 2025_08_05_055135_create_users_table.php
│   ├── 2025_08_05_055203_create_categories_table.php
│   ├── 2025_08_05_055254_create_products_table.php
│   ├── 2025_08_05_055318_create_carts_table.php
│   ├── 2025_08_05_055339_create_cart_items_table.php
│   ├── 2025_08_05_055358_create_orders_table.php
│   ├── 2025_08_05_055420_create_order_items_table.php
│   ├── 2025_08_05_055437_create_messages_table.php
│   ├── 2025_08_05_055458_create_news_table.php
│   ├── 2025_08_06_112331_create_personal_access_tokens_table.php
│   ├── 2025_08_06_145723_create_cache_table.php
│   ├── 2025_08_09_071640_create_owners_table.php
│   ├── 2025_08_19_154215_create_news_comments_table.php
│   ├── 2025_08_19_192500_create_usermsgs_table.php
│   ├── 2025_08_24_132108_remove_otp_columns_from_users_table.php
│   └── remove_otp_columns_from_users_table.php
└── seeders/                  # Database seeders
    ├── DatabaseSeeder.php
    └── UserSeeder.php
```

### Resources Directory
```
resources/
├── css/
│   └── app.css              # Application styles
├── js/
│   ├── app.js               # Application JavaScript
│   └── bootstrap.js         # Bootstrap JavaScript
└── views/                   # Blade templates
    ├── about.blade.php
    ├── contact.blade.php
    ├── index.blade.php
    ├── admin/               # Admin views
    ├── auth/               # Authentication views
    ├── cart/               # Shopping cart views
    ├── category/           # Category views
    ├── emails/             # Email templates
    ├── errors/             # Error pages
    ├── Layouts/            # Layout templates
    ├── message/            # Message views
    ├── news/               # News/Article views
    ├── order/              # Order views
    ├── partials/           # Partial templates
    ├── product/            # Product views
    └── profile/            # Profile views
```

### Routes Directory
```
routes/
├── api.php                  # API routes
├── auth.php                 # Authentication routes
├── console.php              # Console commands
└── web.php                  # Web routes (main application routes)
```

### Public Directory
```
public/
├── admin css/              # Admin panel styles and assets
├── assets/                 # Public assets (Bootstrap, images, etc.)
├── help-documentation/     # Help documentation
└── index.php              # Application entry point
```

## Configuration Files
- `.env.example` - Environment variables template
- `.gitignore` - Git ignore rules
- `composer.json` - PHP dependencies
- `package.json` - JavaScript dependencies
- `phpunit.xml` - PHPUnit configuration
- `vite.config.js` - Vite configuration

## Setup Instructions

### Prerequisites
- PHP 8.2+
- Composer
- MySQL/MariaDB
- Node.js (for frontend assets)

### Installation
1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env`
4. Generate application key: `php artisan key:generate`
5. Configure database in `.env` file
6. Run migrations: `php artisan migrate --seed`
7. Install npm dependencies: `npm install`
8. Build assets: `npm run build`
9. Start development server: `php artisan serve`

### Database Setup
Configure your database connection in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### User Roles
The system supports 4 roles:
1. **Owner** - Full system access
2. **Admin** - Manage users, orders, messages
3. **Seller** - Create categories, products, news
4. **User** - Browse, shop, contact support

## Features Implemented
- ✅ Complete authentication system with email verification
- ✅ Role-based access control
- ✅ Product and category management
- ✅ Shopping cart and checkout system
- ✅ Order management
- ✅ News/article system
- ✅ Contact/messaging system
- ✅ Admin dashboard
- ✅ Responsive design with Bootstrap

## Security Features
- CSRF protection
- Password hashing
- Email verification
- Role-based middleware
- Input validation
- SQL injection prevention

## Production Deployment
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `php artisan optimize`
4. Configure web server (Apache/Nginx)
5. Set up SSL certificate
6. Configure queue workers if needed

## Support
For issues or questions, refer to:
- Laravel Documentation
- Project README.md
- Authentication system documentation in AUTHENTICATION_SYSTEM_README.md
