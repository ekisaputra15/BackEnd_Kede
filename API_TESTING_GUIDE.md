# API Testing Guide

## Database Seeded Data Summary

Your database now contains realistic test data:

| Table | Count | Purpose |
|-------|-------|---------|
| Users | 20 | Test users with profiles and addresses |
| Categories | 8 | Product categories |
| Products | 96 | Products across all categories (12 per category) |
| Addresses | 40-80 | Multiple delivery addresses per user |
| Carts | 10 | Shopping carts for 50% of users |
| Cart Items | 20-50 | Items in shopping carts |
| Orders | 59 | Orders from 80% of users (2-5 per user) |
| Order Items | 60-150 | Line items in orders |
| Reviews | 130 | Product reviews with ratings |
| Favorites | 184 | User wishlists |
| Notifications | 228 | User notifications (5-15 per user) |
| Banners | 15 | Promotional banners |

## Getting Started

### 1. Start the Development Server

```bash
php artisan serve
```

The API will be available at: `http://127.0.0.1:8000/api`

### 2. Authentication - Register/Login

All API endpoints require Passport OAuth2 authentication.

#### Register a New User

```bash
curl -X POST http://127.0.0.1:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "08123456789",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

#### Login with Existing User

Get a test user first from database, then login:

```bash
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "example@test.com",
    "password": "password"
  }'
```

Response example:
```json
{
  "success": true,
  "data": {
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "Bearer",
    "expires_in": 3600
  }
}
```

### 3. Using the Access Token

All protected endpoints require the token in Authorization header:

```bash
curl -X GET http://127.0.0.1:8000/api/user/profile \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

## API Endpoints Testing

### Public Endpoints (No Authentication Required)

#### 1. Browse Products
```bash
# List all products with pagination
curl http://127.0.0.1:8000/api/products

# Filter by category
curl http://127.0.0.1:8000/api/products?category_id=019b11e1-0001-0000-0000-000000000000

# Search products
curl http://127.0.0.1:8000/api/products/search?q=laptop

# Get popular products
curl http://127.0.0.1:8000/api/products/popular

# Get products on sale
curl http://127.0.0.1:8000/api/products/deals
```

#### 2. View Categories
```bash
# List all categories
curl http://127.0.0.1:8000/api/categories

# Get products in a category
curl http://127.0.0.1:8000/api/categories/019b11e1-0001-0000-0000-000000000000/products
```

#### 3. View Product Details
```bash
curl http://127.0.0.1:8000/api/products/019b11e1-bd6a-72b5-a893-3e7f95d43c64

# View product reviews
curl http://127.0.0.1:8000/api/products/019b11e1-bd6a-72b5-a893-3e7f95d43c64/reviews
```

#### 4. View Banners
```bash
curl http://127.0.0.1:8000/api/banners
```

### Protected Endpoints (Authentication Required)

#### 1. User Profile Management
```bash
# Get current user profile
curl http://127.0.0.1:8000/api/user/profile \
  -H "Authorization: Bearer YOUR_TOKEN"

# Update profile
curl -X PUT http://127.0.0.1:8000/api/user/profile \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jane Doe",
    "phone": "08987654321"
  }'

# Update password
curl -X POST http://127.0.0.1:8000/api/user/update-password \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "current_password": "password",
    "new_password": "newpassword123",
    "new_password_confirmation": "newpassword123"
  }'
```

#### 2. Address Management
```bash
# List user addresses
curl http://127.0.0.1:8000/api/addresses \
  -H "Authorization: Bearer YOUR_TOKEN"

# Add new address
curl -X POST http://127.0.0.1:8000/api/addresses \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "label": "Home",
    "recipient_name": "John Doe",
    "phone_number": "08123456789",
    "address": "Jl. Merdeka No. 123",
    "city": "Jakarta",
    "province": "DKI Jakarta",
    "postal_code": "12345",
    "latitude": -6.2088,
    "longitude": 106.8456,
    "is_default": true
  }'

# Update address
curl -X PUT http://127.0.0.1:8000/api/addresses/ADDRESS_ID \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{...}'

# Set as default address
curl -X POST http://127.0.0.1:8000/api/addresses/ADDRESS_ID/set-default \
  -H "Authorization: Bearer YOUR_TOKEN"

# Delete address
curl -X DELETE http://127.0.0.1:8000/api/addresses/ADDRESS_ID \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### 3. Shopping Cart
```bash
# Get cart
curl http://127.0.0.1:8000/api/cart \
  -H "Authorization: Bearer YOUR_TOKEN"

# Add item to cart
curl -X POST http://127.0.0.1:8000/api/cart/add \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "product_id": "019b11e1-bd6a-72b5-a893-3e7f95d43c64",
    "quantity": 2
  }'

