# API Response Examples

Dokumentasi lengkap contoh response dari setiap endpoint API untuk memudahkan development Flutter.

## 📋 Table of Contents

- [Authentication](#authentication)
- [Users](#users)
- [Categories](#categories)
- [Products](#products)
- [Cart](#cart)
- [Addresses](#addresses)
- [Orders](#orders)
- [Reviews](#reviews)
- [Favorites](#favorites)
- [Notifications](#notifications)
- [Payments](#payments)
- [Error Responses](#error-responses)

---

## 🔐 Authentication

### POST `/api/auth/register`

**Request:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "08123456789"
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "08123456789",
      "profile_image": null,
      "created_at": "2024-12-19T08:30:00.000000Z",
      "updated_at": "2024-12-19T08:30:00.000000Z"
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
    "token_type": "Bearer"
  }
}
```

### POST `/api/auth/login`

**Request:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "08123456789",
      "profile_image": "profile_images/user123.jpg",
      "created_at": "2024-12-19T08:30:00.000000Z",
      "updated_at": "2024-12-19T08:30:00.000000Z"
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
    "token_type": "Bearer"
  }
}
```

### POST `/api/auth/logout`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

### POST `/api/auth/refresh-token`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Token refreshed successfully",
  "data": {
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
    "token_type": "Bearer"
  }
}
```

---

## 👤 Users

### GET `/api/users/profile`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "08123456789",
    "profile_image": "http://localhost:8000/storage/profile_images/user123.jpg",
    "created_at": "2024-12-19T08:30:00.000000Z",
    "updated_at": "2024-12-19T09:15:00.000000Z"
  }
}
```

### PUT `/api/users/profile`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Request:**
```json
{
  "name": "John Updated",
  "phone": "08199999999"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Profile updated successfully",
  "data": {
    "id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "name": "John Updated",
    "email": "john@example.com",
    "phone": "08199999999",
    "profile_image": "http://localhost:8000/storage/profile_images/user123.jpg",
    "created_at": "2024-12-19T08:30:00.000000Z",
    "updated_at": "2024-12-19T10:00:00.000000Z"
  }
}
```

---

## 📂 Categories

### GET `/api/categories`

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": "cat-001",
      "name": "Electronics",
      "description": "Electronic devices and gadgets",
      "image": "http://localhost:8000/storage/categories/electronics.jpg",
      "is_active": true,
      "created_at": "2024-12-01T00:00:00.000000Z"
    },
    {
      "id": "cat-002",
      "name": "Fashion",
      "description": "Clothing and accessories",
      "image": "http://localhost:8000/storage/categories/fashion.jpg",
      "is_active": true,
      "created_at": "2024-12-01T00:00:00.000000Z"
    }
  ]
}
```

### GET `/api/categories/{id}`

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": "cat-001",
    "name": "Electronics",
    "description": "Electronic devices and gadgets",
    "image": "http://localhost:8000/storage/categories/electronics.jpg",
    "is_active": true,
    "created_at": "2024-12-01T00:00:00.000000Z"
  }
}
```

---

## 🛍️ Products

### GET `/api/products`

**Query Parameters:**
```
?page=1&limit=10&sort=newest&minPrice=0&maxPrice=1000000
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": "prod-001",
      "category_id": "cat-001",
      "name": "Samsung Galaxy S23",
      "description": "Latest Samsung flagship smartphone",
      "price": "12999000.00",
      "discount_price": "11999000.00",
      "unit": "pcs",
      "stock": 50,
      "images": [
        "http://localhost:8000/storage/products/s23-1.jpg",
        "http://localhost:8000/storage/products/s23-2.jpg",
        "http://localhost:8000/storage/products/s23-3.jpg"
      ],
      "is_available": true,
      "rating": "4.80",
      "review_count": 125,
      "created_at": "2024-12-10T00:00:00.000000Z",
      "updated_at": "2024-12-19T00:00:00.000000Z"
    },
    {
      "id": "prod-002",
      "category_id": "cat-001",
      "name": "iPhone 15 Pro",
      "description": "Apple's latest Pro model",
      "price": "17999000.00",
      "discount_price": null,
      "unit": "pcs",
      "stock": 30,
      "images": [
        "http://localhost:8000/storage/products/iphone15-1.jpg"
      ],
      "is_available": true,
      "rating": "4.90",
      "review_count": 89,
      "created_at": "2024-12-10T00:00:00.000000Z",
      "updated_at": "2024-12-19T00:00:00.000000Z"
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 150,
    "totalPages": 15
  }
}
```

### GET `/api/products/{id}`

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": "prod-001",
    "category_id": "cat-001",
    "name": "Samsung Galaxy S23",
    "description": "Latest Samsung flagship smartphone with amazing features...",
    "price": "12999000.00",
    "discount_price": "11999000.00",
    "unit": "pcs",
    "stock": 50,
    "images": [
      "http://localhost:8000/storage/products/s23-1.jpg",
      "http://localhost:8000/storage/products/s23-2.jpg",
      "http://localhost:8000/storage/products/s23-3.jpg"
    ],
    "is_available": true,
    "rating": "4.80",
    "review_count": 125,
    "created_at": "2024-12-10T00:00:00.000000Z",
    "updated_at": "2024-12-19T00:00:00.000000Z",
    "category": {
      "id": "cat-001",
      "name": "Electronics",
      "description": "Electronic devices and gadgets",
      "image": "http://localhost:8000/storage/categories/electronics.jpg"
    }
  }
}
```

### GET `/api/products/search?q=samsung`

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": "prod-001",
      "name": "Samsung Galaxy S23",
      "price": "12999000.00",
      "discount_price": "11999000.00",
      "images": ["http://localhost:8000/storage/products/s23-1.jpg"],
      "rating": "4.80",
      "review_count": 125
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 12,
    "totalPages": 2
  }
}
```

### GET `/api/products/popular`

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": "prod-003",
      "name": "Wireless Earbuds Pro",
      "price": "899000.00",
      "discount_price": "749000.00",
      "images": ["http://localhost:8000/storage/products/earbuds-1.jpg"],
      "rating": "4.95",
      "review_count": 523,
      "is_available": true
    }
  ]
}
```

---

## 🛒 Cart

### GET `/api/cart`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": "cart-001",
    "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "total_amount": "12748000.00",
    "updated_at": "2024-12-19T10:30:00.000000Z",
    "items": [
      {
        "id": "item-001",
        "cart_id": "cart-001",
        "product_id": "prod-001",
        "quantity": 1,
        "price": "11999000.00",
        "subtotal": "11999000.00",
        "product": {
          "id": "prod-001",
          "name": "Samsung Galaxy S23",
          "description": "Latest Samsung flagship",
          "price": "12999000.00",
          "discount_price": "11999000.00",
          "images": ["http://localhost:8000/storage/products/s23-1.jpg"],
          "stock": 50,
          "is_available": true
        }
      },
      {
        "id": "item-002",
        "cart_id": "cart-001",
        "product_id": "prod-003",
        "quantity": 1,
        "price": "749000.00",
        "subtotal": "749000.00",
        "product": {
          "id": "prod-003",
          "name": "Wireless Earbuds Pro",
          "description": "Premium wireless earbuds",
          "price": "899000.00",
          "discount_price": "749000.00",
          "images": ["http://localhost:8000/storage/products/earbuds-1.jpg"],
          "stock": 100,
          "is_available": true
        }
      }
    ]
  }
}
```

### POST `/api/cart/items`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Request:**
```json
{
  "product_id": "prod-001",
  "quantity": 2
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Item added to cart",
  "data": {
    "id": "cart-001",
    "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "total_amount": "23998000.00",
    "updated_at": "2024-12-19T10:35:00.000000Z",
    "items": [
      {
        "id": "item-001",
        "cart_id": "cart-001",
        "product_id": "prod-001",
        "quantity": 2,
        "price": "11999000.00",
        "subtotal": "23998000.00",
        "product": {
          "id": "prod-001",
          "name": "Samsung Galaxy S23",
          "price": "12999000.00",
          "discount_price": "11999000.00",
          "images": ["http://localhost:8000/storage/products/s23-1.jpg"]
        }
      }
    ]
  }
}
```

---

## 📍 Addresses

### GET `/api/addresses`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": "addr-001",
      "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "label": "Home",
      "recipient_name": "John Doe",
      "phone": "08123456789",
      "full_address": "Jl. Sudirman No. 123, Apartment Tower A, Unit 15B",
      "city": "Jakarta Selatan",
      "province": "DKI Jakarta",
      "postal_code": "12190",
      "latitude": "-6.2088",
      "longitude": "106.8456",
      "is_default": true,
      "created_at": "2024-12-15T00:00:00.000000Z"
    },
    {
      "id": "addr-002",
      "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "label": "Office",
      "recipient_name": "John Doe",
      "phone": "08123456789",
      "full_address": "Jl. Thamrin No. 45, Floor 10",
      "city": "Jakarta Pusat",
      "province": "DKI Jakarta",
      "postal_code": "10230",
      "latitude": null,
      "longitude": null,
      "is_default": false,
      "created_at": "2024-12-16T00:00:00.000000Z"
    }
  ]
}
```

### POST `/api/addresses`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Request:**
```json
{
  "label": "Home",
  "recipient_name": "John Doe",
  "phone": "08123456789",
  "full_address": "Jl. Sudirman No. 123, Apartment Tower A, Unit 15B",
  "city": "Jakarta Selatan",
  "province": "DKI Jakarta",
  "postal_code": "12190",
  "latitude": -6.2088,
  "longitude": 106.8456,
  "is_default": true
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Address created successfully",
  "data": {
    "id": "addr-001",
    "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "label": "Home",
    "recipient_name": "John Doe",
    "phone": "08123456789",
    "full_address": "Jl. Sudirman No. 123, Apartment Tower A, Unit 15B",
    "city": "Jakarta Selatan",
    "province": "DKI Jakarta",
    "postal_code": "12190",
    "latitude": "-6.2088",
    "longitude": "106.8456",
    "is_default": true,
    "created_at": "2024-12-19T10:45:00.000000Z"
  }
}
```

---

## 📦 Orders

### GET `/api/orders`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Query Parameters:**
```
?page=1&limit=10&status=delivered
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": "order-001",
      "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "order_number": "ORD-20241219-001",
      "address_id": "addr-001",
      "subtotal": "12748000.00",
      "delivery_fee": "15000.00",
      "discount": "0.00",
      "total_amount": "12763000.00",
      "payment_method": "Bank Transfer",
      "payment_status": "paid",
      "order_status": "delivered",
      "notes": null,
      "created_at": "2024-12-15T10:00:00.000000Z",
      "updated_at": "2024-12-18T14:30:00.000000Z",
      "address": {
        "id": "addr-001",
        "label": "Home",
        "recipient_name": "John Doe",
        "phone": "08123456789",
        "full_address": "Jl. Sudirman No. 123",
        "city": "Jakarta Selatan",
        "province": "DKI Jakarta"
      },
      "items": [
        {
          "id": "orderitem-001",
          "order_id": "order-001",
          "product_id": "prod-001",
          "product_name": "Samsung Galaxy S23",
          "quantity": 1,
          "price": "11999000.00",
          "subtotal": "11999000.00"
        },
        {
          "id": "orderitem-002",
          "order_id": "order-001",
          "product_id": "prod-003",
          "product_name": "Wireless Earbuds Pro",
          "quantity": 1,
          "price": "749000.00",
          "subtotal": "749000.00"
        }
      ]
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 5,
    "totalPages": 1
  }
}
```

### GET `/api/orders/{id}`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": "order-001",
    "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "order_number": "ORD-20241219-001",
    "address_id": "addr-001",
    "subtotal": "12748000.00",
    "delivery_fee": "15000.00",
    "discount": "0.00",
    "total_amount": "12763000.00",
    "payment_method": "Bank Transfer",
    "payment_status": "paid",
    "order_status": "delivered",
    "notes": null,
    "created_at": "2024-12-15T10:00:00.000000Z",
    "updated_at": "2024-12-18T14:30:00.000000Z",
    "address": {
      "id": "addr-001",
      "label": "Home",
      "recipient_name": "John Doe",
      "phone": "08123456789",
      "full_address": "Jl. Sudirman No. 123, Apartment Tower A, Unit 15B",
      "city": "Jakarta Selatan",
      "province": "DKI Jakarta",
      "postal_code": "12190"
    },
    "items": [
      {
        "id": "orderitem-001",
        "order_id": "order-001",
        "product_id": "prod-001",
        "product_name": "Samsung Galaxy S23",
        "quantity": 1,
        "price": "11999000.00",
        "subtotal": "11999000.00"
      }
    ]
  }
}
```

