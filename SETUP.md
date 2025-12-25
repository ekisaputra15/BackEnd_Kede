# REST API Setup Guide

This is a complete REST API implementation for an e-commerce application built with Laravel 11 and Laravel Passport.

## Project Overview

This API provides complete functionality for an e-commerce platform including:
- User authentication with OAuth2 (Laravel Passport)
- Product and category management
- Shopping cart functionality
- Order management and tracking
- Product reviews and ratings
- User addresses
- Favorites
- Notifications
- Payment processing

## Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL/MariaDB or SQLite
- Node.js 16+ (for npm packages)
- Git

## Quick Start

### 1. Clone or Navigate to Project Directory

```bash
cd d:\restapi-kede
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies (Optional)

```bash
npm install
```

### 4. Environment Configuration

Copy and configure your `.env` file:

```bash
cp .env.example .env
```

Update database credentials in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restapi_kede
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

This will create all necessary tables:
- users
- categories
- products
- addresses
- carts
- cart_items
- orders
- order_items
- reviews
- banners
- favorites
- notifications
- passport tables (oauth_clients, oauth_personal_access_clients, oauth_tokens, etc.)

### 7. Create Storage Symlink (for file uploads)

```bash
php artisan storage:link
```

### 8. Seed Database (Optional)

To populate with sample data:

```bash
php artisan db:seed
```

### 9. Start Development Server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000/api/`

## Project Structure

```
app/
├── Http/
│   └── Controllers/
│       └── Api/
│           ├── AuthController.php         # Authentication
│           ├── UserController.php         # User management
│           ├── CategoryController.php     # Categories
│           ├── ProductController.php      # Products
│           ├── CartController.php         # Cart
│           ├── AddressController.php      # Addresses
│           ├── OrderController.php        # Orders
│           ├── ReviewController.php       # Reviews
│           ├── FavoriteController.php     # Favorites
│           ├── BannerController.php       # Banners
│           ├── NotificationController.php # Notifications
│           └── PaymentController.php      # Payments
├── Models/
│   ├── User.php
│   ├── Category.php
│   ├── Product.php
│   ├── Address.php
│   ├── Cart.php
│   ├── CartItem.php
│   ├── Order.php
│   ├── OrderItem.php
│   ├── Review.php
│   ├── Banner.php
│   ├── Favorite.php
│   └── Notification.php
└── Traits/
    └── ApiResponse.php             # Response formatting trait

config/
├── auth.php                        # Authentication config
├── passport.php                    # Passport OAuth2 config
└── ...

database/
├── migrations/                     # Database migrations
├── seeders/                        # Database seeders
└── factories/                      # Model factories

routes/
├── api.php                         # API routes
├── web.php                         # Web routes
└── console.php                     # Console commands

bootstrap/
└── app.php                         # Application bootstrap

public/
└── index.php                       # Entry point

storage/
├── app/                            # Application storage
├── logs/                           # Application logs
└── ...
```

## API Documentation

Full API documentation is available in [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

### Quick API Examples

**Register a new user:**
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

**Login:**
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

**Get profile (authenticated):**
```bash
curl -X GET http://localhost:8000/api/users/profile \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

## Authentication

The API uses **Laravel Passport** for OAuth2 authentication.

### Getting an Access Token

1. **Register or Login** to get an access token
2. **Include the token** in the `Authorization` header for protected endpoints

```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

### Token Refresh

Tokens expire after 365 days. To refresh:

```bash
curl -X POST http://localhost:8000/api/auth/refresh-token \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

## Database Models

### User
- Stores user account information
- Relationships: addresses, cart, orders, favorites, reviews, notifications

### Product
- Product catalog with pricing and inventory
- Relationships: category, reviews, cart items, order items

### Cart & CartItem
- Shopping cart functionality
- Stores items with quantity and price snapshots

### Order & OrderItem
- Order management with status tracking
- Stores ordered items with product snapshots

### Address
- User delivery addresses
- Supports default address selection

### Review
- Product reviews and ratings (1-5 stars)
- Supports images

### Favorite
- User's favorite products
- Quick access to preferred items

### Notification
- Push notifications for users
- Different types: Order, Promo, System

### Banner
- Marketing banners displayed on home page
- Customizable order and links

### Category
- Product categorization
- Organization of products

## Configuration

### Passport Configuration

Passport is configured in `config/passport.php`. Key settings:

- Token expiry: 365 days
- Refresh token expiry: 30 days
- Client ID and Secret are auto-generated

### Authentication Guards

API uses `api` guard with Passport driver:

```php
'guards' => [
    'api' => [
        'driver' => 'passport',
        'provider' => 'users',
    ],
]
```

## Error Handling

All errors follow a standard format:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field": ["Validation error message"]
  }
}
```

## Common Issues & Solutions

### Database Connection Error
- Verify MySQL/MariaDB is running
- Check `.env` database credentials
- Ensure database exists

### Migration Error
```bash
# Reset migrations (careful - deletes all data)
php artisan migrate:reset

# Re-run migrations
php artisan migrate
```

### Passport Issues
```bash
# If you need to re-generate Passport files
php artisan vendor:publish --provider="Laravel\Passport\PassportServiceProvider"

# Generate new encryption keys
php artisan passport:keys
```

### Storage Link Issues
```bash
# Remove and recreate storage link
php artisan storage:link
```

## Testing the API

### Using Postman
1. Import the API endpoints from documentation
2. Get access token from login endpoint
3. Set `Authorization: Bearer {token}` header
4. Test endpoints

### Using cURL
See examples in [API_DOCUMENTATION.md](API_DOCUMENTATION.md#testing)

## Deployment

For production deployment:

1. **Set environment to production:**
   ```
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Optimize autoloader:**
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

3. **Cache configuration:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   ```

4. **Set proper permissions:**
   ```bash
   chmod -R 775 storage
   chmod -R 775 bootstrap/cache
   ```

5. **Use HTTPS** for all API endpoints

6. **Set up proper database backups**

## Development Commands

```bash
# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Refresh database
php artisan migrate:fresh

# Seed database
php artisan db:seed

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Generate application key
php artisan key:generate

# Make Tinker shell
php artisan tinker
```

## File Uploads

Uploaded files are stored in:
- `storage/app/public/profile-images/` - User profile images
- `storage/app/public/review-images/` - Product review images

Access via: `http://localhost:8000/storage/filename`

## Performance Tips

1. **Database Indexing** - All foreign keys are indexed
2. **Pagination** - Use pagination for large datasets
3. **Eager Loading** - Models use eager loading for relationships
4. **Caching** - Implement Redis for cache layer
5. **Rate Limiting** - Consider adding rate limiting middleware

## Security Considerations

1. ✅ Passwords hashed with bcrypt
2. ✅ CSRF protection on web routes
3. ✅ SQL injection prevention with parameterized queries
4. ✅ OAuth2 authentication for API
5. ⚠️ Implement rate limiting in production
6. ⚠️ Use HTTPS in production
7. ⚠️ Validate all user inputs
8. ⚠️ Keep dependencies updated

## Support & Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Passport](https://laravel.com/docs/passport)
- [API Documentation](API_DOCUMENTATION.md)

## Next Steps

1. Create admin panel for managing products, categories, and orders
2. Implement payment gateway integration
3. Add notification system with WebSockets
4. Create mobile app consuming this API
5. Implement analytics and reporting
6. Add promotional codes and discounts
7. Implement inventory management
8. Add vendor/seller functionality

---

**Last Updated:** December 12, 2024
**API Version:** 1.0
