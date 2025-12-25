# REST API Documentation

Complete REST API implementation for an e-commerce application using Laravel and Laravel Passport for OAuth2 authentication.

## Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- MySQL/MariaDB or SQLite
- Node.js (for frontend integration)

### Installation Steps

1. **Install Dependencies**
```bash
composer install
npm install
```

2. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configure Database**
Update `.env` file with your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=your_password
```

4. **Run Migrations**
```bash
php artisan migrate
```

5. **Install Passport**
Passport has already been installed. To generate encryption keys:
```bash
php artisan passport:keys
```

6. **Start Development Server**
```bash
php artisan serve
```

The API will be available at `http://localhost:8000/api/`

## Authentication

The API uses **Laravel Passport** for OAuth2 authentication. All protected endpoints require:

```
Authorization: Bearer {access_token}
```

### Token Types
- `access_token`: Used to authenticate API requests (expires in 365 days)
- `refresh_token`: Used to obtain a new access token

### How to Obtain Tokens

1. **Register a New User**
```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "08123456789"
}
```

Response:
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": "uuid",
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "08123456789",
      "profile_image": null,
      "created_at": "2024-12-12T10:00:00Z",
      "updated_at": "2024-12-12T10:00:00Z"
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "Bearer"
  }
}
```

2. **Login**
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

3. **Refresh Token**
```http
POST /api/auth/refresh-token
Authorization: Bearer {access_token}
```

## API Endpoints

### Authentication

#### Register User
```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "string",
  "email": "string (unique)",
  "password": "string (min: 8)",
  "password_confirmation": "string",
  "phone": "string (optional)"
}
```

#### Login
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "string",
  "password": "string"
}
```

#### Logout
```http
POST /api/auth/logout
Authorization: Bearer {access_token}
```

#### Refresh Token
```http
POST /api/auth/refresh-token
Authorization: Bearer {access_token}
```

#### Forgot Password
```http
POST /api/auth/forgot-password
Content-Type: application/json

{
  "email": "string"
}
```

#### Reset Password
```http
POST /api/auth/reset-password
Content-Type: application/json

{
  "token": "string",
  "email": "string",
  "password": "string (min: 8)",
  "password_confirmation": "string"
}
```

### Users

#### Get Profile
```http
GET /api/users/profile
Authorization: Bearer {access_token}
```

#### Update Profile
```http
PUT /api/users/profile
Authorization: Bearer {access_token}
Content-Type: application/json

{
  "name": "string (optional)",
  "phone": "string (optional)"
}
```

#### Update Password
```http
PUT /api/users/password
Authorization: Bearer {access_token}
Content-Type: application/json

{
  "current_password": "string",
  "password": "string (min: 8)",
  "password_confirmation": "string"
}
```

#### Upload Profile Image
```http
POST /api/users/profile-image
Authorization: Bearer {access_token}
Content-Type: multipart/form-data

image: <file> (max: 2MB, formats: jpeg, png, jpg, gif)
```

### Categories

#### Get All Categories
```http
GET /api/categories
```

#### Get Category by ID
```http
GET /api/categories/{id}
```

#### Get Products by Category
```http
GET /api/categories/{id}/products
```

### Products

#### Get All Products
```http
GET /api/products
Query Parameters:
  - page=1
  - limit=10
  - sort=newest|price_asc|price_desc|popular
  - minPrice=0
  - maxPrice=100000
  - category={categoryId}
  - search={keyword}
```

#### Get Product Detail
```http
GET /api/products/{id}
```

#### Search Products
```http
GET /api/products/search?q=keyword&limit=10&page=1
```

#### Get Popular Products
```http
GET /api/products/popular
```

#### Get Products with Discount
```http
GET /api/products/deals
```

### Cart

#### Get User's Cart
```http
GET /api/cart
Authorization: Bearer {access_token}
```

Response:
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "user_id": "uuid",
    "total_amount": "0.00",
    "updated_at": "2024-12-12T10:00:00Z",
    "items": [
      {
        "id": "uuid",
        "cart_id": "uuid",
        "product_id": "uuid",
        "quantity": 2,
        "price": "50000.00",
        "subtotal": "100000.00",
        "product": { /* product data */ }
      }
    ]
  }
}
```

#### Add Item to Cart
```http
POST /api/cart/items
Authorization: Bearer {access_token}
Content-Type: application/json

{
  "product_id": "uuid",
  "quantity": 1
}
```

#### Update Cart Item Quantity
```http
PUT /api/cart/items/{id}
Authorization: Bearer {access_token}
Content-Type: application/json