### POST `/api/orders` (Checkout)

**Headers:**
```
Authorization: Bearer {access_token}
```

**Request:**
```json
{
  "address_id": "addr-001",
  "payment_method": "Bank Transfer",
  "delivery_fee": 15000,
  "discount": 0
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Order created successfully",
  "data": {
    "id": "order-002",
    "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "order_number": "ORD-20241219-002",
    "address_id": "addr-001",
    "subtotal": "23998000.00",
    "delivery_fee": "15000.00",
    "discount": "0.00",
    "total_amount": "24013000.00",
    "payment_method": "Bank Transfer",
    "payment_status": "pending",
    "order_status": "pending",
    "notes": null,
    "created_at": "2024-12-19T11:00:00.000000Z",
    "updated_at": "2024-12-19T11:00:00.000000Z"
  }
}
```

### GET `/api/orders/{id}/track`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "order_id": "order-001",
    "order_number": "ORD-20241219-001",
    "current_status": "delivered",
    "tracking_history": [
      {
        "status": "pending",
        "description": "Order placed",
        "timestamp": "2024-12-15T10:00:00.000000Z"
      },
      {
        "status": "processing",
        "description": "Order is being processed",
        "timestamp": "2024-12-15T14:00:00.000000Z"
      },
      {
        "status": "shipped",
        "description": "Order has been shipped",
        "timestamp": "2024-12-16T09:00:00.000000Z"
      },
      {
        "status": "delivered",
        "description": "Order delivered successfully",
        "timestamp": "2024-12-18T14:30:00.000000Z"
      }
    ],
    "estimated_delivery": "2024-12-20T00:00:00.000000Z"
  }
}
```

---

## ⭐ Reviews

### GET `/api/products/{productId}/reviews`

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": "review-001",
      "product_id": "prod-001",
      "user_id": "user-123",
      "order_id": "order-456",
      "rating": 5,
      "comment": "Amazing product! The quality is excellent and delivery was fast.",
      "images": [
        "http://localhost:8000/storage/reviews/rev1-img1.jpg",
        "http://localhost:8000/storage/reviews/rev1-img2.jpg"
      ],
      "created_at": "2024-12-18T15:00:00.000000Z",
      "user": {
        "id": "user-123",
        "name": "Jane Smith",
        "profile_image": "http://localhost:8000/storage/profile_images/jane.jpg"
      }
    },
    {
      "id": "review-002",
      "product_id": "prod-001",
      "user_id": "user-456",
      "order_id": "order-789",
      "rating": 4,
      "comment": "Good product, but shipping took a bit longer than expected.",
      "images": [],
      "created_at": "2024-12-17T10:00:00.000000Z",
      "user": {
        "id": "user-456",
        "name": "Bob Johnson",
        "profile_image": null
      }
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 125,
    "totalPages": 13
  }
}
```

