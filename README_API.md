# REST API - E-Commerce Platform

A comprehensive REST API for an e-commerce platform built with **Laravel 11** and **Laravel Passport**.

## 🚀 Features

### Authentication & Security
- ✅ OAuth2 authentication with Laravel Passport
- ✅ JWT token-based API security
- ✅ User registration and login
- ✅ Password reset functionality
- ✅ Token refresh mechanism
- ✅ Password hashing with bcrypt

### User Management
- ✅ User profiles with image upload
- ✅ Address management (multiple addresses)
- ✅ Default address selection
- ✅ Profile updates
- ✅ Password change

### Product Catalog
- ✅ Product listing with pagination
- ✅ Product search and filtering
- ✅ Category management
- ✅ Price range filtering
- ✅ Product sorting (price, popularity, newest)
- ✅ Discount pricing
- ✅ Stock management
- ✅ Rating and review system

### Shopping Cart
- ✅ Add/remove items
- ✅ Update quantities
- ✅ Real-time cart total calculation
- ✅ Cart persistence

### Order Management
- ✅ Create orders from cart
- ✅ Order history with filters
- ✅ Order tracking
- ✅ Order cancellation
- ✅ Multiple payment methods (COD, Bank Transfer, E-wallet)
- ✅ Order status tracking

### Reviews & Ratings
- ✅ Product reviews with ratings (1-5)
- ✅ Review images
- ✅ Automatic product rating calculation
- ✅ Review management

### Additional Features
- ✅ Favorites/Wishlist
- ✅ Promotional banners
- ✅ Notifications system
- ✅ Payment processing (stub)
- ✅ Standard API response format
- ✅ Comprehensive error handling
- ✅ Full API documentation

## 📋 Prerequisites

- PHP 8.2+
- Composer
- MySQL/MariaDB 5.7+ or SQLite
- Node.js 16+ (optional)

## 🔧 Installation

### 1. Clone/Navigate to Project
```bash
cd d:\restapi-kede
```

### 2. Install Dependencies
```bash
composer install
npm install  # optional
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database
Edit `.env` with your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=restapi_kede
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Create Storage Symlink
```bash
php artisan storage:link
```

### 7. Start Server
```bash
php artisan serve
```

API available at: `http://localhost:8000/api/`

## 📚 Documentation

- **[Complete API Documentation](API_DOCUMENTATION.md)** - Detailed endpoint documentation
- **[Setup Guide](SETUP.md)** - Detailed setup and configuration instructions
- **[Postman Collection](POSTMAN_COLLECTION.json)** - Import into Postman for testing

## 🏗️ Project Structure

```
app/
├── Http/Controllers/Api/
│   ├── AuthController.php
│   ├── UserController.php
│   ├── ProductController.php
│   ├── CategoryController.php
│   ├── CartController.php
│   ├── AddressController.php
│   ├── OrderController.php
│   ├── ReviewController.php
│   ├── FavoriteController.php
│   ├── BannerController.php
│   ├── NotificationController.php
│   └── PaymentController.php
├── Models/
│   ├── User.php
│   ├── Product.php
│   ├── Category.php
│   ├── Cart.php
│   ├── Order.php
│   ├── Review.php
│   ├── Favorite.php
│   └── ... (more models)
└── Traits/
    └── ApiResponse.php

routes/
├── api.php      # API routes
└── web.php      # Web routes

database/
├── migrations/  # Database migrations
└── seeders/     # Database seeders
```

## 🔑 Quick Start

### Register & Login
```bash
# Register
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Get Profile
```bash
curl -X GET http://localhost:8000/api/users/profile \
  -H "Authorization: Bearer {access_token}"
```

## 🗄️ Database Models

- **User** - User accounts
- **Product** - Product catalog
- **Category** - Product categories
- **Cart** - Shopping cart
- **CartItem** - Items in cart
- **Order** - Customer orders
- **OrderItem** - Items in orders
- **Address** - User delivery addresses
- **Review** - Product reviews
- **Favorite** - User favorite products
- **Banner** - Promotional banners
- **Notification** - User notifications

## 🔐 Authentication

Uses **Laravel Passport** for OAuth2 authentication:

```
Authorization: Bearer {access_token}
```

All protected endpoints require a valid access token.

## 📊 API Response Format

### Success Response
```json
{
  "success": true,
  "message": "Success message",
  "data": {}
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    "field": ["error message"]
  }
}
```

## 📝 API Endpoints Summary

### Authentication
- `POST /auth/register` - Register user
- `POST /auth/login` - Login
- `POST /auth/logout` - Logout
- `POST /auth/refresh-token` - Refresh token

### Users
- `GET /users/profile` - Get profile
- `PUT /users/profile` - Update profile
- `PUT /users/password` - Change password

### Products
- `GET /products` - Get all products
- `GET /products/{id}` - Get product detail
- `GET /products/search` - Search products
- `GET /products/popular` - Popular products
- `GET /products/deals` - Discounted products

### Cart
- `GET /cart` - Get cart
- `POST /cart/items` - Add item
- `PUT /cart/items/{id}` - Update item
- `DELETE /cart/items/{id}` - Remove item
- `DELETE /cart` - Clear cart

### Orders
- `GET /orders` - Order history
- `POST /orders` - Create order
- `GET /orders/{id}` - Get order detail
- `PUT /orders/{id}/cancel` - Cancel order

### And more... (see [API_DOCUMENTATION.md](API_DOCUMENTATION.md))

## 🧪 Testing

1. **Using Postman**: Import `POSTMAN_COLLECTION.json`
2. **Using cURL**: See examples in [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
3. **Set `access_token` variable** after login

## 🚀 Deployment

```bash
# Optimize for production
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache

# Set environment
APP_ENV=production
APP_DEBUG=false
```

## 📖 Technologies Used

- **Laravel 11** - Web framework
- **Laravel Passport** - OAuth2 authentication
- **MySQL/Eloquent ORM** - Database
- **UUID** - Primary keys
- **File Storage** - Image uploads

## 📝 License

MIT License

## 👨‍💻 Author

Generated: December 12, 2024

## 🤝 Support

For detailed documentation, refer to:
- [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
- [SETUP.md](SETUP.md)
- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Passport Documentation](https://laravel.com/docs/passport)
