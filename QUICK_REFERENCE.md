# Quick Reference Guide

## 🚀 Quick Start Commands

```bash
# 1. Install dependencies
composer install

# 2. Set up environment
cp .env.example .env
php artisan key:generate

# 3. Database setup
php artisan migrate

# 4. Create storage link
php artisan storage:link

# 5. Start development server
php artisan serve
```

API will be available at: **http://localhost:8000/api**

## 🔐 Authentication Flow

### 1. Register User
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "08123456789"
  }'
```

### 2. Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

Response will include `access_token` - save this token.

### 3. Use Token for Authenticated Requests
```bash
curl -X GET http://localhost:8000/api/users/profile \
  -H "Authorization: Bearer {your_access_token}"
```

## 📚 Common API Requests

### Get Products
```bash
# All products
curl http://localhost:8000/api/products

# With filters
curl "http://localhost:8000/api/products?page=1&limit=10&sort=price_asc&minPrice=10000&maxPrice=100000"

# Search
curl "http://localhost:8000/api/products/search?q=laptop"

# Popular
curl http://localhost:8000/api/products/popular

# Deals
curl http://localhost:8000/api/products/deals
```

### Cart Operations
```bash
# Get cart (requires auth)
curl http://localhost:8000/api/cart \
  -H "Authorization: Bearer {token}"

# Add item (requires auth)
curl -X POST http://localhost:8000/api/cart/items \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "product_id": "uuid-here",
    "quantity": 1
  }'

# Update item (requires auth)
curl -X PUT http://localhost:8000/api/cart/items/{id} \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"quantity": 3}'

# Remove item (requires auth)
curl -X DELETE http://localhost:8000/api/cart/items/{id} \
  -H "Authorization: Bearer {token}"

# Clear cart (requires auth)
curl -X DELETE http://localhost:8000/api/cart \
  -H "Authorization: Bearer {token}"
```

### Address Management
```bash
# Get all addresses (requires auth)
curl http://localhost:8000/api/addresses \
  -H "Authorization: Bearer {token}"

# Create address (requires auth)
curl -X POST http://localhost:8000/api/addresses \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "label": "Home",
    "recipient_name": "John Doe",
    "phone": "08123456789",
    "full_address": "Jl. Merdeka No. 123",
    "city": "Jakarta",
    "province": "DKI Jakarta",
    "postal_code": "12345",
    "is_default": true
  }'

# Set default address (requires auth)
curl -X PUT http://localhost:8000/api/addresses/{id}/default \
  -H "Authorization: Bearer {token}"
```

### Order Management
```bash
# Get order history (requires auth)
curl "http://localhost:8000/api/orders?page=1&limit=10" \
  -H "Authorization: Bearer {token}"

# Create order (requires auth)
curl -X POST http://localhost:8000/api/orders \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "address_id": "uuid-here",
    "payment_method": "COD",
    "delivery_fee": 10000
  }'

# Get order detail (requires auth)
curl http://localhost:8000/api/orders/{id} \
  -H "Authorization: Bearer {token}"

# Track order (requires auth)
curl http://localhost:8000/api/orders/{id}/track \
  -H "Authorization: Bearer {token}"

# Cancel order (requires auth)
curl -X PUT http://localhost:8000/api/orders/{id}/cancel \
  -H "Authorization: Bearer {token}"
```

### Favorites
```bash
# Get favorites (requires auth)
curl http://localhost:8000/api/favorites \
  -H "Authorization: Bearer {token}"

# Add to favorites (requires auth)
curl -X POST http://localhost:8000/api/favorites \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"product_id": "uuid-here"}'

# Remove from favorites (requires auth)
curl -X DELETE http://localhost:8000/api/favorites/{product_id} \
  -H "Authorization: Bearer {token}"
```

## 🛠️ Useful Laravel Commands

```bash
# Database
php artisan migrate              # Run all migrations
php artisan migrate:rollback    # Rollback last migration
php artisan migrate:reset       # Reset all migrations
php artisan migrate:fresh       # Reset and re-run
php artisan db:seed            # Seed database

# Cache
php artisan cache:clear        # Clear cache
php artisan config:clear       # Clear config cache
php artisan route:clear        # Clear route cache
php artisan view:clear         # Clear view cache

# Storage
php artisan storage:link       # Create storage symlink
php artisan storage:unlink     # Remove storage symlink

# Tinker
php artisan tinker             # Interactive shell

# Serve
php artisan serve              # Start dev server
php artisan serve --port=8001  # Custom port
```

## 📋 Project Structure Quick Reference

```
app/
├── Http/Controllers/Api/          # 12 API controllers
├── Models/                        # 12 database models
└── Traits/ApiResponse.php         # Response formatting

routes/
├── api.php                        # API routes (60+ endpoints)
└── web.php                        # Web routes