{
  "quantity": 3
}
```

#### Remove Item from Cart
```http
DELETE /api/cart/items/{id}
Authorization: Bearer {access_token}
```

#### Clear Cart
```http
DELETE /api/cart
Authorization: Bearer {access_token}
```

### Addresses

#### Get All Addresses
```http
GET /api/addresses
Authorization: Bearer {access_token}
```

#### Get Address by ID
```http
GET /api/addresses/{id}
Authorization: Bearer {access_token}
```

#### Create Address
```http
POST /api/addresses
Authorization: Bearer {access_token}
Content-Type: application/json

{
  "label": "Home",
  "recipient_name": "John Doe",
  "phone": "08123456789",
  "full_address": "Jl. Merdeka No. 123",
  "city": "Jakarta",
  "province": "DKI Jakarta",
  "postal_code": "12345",
  "latitude": -6.2088,
  "longitude": 106.8456,
  "is_default": false
}
```

#### Update Address
```http
PUT /api/addresses/{id}
Authorization: Bearer {access_token}
Content-Type: application/json

{
  "label": "Office",
  "phone": "08987654321"
}
```

#### Delete Address
```http
DELETE /api/addresses/{id}
Authorization: Bearer {access_token}
```

#### Set Default Address
```http
PUT /api/addresses/{id}/default
Authorization: Bearer {access_token}
```

### Orders

#### Get Order History
```http
GET /api/orders
Authorization: Bearer {access_token}
Query Parameters:
  - page=1
  - limit=10
  - status=pending|processing|shipped|delivered|cancelled
  - startDate=2024-01-01
  - endDate=2024-12-31
```

#### Get Order Detail
```http
GET /api/orders/{id}
Authorization: Bearer {access_token}
```

#### Create Order (Checkout)
```http
POST /api/orders
Authorization: Bearer {access_token}
Content-Type: application/json

{
  "address_id": "uuid",
  "payment_method": "COD|Bank Transfer|E-wallet",
  "delivery_fee": 10000,
  "discount": 0
}
```

#### Cancel Order
```http
PUT /api/orders/{id}/cancel
Authorization: Bearer {access_token}
```

#### Track Order
```http
GET /api/orders/{id}/track
Authorization: Bearer {access_token}
```

### Reviews

#### Get Product Reviews
```http
GET /api/products/{productId}/reviews
Query Parameters:
  - page=1
  - limit=10
```

#### Create Review
```http
POST /api/orders/{orderId}/reviews
Authorization: Bearer {access_token}
Content-Type: multipart/form-data

product_id: uuid
rating: 1-5
comment: string (optional)
images[]: <file> (optional, max 2MB each)
```

#### Update Review
```http
PUT /api/reviews/{id}
Authorization: Bearer {access_token}
Content-Type: multipart/form-data

rating: 1-5 (optional)
comment: string (optional)
images[]: <file> (optional)
```

#### Delete Review
```http
DELETE /api/reviews/{id}
Authorization: Bearer {access_token}
```

### Favorites

#### Get Favorite Products
```http
GET /api/favorites
Authorization: Bearer {access_token}
Query Parameters:
  - page=1
  - limit=10
```

#### Add to Favorites
```http
POST /api/favorites
Authorization: Bearer {access_token}
Content-Type: application/json

{
  "product_id": "uuid"
}
```

#### Remove from Favorites
```http
DELETE /api/favorites/{productId}
Authorization: Bearer {access_token}
```

### Banners

#### Get Active Banners
```http
GET /api/banners
```

### Notifications

#### Get Notifications
```http
GET /api/notifications
Authorization: Bearer {access_token}
Query Parameters:
  - page=1
  - limit=10
```

#### Mark as Read
```http
PUT /api/notifications/{id}/read
Authorization: Bearer {access_token}
```

#### Mark All as Read
```http
PUT /api/notifications/read-all
Authorization: Bearer {access_token}
```

#### Delete Notification
```http
DELETE /api/notifications/{id}
Authorization: Bearer {access_token}
```

### Payments

#### Process Payment
```http
POST /api/payments/process
Authorization: Bearer {access_token}
Content-Type: application/json

{
  "order_id": "uuid",
  "payment_method": "COD|Bank Transfer|E-wallet",
  "payment_gateway_response": {} (optional)
}
```

#### Check Payment Status
```http
GET /api/payments/{id}/status
Authorization: Bearer {access_token}
```

#### Payment Webhook
```http
POST /api/payments/webhook
Content-Type: application/json

{
  "payment_id": "string",
  "order_id": "uuid",
  "status": "completed|failed|pending"
}
```

## Response Format

### Success Response
```json
{
  "success": true,
  "message": "Success message",
  "data": { }
}
```

### Success Response with Pagination
```json
{
  "success": true,
  "data": [],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 100,
    "totalPages": 10
  }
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

## HTTP Status Codes

