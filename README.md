# Luna Shop - Laravel E-commerce Platform

![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

Luna Shop is a modern, feature-rich e-commerce platform built with Laravel. It provides a comprehensive solution for online retail businesses with advanced product management, order processing, and user authentication.

## 🚀 Features

### 🛍️ Core E-commerce Features
- **Product Management**: Complete product catalog with categories, attributes, and variations
- **Shopping Cart**: Advanced cart functionality with session persistence
- **Order Management**: Full order processing workflow with detailed tracking
- **User Authentication**: Secure user registration, login, and profile management
- **Category System**: Hierarchical product categorization with attributes
-  **Roles and privileges**: Admin access to each designed staff members for a certain endpoint (Products, users, orders)

### 🎯 Advanced Features
- **Product Variations**: Handle different product sizes, colors, and other attributes
- **File Upload System**: Secure file handling for product images and documents
- **Unit Management**: Support for different measurement units
- **Attribute System**: Flexible product attributes and values
- **Responsive Design**: Mobile-friendly interface

## 🛠️ Technology Stack

- **Backend**: Laravel 10.x
- **Frontend**: Blade Templates with Vite
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel Sanctum
- **File Processing**: Laravel Storage
- **Testing**: PHPUnit & Pest
- **Package Manager**: Composer

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- Node.js & NPM
- MySQL 8.0+ or PostgreSQL 13+
- Web server (Apache/Nginx)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/JerbiMA/Luna-Shop.git
cd Luna-Shop
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Configuration
Edit your `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=luna_shop
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Database Migration
```bash
# Run migrations
php artisan migrate

# Seed the database (optional)
php artisan db:seed
```

### 6. Storage Setup
```bash
# Create storage link
php artisan storage:link
```

### 7. Build Assets
```bash
# Build frontend assets
npm run build

# Or for development
npm run dev
```

### 8. Start the Application
```bash
# Start the development server
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## 📁 Project Structure

```
Luna-Shop/
├── app/
│   ├── Console/           # Artisan commands
│   ├── Exceptions/        # Exception handlers
│   ├── Http/
│   │   ├── Controllers/   # Application controllers
│   │   └── Middleware/    # HTTP middleware
│   ├── Models/            # Eloquent models
│   └── Providers/         # Service providers
├── database/
│   ├── factories/         # Model factories
│   ├── migrations/        # Database migrations
│   └── seeders/          # Database seeders
├── public/               # Public assets
├── resources/
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   └── views/            # Blade templates
└── routes/               # Route definitions
```

## 🗃️ Database Schema

### Core Models
- **User**: Customer and admin user management
- **Produit**: Product catalog management
- **Categorie**: Product categorization
- **Commande**: Order processing
- **Details_commandes**: Order line items
- **Attribut**: Product attributes (color, size, etc.)
- **Variation**: Product variations and inventory
- **Upload**: File upload management

## 🎨 Frontend

The application uses:
- **Blade Templates** for server-side rendering
- **Vite** for modern asset compilation
- **SCSS** for enhanced styling
- **Responsive Design** for mobile compatibility

## 🧪 Testing

```bash
# Run PHPUnit tests
php artisan test

# Run Pest tests
./vendor/bin/pest

# Run with coverage
php artisan test --coverage
```

## 🔧 Configuration

### Cart Configuration
The application includes custom cart configuration in `config/cart.php` for managing shopping cart functionality.

### Permissions
Role-based permissions are configured in `config/permission.php` for access control.

## 🚀 Deployment

### Production Setup
1. Set `APP_ENV=production` in your `.env` file
2. Set `APP_DEBUG=false`
3. Configure your web server to point to the `public` directory
4. Set proper file permissions
5. Configure SSL certificate
6. Set up database backups
7. Configure caching and session drivers

### Optimization Commands
```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

## 📝 API Documentation

The application includes API endpoints for:
- Product management
- User authentication
- Order processing
- Category management

API routes are defined in `routes/api.php`.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

If you encounter any issues or have questions:
- Create an issue in the GitHub repository
- Check the Laravel documentation at [laravel.com](https://laravel.com/docs)
- Review the troubleshooting section below

## 🔍 Troubleshooting

### Common Issues

**Database Connection Error**
- Verify database credentials in `.env`
- Ensure database server is running
- Check if database exists

**Permission Errors**
- Set proper file permissions: `chmod -R 755 storage bootstrap/cache`
- Ensure web server has write access to storage directories

**Asset Compilation Issues**
- Clear npm cache: `npm cache clean --force`
- Remove node_modules and reinstall: `rm -rf node_modules && npm install`

## 🙏 Acknowledgments

- Laravel Framework Team
- Open source contributors
- Community feedback and support

---

Built with ❤️ using Laravel