# Update cart item
curl -X PUT http://127.0.0.1:8000/api/cart/items/CART_ITEM_ID \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "quantity": 3
  }'

# Remove item from cart
curl -X DELETE http://127.0.0.1:8000/api/cart/items/CART_ITEM_ID \
  -H "Authorization: Bearer YOUR_TOKEN"

# Clear cart
curl -X DELETE http://127.0.0.1:8000/api/cart/clear \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### 4. Orders
```bash
# List user orders
curl http://127.0.0.1:8000/api/orders \
  -H "Authorization: Bearer YOUR_TOKEN"

# Get order details
curl http://127.0.0.1:8000/api/orders/ORDER_ID \
  -H "Authorization: Bearer YOUR_TOKEN"

# Create new order
curl -X POST http://127.0.0.1:8000/api/orders \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "address_id": "ADDRESS_ID",
    "payment_method": "COD",
    "notes": "Please wrap the items carefully"
  }'

# Track order
curl http://127.0.0.1:8000/api/orders/ORDER_ID/track \
  -H "Authorization: Bearer YOUR_TOKEN"

# Cancel order
curl -X POST http://127.0.0.1:8000/api/orders/ORDER_ID/cancel \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### 5. Reviews
```bash
# Get product reviews
curl http://127.0.0.1:8000/api/reviews/PRODUCT_ID \
  -H "Authorization: Bearer YOUR_TOKEN"

# Create review
curl -X POST http://127.0.0.1:8000/api/reviews \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "product_id": "PRODUCT_ID",
    "rating": 5,
    "comment": "Great product! Very satisfied with the quality."
  }'

# Update review
curl -X PUT http://127.0.0.1:8000/api/reviews/REVIEW_ID \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "rating": 4,
    "comment": "Good product"
  }'

# Delete review
curl -X DELETE http://127.0.0.1:8000/api/reviews/REVIEW_ID \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### 6. Favorites/Wishlist
```bash
# List favorites
curl http://127.0.0.1:8000/api/favorites \
  -H "Authorization: Bearer YOUR_TOKEN"

# Add to favorites
curl -X POST http://127.0.0.1:8000/api/favorites \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "product_id": "PRODUCT_ID"
  }'

# Remove from favorites
curl -X DELETE http://127.0.0.1:8000/api/favorites/PRODUCT_ID \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### 7. Notifications
```bash
# List notifications
curl http://127.0.0.1:8000/api/notifications \
  -H "Authorization: Bearer YOUR_TOKEN"

# Mark as read
curl -X POST http://127.0.0.1:8000/api/notifications/NOTIFICATION_ID/read \
  -H "Authorization: Bearer YOUR_TOKEN"

# Mark all as read
curl -X POST http://127.0.0.1:8000/api/notifications/mark-all-read \
  -H "Authorization: Bearer YOUR_TOKEN"

# Delete notification
curl -X DELETE http://127.0.0.1:8000/api/notifications/NOTIFICATION_ID \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Quick Test with PHP Artisan Tinker

Get a test user and test the API:

```bash
php artisan tinker

# Get first user
$user = App\Models\User::first();

# Get their orders
$user->orders()->count();

# Get their addresses
$user->addresses()->count();

# Get their cart
$user->cart;

# Get their favorites
$user->favorites()->count();
```

## Response Format

All API responses follow a standard format:

### Success Response
```json
{
  "success": true,
  "message": "Operation successful",
  "data": {
    // response data
  }
}
```

### Paginated Response
```json
{
  "success": true,
  "message": "Data retrieved successfully",
  "data": [
    { "id": "...", "name": "..." },
    { "id": "...", "name": "..." }
  ],
  "pagination": {
    "total": 96,
    "count": 15,
    "per_page": 15,
    "current_page": 1,
    "total_pages": 7,
    "from": 1,
    "to": 15
  }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    "field_name": ["error detail"]
  }
}
```

## Testing with Postman

1. Import the Postman collection from `postman_collection.json`
2. Create a new environment with these variables:
   - `base_url`: `http://127.0.0.1:8000/api`
   - `access_token`: Leave blank initially

3. In the Auth endpoints, get an access token and save it to the `access_token` variable
4. All other endpoints will automatically use this token

## Troubleshooting

### 401 Unauthorized
- Token has expired - re-login to get a new token
- Token format is incorrect - ensure "Bearer" prefix is included
- User not authenticated - verify user exists and credentials are correct

### 403 Forbidden
- User doesn't have permission to access this resource
- Check if user owns the resource (e.g., can only view own orders)

### 404 Not Found
- Resource ID doesn't exist
- Use correct resource IDs from the database

### 422 Unprocessable Entity
- Validation errors in the request
- Check the `errors` field in response for details

### 500 Internal Server Error
- Check Laravel logs: `storage/logs/laravel.log`
- Verify database connection
- Ensure all migrations ran successfully