- `200 OK` - Request successful
- `201 Created` - Resource created successfully
- `400 Bad Request` - Invalid request parameters
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Permission denied
- `404 Not Found` - Resource not found
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

## Database Schema

### Users Table
- `id` (UUID) - Primary key
- `name` (string)
- `email` (string) - Unique
- `password` (string) - Hashed
- `phone` (string) - Nullable
- `profile_image` (string) - Nullable
- `email_verified_at` (timestamp) - Nullable
- `remember_token` (string) - Nullable
- `created_at` (timestamp)
- `updated_at` (timestamp)

### Categories Table
- `id` (UUID) - Primary key
- `name` (string) - Unique
- `description` (text) - Nullable
- `image` (string) - Nullable
- `is_active` (boolean)
- `created_at` (timestamp)

### Products Table
- `id` (UUID) - Primary key
- `category_id` (UUID) - Foreign key
- `name` (string)
- `description` (text)
- `price` (decimal)
- `discount_price` (decimal) - Nullable
- `unit` (string)
- `stock` (integer)
- `images` (JSON array)
- `is_available` (boolean)
- `rating` (decimal)
- `review_count` (integer)
- `created_at` (timestamp)
- `updated_at` (timestamp)

### Addresses Table
- `id` (UUID) - Primary key
- `user_id` (UUID) - Foreign key
- `label` (string)
- `recipient_name` (string)
- `phone` (string)
- `full_address` (text)
- `city` (string)
- `province` (string)
- `postal_code` (string)
- `latitude` (decimal) - Nullable
- `longitude` (decimal) - Nullable
- `is_default` (boolean)
- `created_at` (timestamp)

### Carts Table
- `id` (UUID) - Primary key
- `user_id` (UUID) - Foreign key (unique)
- `total_amount` (decimal)
- `updated_at` (timestamp)

### Cart Items Table
- `id` (UUID) - Primary key
- `cart_id` (UUID) - Foreign key
- `product_id` (UUID) - Foreign key
- `quantity` (integer)
- `price` (decimal)
- `subtotal` (decimal)
- `created_at` (timestamp)
- `updated_at` (timestamp)

### Orders Table
- `id` (UUID) - Primary key
- `user_id` (UUID) - Foreign key
- `order_number` (string) - Unique
- `address_id` (UUID) - Foreign key
- `subtotal` (decimal)
- `delivery_fee` (decimal)
- `discount` (decimal)
- `total_amount` (decimal)
- `payment_method` (string)
- `payment_status` (string) - pending, paid, failed
- `order_status` (string) - pending, processing, shipped, delivered, cancelled
- `notes` (text) - Nullable
- `created_at` (timestamp)
- `updated_at` (timestamp)

### Order Items Table
- `id` (UUID) - Primary key
- `order_id` (UUID) - Foreign key
- `product_id` (UUID) - Foreign key
- `product_name` (string)
- `quantity` (integer)
- `price` (decimal)
- `subtotal` (decimal)

### Reviews Table
- `id` (UUID) - Primary key
- `product_id` (UUID) - Foreign key
- `user_id` (UUID) - Foreign key
- `order_id` (UUID) - Foreign key
- `rating` (integer) - 1-5
- `comment` (text) - Nullable
- `images` (JSON array) - Nullable
- `created_at` (timestamp)

### Banners Table
- `id` (UUID) - Primary key
- `title` (string)
- `image` (string)
- `link` (string) - Nullable
- `is_active` (boolean)
- `order` (integer)
- `created_at` (timestamp)

### Favorites Table
- `id` (UUID) - Primary key
- `user_id` (UUID) - Foreign key
- `product_id` (UUID) - Foreign key
- `created_at` (timestamp)
- Unique constraint: (user_id, product_id)

### Notifications Table
- `id` (UUID) - Primary key
- `user_id` (UUID) - Foreign key
- `title` (string)
- `message` (text)
- `type` (string) - Order, Promo, System
- `is_read` (boolean)
- `created_at` (timestamp)

## Error Handling

All errors follow this format:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Validation error message"]
  }
}
```

## Testing

Use tools like Postman or cURL to test API endpoints:

```bash
# Register user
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

# Get profile (with token)
curl -X GET http://localhost:8000/api/users/profile \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

## Best Practices

1. **Security**
   - Always use HTTPS in production
   - Store tokens securely on client side
   - Implement rate limiting
   - Validate all input data

2. **Performance**
   - Use pagination for large datasets
   - Cache frequently accessed data
   - Implement database indexing
   - Use eager loading for relationships

3. **Monitoring**
   - Log all API requests
   - Monitor error rates
   - Track performance metrics
   - Implement health checks

## Support

For issues or questions, please contact the development team or create an issue in the project repository.