### POST `/api/orders/{orderId}/reviews`

**Headers:**
```
Authorization: Bearer {access_token}
Content-Type: multipart/form-data
```

**Request (Form Data):**
```
product_id: prod-001
rating: 5
comment: Great product!
images[]: <file1.jpg>
images[]: <file2.jpg>
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Review created successfully",
  "data": {
    "id": "review-003",
    "product_id": "prod-001",
    "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "order_id": "order-001",
    "rating": 5,
    "comment": "Great product!",
    "images": [
      "http://localhost:8000/storage/reviews/rev3-img1.jpg",
      "http://localhost:8000/storage/reviews/rev3-img2.jpg"
    ],
    "created_at": "2024-12-19T11:30:00.000000Z"
  }
}
```

---

## ❤️ Favorites

### GET `/api/favorites`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": "fav-001",
      "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "product_id": "prod-001",
      "created_at": "2024-12-18T00:00:00.000000Z",
      "product": {
        "id": "prod-001",
        "name": "Samsung Galaxy S23",
        "price": "12999000.00",
        "discount_price": "11999000.00",
        "images": ["http://localhost:8000/storage/products/s23-1.jpg"],
        "rating": "4.80",
        "review_count": 125,
        "is_available": true
      }
    },
    {
      "id": "fav-002",
      "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "product_id": "prod-003",
      "created_at": "2024-12-17T00:00:00.000000Z",
      "product": {
        "id": "prod-003",
        "name": "Wireless Earbuds Pro",
        "price": "899000.00",
        "discount_price": "749000.00",
        "images": ["http://localhost:8000/storage/products/earbuds-1.jpg"],
        "rating": "4.95",
        "review_count": 523,
        "is_available": true
      }
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 8,
    "totalPages": 1
  }
}
```

### POST `/api/favorites`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Request:**
```json
{
  "product_id": "prod-001"
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Product added to favorites",
  "data": {
    "id": "fav-003",
    "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "product_id": "prod-001",
    "created_at": "2024-12-19T12:00:00.000000Z"
  }
}
```

---

## 🔔 Notifications

### GET `/api/notifications`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": "notif-001",
      "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "title": "Order Delivered",
      "message": "Your order ORD-20241219-001 has been delivered successfully!",
      "type": "Order",
      "is_read": false,
      "created_at": "2024-12-18T14:30:00.000000Z"
    },
    {
      "id": "notif-002",
      "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "title": "Special Deal!",
      "message": "Flash sale on Electronics! Up to 50% off. Don't miss it!",
      "type": "Promo",
      "is_read": true,
      "created_at": "2024-12-17T09:00:00.000000Z"
    },
    {
      "id": "notif-003",
      "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
      "title": "Payment Confirmed",
      "message": "Your payment for order ORD-20241219-001 has been confirmed.",
      "type": "Order",
      "is_read": true,
      "created_at": "2024-12-15T11:00:00.000000Z"
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 15,
    "totalPages": 2
  }
}
```