database/
├── migrations/                    # 11 migration files
└── seeders/                       # Database seeders

config/
├── auth.php                       # Auth config (updated for Passport)
└── passport.php                   # Passport config

Documentation/
├── API_DOCUMENTATION.md           # Full API docs
├── SETUP.md                       # Setup guide
├── README_API.md                  # Project overview
├── IMPLEMENTATION_SUMMARY.md      # Summary
├── CHECKLIST.md                   # Implementation checklist
├── POSTMAN_COLLECTION.json        # Postman collection
└── QUICK_REFERENCE.md             # This file
```

## 🔑 Important Environment Variables

```env
# App
APP_NAME=Laravel
APP_ENV=local
APP_DEBUG=true
APP_KEY=                    # Generated by php artisan key:generate

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restapi_kede
DB_USERNAME=root
DB_PASSWORD=

# Mail (optional)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

## 🧪 Testing Endpoints with Postman

1. **Import Collection**
   - Open Postman
   - Click "Import"
   - Select `POSTMAN_COLLECTION.json`

2. **Set Base URL Variable**
   - Click "Edit" on collection
   - Go to "Variables" tab
   - Set `base_url` = `http://localhost:8000/api`

3. **Get Access Token**
   - Go to "Authentication" folder
   - Use "Login" endpoint
   - Copy `access_token` from response

4. **Set Token Variable**
   - Click "Edit" on collection
   - Go to "Variables" tab
   - Set `access_token` = your token from step 3

5. **Test All Endpoints**
   - Now all authenticated endpoints will work!

## 🔗 Endpoint Categories

| Category | Count | Auth | Example |
|----------|-------|------|---------|
| Auth | 6 | No | POST /auth/login |
| Users | 4 | Yes | GET /users/profile |
| Products | 6 | No | GET /products |
| Categories | 3 | No | GET /categories |
| Cart | 5 | Yes | GET /cart |
| Addresses | 6 | Yes | GET /addresses |
| Orders | 5 | Yes | GET /orders |
| Reviews | 4 | Yes | POST /reviews |
| Favorites | 3 | Yes | GET /favorites |
| Banners | 1 | No | GET /banners |
| Notifications | 4 | Yes | GET /notifications |
| Payments | 3 | Yes | POST /payments/process |

## 📞 Status Codes Reference

| Code | Meaning | Example |
|------|---------|---------|
| 200 | OK | GET request successful |
| 201 | Created | Resource created |
| 400 | Bad Request | Invalid parameters |
| 401 | Unauthorized | Missing/invalid token |
| 403 | Forbidden | No permission |
| 404 | Not Found | Resource not found |
| 422 | Validation Error | Input validation failed |
| 500 | Server Error | Internal server error |

## 🔄 Troubleshooting

### Database Connection Error
```bash
# Check database credentials in .env
# Ensure MySQL is running
# Create database: CREATE DATABASE restapi_kede;
```

### Missing Access Token
```bash
# All endpoints with "Yes" in Auth column require:
# Authorization: Bearer {access_token}
# header
```

### Pagination Not Working
```bash
# Use proper query parameters:
# ?page=1&limit=10
# Limit defaults to 10 if not specified
```

### File Upload Issues
```bash
# Ensure storage symlink exists:
php artisan storage:link

# Check file size (max 2MB for images)
# Check image format (jpeg, png, jpg, gif)
```

### Token Expired
```bash
# Get new token using refresh endpoint:
# POST /auth/refresh-token
# with current token in Authorization header
```

## 📖 Documentation Links

| Document | Purpose |
|----------|---------|
| API_DOCUMENTATION.md | Complete API reference |
| SETUP.md | Installation & configuration |
| README_API.md | Project overview |
| IMPLEMENTATION_SUMMARY.md | What was built |
| CHECKLIST.md | Implementation details |
| POSTMAN_COLLECTION.json | Ready-to-test collection |

## 🚀 Deployment Checklist

```bash
# Before deploying to production:
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set environment
APP_ENV=production
APP_DEBUG=false

# Use HTTPS
# Set up proper database backups
# Configure mail service
# Set up monitoring/logging
```

## 💡 Tips & Tricks

1. **Get UUIDs for testing:**
   - Check database directly with: `SELECT id FROM products LIMIT 1;`

2. **Check stored tokens:**
   - Use `php artisan tinker`
   - Then: `App\Models\User::first()->tokens`

3. **Clear all tokens:**
   - `php artisan tinker`
   - `App\Models\User::first()->tokens()->delete()`

4. **Export database:**
   - `mysqldump -u root restapi_kede > backup.sql`

5. **Monitor API:**
   - Check logs at: `storage/logs/laravel.log`

---

**Last Updated:** December 12, 2024
**Version:** 1.0