### PUT `/api/notifications/{id}/read`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Notification marked as read",
  "data": {
    "id": "notif-001",
    "user_id": "9a7b5c3d-1e2f-4a5b-8c9d-0e1f2a3b4c5d",
    "title": "Order Delivered",
    "message": "Your order ORD-20241219-001 has been delivered successfully!",
    "type": "Order",
    "is_read": true,
    "created_at": "2024-12-18T14:30:00.000000Z"
  }
}
```

---

## 💳 Payments

### POST `/api/payments/process`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Request:**
```json
{
  "order_id": "order-002",
  "payment_method": "Bank Transfer",
  "payment_gateway_response": {
    "transaction_id": "TRX-12345",
    "bank": "BCA",
    "account_number": "1234567890"
  }
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Payment processed successfully",
  "data": {
    "id": "payment-001",
    "order_id": "order-002",
    "payment_method": "Bank Transfer",
    "amount": "24013000.00",
    "status": "completed",
    "transaction_id": "TRX-12345",
    "payment_date": "2024-12-19T12:30:00.000000Z",
    "payment_gateway_response": {
      "transaction_id": "TRX-12345",
      "bank": "BCA",
      "account_number": "1234567890"
    }
  }
}
```

### GET `/api/payments/{id}/status`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": "payment-001",
    "order_id": "order-002",
    "status": "completed",
    "amount": "24013000.00",
    "payment_method": "Bank Transfer",
    "transaction_id": "TRX-12345",
    "payment_date": "2024-12-19T12:30:00.000000Z"
  }
}
```

---

## ❌ Error Responses

### Validation Error (422)

```json
{
  "success": false,
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email field is required."
    ],
    "password": [
      "The password must be at least 8 characters."
    ]
  }
}
```

### Authentication Error (401)

```json
{
  "success": false,
  "message": "Unauthenticated."
}
```

### Authorization Error (403)

```json
{
  "success": false,
  "message": "You do not have permission to perform this action."
}
```

### Not Found Error (404)

```json
{
  "success": false,
  "message": "Resource not found"
}
```

### Server Error (500)

```json
{
  "success": false,
  "message": "Internal server error. Please try again later."
}
```

### Custom Business Logic Error

```json
{
  "success": false,
  "message": "Insufficient stock. Only 5 items available."
}
```

---

## 📝 Notes

### Base URL
```
http://localhost:8000/api
```

### Authentication Header
Semua protected endpoints memerlukan header:
```
Authorization: Bearer {access_token}
```

### Date Format
Semua tanggal menggunakan format ISO 8601:
```
2024-12-19T08:30:00.000000Z
```

### Decimal Format
Semua nilai currency menggunakan format string dengan 2 decimal:
```
"12999000.00"
```

### Pagination Format
Response dengan pagination selalu mengikuti struktur:
```json
{
  "success": true,
  "data": [...],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 100,
    "totalPages": 10
  }
}
```

---

**Dokumentasi ini mencakup semua response examples dari API untuk memudahkan development Flutter application! 🚀**
