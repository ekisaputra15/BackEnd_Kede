# Flutter API Reference - Complete Documentation

Dokumentasi lengkap semua API endpoints untuk konsumsi di aplikasi Flutter.

**Base URL:** `http://your-server-ip:8000/api`

---

## 📋 Table of Contents

- [Authentication](#authentication)
- [User Management](#user-management)
- [Categories](#categories)
- [Products](#products)
- [Shopping Cart](#shopping-cart)
- [Addresses](#addresses)
- [Orders](#orders)
- [Reviews](#reviews)
- [Favorites](#favorites)
- [Notifications](#notifications)
- [Payments](#payments)
- [Banners](#banners)

---

## 🔐 Authentication

Semua protected endpoint memerlukan header:
```
Authorization: Bearer {access_token}
```

### 1. Register User

**Endpoint:** `POST /auth/register`  
**Auth Required:** No

**Request Body:**
```json
{
  "name": "string (required)",
  "email": "string (required, unique, valid email)",
  "password": "string (required, min 8 chars)",
  "password_confirmation": "string (required, must match password)",
  "phone": "string (optional)"
}
```

**Response Success (201):**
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
      "created_at": "2024-12-19T08:30:00.000000Z",
      "updated_at": "2024-12-19T08:30:00.000000Z"
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "Bearer"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> register({
  required String name,
  required String email,
  required String password,
  String? phone,
}) async {
  final response = await dio.post(
    '/auth/register',
    data: {
      'name': name,
      'email': email,
      'password': password,
      'password_confirmation': password,
      if (phone != null) 'phone': phone,
    },
  );
  
  // Simpan token
  final token = response.data['data']['access_token'];
  await SharedPreferences.getInstance()
    .then((prefs) => prefs.setString('access_token', token));
  
  return response.data['data'];
}
```

---

### 2. Login

**Endpoint:** `POST /auth/login`  
**Auth Required:** No

**Request Body:**
```json
{
  "email": "string (required)",
  "password": "string (required)"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": "uuid",
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "08123456789",
      "profile_image": "profile_images/user.jpg",
      "created_at": "2024-12-19T08:30:00.000000Z",
      "updated_at": "2024-12-19T08:30:00.000000Z"
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "Bearer"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> login(String email, String password) async {
  final response = await dio.post(
    '/auth/login',
    data: {
      'email': email,
      'password': password,
    },
  );
  
  final token = response.data['data']['access_token'];
  await SharedPreferences.getInstance()
    .then((prefs) => prefs.setString('access_token', token));
  
  return response.data['data'];
}
```

---

### 3. Logout

**Endpoint:** `POST /auth/logout`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

**Flutter Implementation:**
```dart
Future<void> logout() async {
  try {
    await dio.post('/auth/logout');
  } catch (_) {}
  
  // Clear local token
  final prefs = await SharedPreferences.getInstance();
  await prefs.remove('access_token');
}
```

---

### 4. Refresh Token

**Endpoint:** `POST /auth/refresh-token`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Token refreshed successfully",
  "data": {
    "access_token": "new_token_here",
    "token_type": "Bearer"
  }
}
```

**Flutter Implementation:**
```dart
Future<String> refreshToken() async {
  final response = await dio.post('/auth/refresh-token');
  final newToken = response.data['data']['access_token'];
  
  final prefs = await SharedPreferences.getInstance();
  await prefs.setString('access_token', newToken);
  
  return newToken;
}
```

---

### 5. Forgot Password

**Endpoint:** `POST /auth/forgot-password`  
**Auth Required:** No

**Request Body:**
```json
{
  "email": "string (required)"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Password reset link sent to your email"
}
```

**Flutter Implementation:**
```dart
Future<void> forgotPassword(String email) async {
  await dio.post(
    '/auth/forgot-password',
    data: {'email': email},
  );
}
```

---

### 6. Reset Password

**Endpoint:** `POST /auth/reset-password`  
**Auth Required:** No

**Request Body:**
```json
{
  "token": "string (required, from email)",
  "email": "string (required)",
  "password": "string (required, min 8)",
  "password_confirmation": "string (required)"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Password reset successfully"
}
```

**Flutter Implementation:**
```dart
Future<void> resetPassword({
  required String token,
  required String email,
  required String password,
}) async {
  await dio.post(
    '/auth/reset-password',
    data: {
      'token': token,
      'email': email,
      'password': password,
      'password_confirmation': password,
    },
  );
}
```

---

## 👤 User Management

### 7. Get User Profile

**Endpoint:** `GET /users/profile`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "08123456789",
    "profile_image": "http://localhost:8000/storage/profile_images/user.jpg",
    "created_at": "2024-12-19T08:30:00.000000Z",
    "updated_at": "2024-12-19T09:15:00.000000Z"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getProfile() async {
  final response = await dio.get('/users/profile');
  return response.data['data'];
}
```

---

### 8. Update Profile

**Endpoint:** `PUT /users/profile`  
**Auth Required:** Yes

**Request Body:**
```json
{
  "name": "string (optional)",
  "phone": "string (optional)"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Profile updated successfully",
  "data": {
    "id": "uuid",
    "name": "John Updated",
    "email": "john@example.com",
    "phone": "08199999999",
    "profile_image": "url",
    "created_at": "timestamp",
    "updated_at": "timestamp"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> updateProfile({
  String? name,
  String? phone,
}) async {
  final response = await dio.put(
    '/users/profile',
    data: {
      if (name != null) 'name': name,
      if (phone != null) 'phone': phone,
    },
  );
  return response.data['data'];
}
```

---

### 9. Update Password

**Endpoint:** `PUT /users/password`  
**Auth Required:** Yes

**Request Body:**
```json
{
  "current_password": "string (required)",
  "password": "string (required, min 8)",
  "password_confirmation": "string (required)"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Password updated successfully"
}
```

**Flutter Implementation:**
```dart
Future<void> updatePassword({
  required String currentPassword,
  required String newPassword,
}) async {
  await dio.put(
    '/users/password',
    data: {
      'current_password': currentPassword,
      'password': newPassword,
      'password_confirmation': newPassword,
    },
  );
}
```

---

### 10. Upload Profile Image

**Endpoint:** `POST /users/profile-image`  
**Auth Required:** Yes  
**Content-Type:** `multipart/form-data`

**Request Body (Form Data):**
```
image: File (required, max 2MB, formats: jpeg, png, jpg, gif)
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Profile image uploaded successfully",
  "data": {
    "profile_image": "http://localhost:8000/storage/profile_images/new_image.jpg"
  }
}
```

**Flutter Implementation:**
```dart
import 'package:image_picker/image_picker.dart';

Future<String> uploadProfileImage(XFile image) async {
  final formData = FormData.fromMap({
    'image': await MultipartFile.fromFile(
      image.path,
      filename: image.name,
    ),
  });

  final response = await dio.post(
    '/users/profile-image',
    data: formData,
  );
  
  return response.data['data']['profile_image'];
}
```

---

## 📂 Categories

### 11. Get All Categories

**Endpoint:** `GET /categories`  
**Auth Required:** No

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "name": "Electronics",
      "description": "Electronic devices and gadgets",
      "image": "http://localhost:8000/storage/categories/electronics.jpg",
      "is_active": true,
      "created_at": "2024-12-01T00:00:00.000000Z"
    }
  ]
}
```

**Flutter Implementation:**
```dart
Future<List<Map<String, dynamic>>> getCategories() async {
  final response = await dio.get('/categories');
  return List<Map<String, dynamic>>.from(response.data['data']);
}
```

---

### 12. Get Category by ID

**Endpoint:** `GET /categories/{id}`  
**Auth Required:** No

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "name": "Electronics",
    "description": "Electronic devices",
    "image": "url",
    "is_active": true,
    "created_at": "timestamp"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getCategoryById(String id) async {
  final response = await dio.get('/categories/$id');
  return response.data['data'];
}
```

---

### 13. Get Products by Category

**Endpoint:** `GET /categories/{id}/products`  
**Auth Required:** No

**Query Parameters:**
- `page` (optional, default: 1)
- `limit` (optional, default: 10)

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "name": "Product Name",
      "price": "100000.00",
      "discount_price": "90000.00",
      "images": ["url1", "url2"],
      "rating": "4.5",
      "is_available": true
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 50,
    "totalPages": 5
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getCategoryProducts(
  String categoryId, {
  int page = 1,
  int limit = 10,
}) async {
  final response = await dio.get(
    '/categories/$categoryId/products',
    queryParameters: {
      'page': page,
      'limit': limit,
    },
  );
  return {
    'products': response.data['data'],
    'pagination': response.data['pagination'],
  };
}
```

---

## 🛍️ Products

### 14. Get All Products

**Endpoint:** `GET /products`  
**Auth Required:** No

**Query Parameters:**
- `page` (optional, default: 1)
- `limit` (optional, default: 10)
- `sort` (optional: newest, price_asc, price_desc, popular)
- `minPrice` (optional)
- `maxPrice` (optional)
- `category` (optional: category_id)
- `search` (optional: keyword)

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "category_id": "uuid",
      "name": "Samsung Galaxy S23",
      "description": "Latest Samsung flagship",
      "price": "12999000.00",
      "discount_price": "11999000.00",
      "unit": "pcs",
      "stock": 50,
      "images": ["url1", "url2", "url3"],
      "is_available": true,
      "rating": "4.80",
      "review_count": 125,
      "created_at": "timestamp",
      "updated_at": "timestamp"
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

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getProducts({
  int page = 1,
  int limit = 10,
  String? sort,
  double? minPrice,
  double? maxPrice,
  String? categoryId,
  String? search,
}) async {
  final response = await dio.get(
    '/products',
    queryParameters: {
      'page': page,
      'limit': limit,
      if (sort != null) 'sort': sort,
      if (minPrice != null) 'minPrice': minPrice,
      if (maxPrice != null) 'maxPrice': maxPrice,
      if (categoryId != null) 'category': categoryId,
      if (search != null) 'search': search,
    },
  );
  
  return {
    'products': response.data['data'],
    'pagination': response.data['pagination'],
  };
}
```

---

### 15. Get Product Detail

**Endpoint:** `GET /products/{id}`  
**Auth Required:** No

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "category_id": "uuid",
    "name": "Samsung Galaxy S23",
    "description": "Full description...",
    "price": "12999000.00",
    "discount_price": "11999000.00",
    "unit": "pcs",
    "stock": 50,
    "images": ["url1", "url2", "url3"],
    "is_available": true,
    "rating": "4.80",
    "review_count": 125,
    "created_at": "timestamp",
    "updated_at": "timestamp",
    "category": {
      "id": "uuid",
      "name": "Electronics",
      "image": "url"
    }
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getProductDetail(String productId) async {
  final response = await dio.get('/products/$productId');
  return response.data['data'];
}
```

---

### 16. Search Products

**Endpoint:** `GET /products/search`  
**Auth Required:** No

**Query Parameters:**
- `q` (required: search keyword)
- `page` (optional, default: 1)
- `limit` (optional, default: 10)

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "name": "Product matching search",
      "price": "100000.00",
      "images": ["url"],
      "rating": "4.5"
    }
  ],
  "pagination": { }
}
```

**Flutter Implementation:**
```dart
Future<List<Map<String, dynamic>>> searchProducts({
  required String query,
  int page = 1,
  int limit = 10,
}) async {
  final response = await dio.get(
    '/products/search',
    queryParameters: {
      'q': query,
      'page': page,
      'limit': limit,
    },
  );
  return List<Map<String, dynamic>>.from(response.data['data']);
}
```

---

### 17. Get Popular Products

**Endpoint:** `GET /products/popular`  
**Auth Required:** No

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "name": "Popular Product",
      "price": "500000.00",
      "rating": "4.9",
      "review_count": 523,
      "images": ["url"]
    }
  ]
}
```

**Flutter Implementation:**
```dart
Future<List<Map<String, dynamic>>> getPopularProducts() async {
  final response = await dio.get('/products/popular');
  return List<Map<String, dynamic>>.from(response.data['data']);
}
```

---

### 18. Get Products with Deals

**Endpoint:** `GET /products/deals`  
**Auth Required:** No

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "name": "Discounted Product",
      "price": "1000000.00",
      "discount_price": "750000.00",
      "images": ["url"]
    }
  ]
}
```

**Flutter Implementation:**
```dart
Future<List<Map<String, dynamic>>> getDeals() async {
  final response = await dio.get('/products/deals');
  return List<Map<String, dynamic>>.from(response.data['data']);
}
```

---

## 🛒 Shopping Cart

### 19. Get User's Cart

**Endpoint:** `GET /cart`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "user_id": "uuid",
    "total_amount": "12748000.00",
    "updated_at": "timestamp",
    "items": [
      {
        "id": "uuid",
        "cart_id": "uuid",
        "product_id": "uuid",
        "quantity": 2,
        "price": "11999000.00",
        "subtotal": "23998000.00",
        "product": {
          "id": "uuid",
          "name": "Samsung Galaxy S23",
          "price": "12999000.00",
          "discount_price": "11999000.00",
          "images": ["url"],
          "stock": 50,
          "is_available": true
        }
      }
    ]
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getCart() async {
  final response = await dio.get('/cart');
  return response.data['data'];
}
```

---

### 20. Add Item to Cart

**Endpoint:** `POST /cart/items`  
**Auth Required:** Yes

**Request Body:**
```json
{
  "product_id": "uuid (required)",
  "quantity": "integer (required, min: 1)"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Item added to cart",
  "data": {
    "id": "cart_uuid",
    "total_amount": "updated_total",
    "items": [ ]
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> addToCart({
  required String productId,
  required int quantity,
}) async {
  final response = await dio.post(
    '/cart/items',
    data: {
      'product_id': productId,
      'quantity': quantity,
    },
  );
  return response.data['data'];
}
```

---

### 21. Update Cart Item

**Endpoint:** `PUT /cart/items/{id}`  
**Auth Required:** Yes

**Request Body:**
```json
{
  "quantity": "integer (required, min: 1)"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Cart item updated",
  "data": {
    "id": "cart_uuid",
    "total_amount": "updated_total",
    "items": [ ]
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> updateCartItem({
  required String itemId,
  required int quantity,
}) async {
  final response = await dio.put(
    '/cart/items/$itemId',
    data: {'quantity': quantity},
  );
  return response.data['data'];
}
```

---

### 22. Remove Item from Cart

**Endpoint:** `DELETE /cart/items/{id}`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Item removed from cart"
}
```

**Flutter Implementation:**
```dart
Future<void> removeCartItem(String itemId) async {
  await dio.delete('/cart/items/$itemId');
}
```

---

### 23. Clear Cart

**Endpoint:** `DELETE /cart`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Cart cleared successfully"
}
```

**Flutter Implementation:**
```dart
Future<void> clearCart() async {
  await dio.delete('/cart');
}
```

---

## 📍 Addresses

### 24. Get All Addresses

**Endpoint:** `GET /addresses`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "user_id": "uuid",
      "label": "Home",
      "recipient_name": "John Doe",
      "phone": "08123456789",
      "full_address": "Jl. Sudirman No. 123",
      "city": "Jakarta Selatan",
      "province": "DKI Jakarta",
      "postal_code": "12190",
      "latitude": "-6.2088",
      "longitude": "106.8456",
      "is_default": true,
      "created_at": "timestamp"
    }
  ]
}
```

**Flutter Implementation:**
```dart
Future<List<Map<String, dynamic>>> getAddresses() async {
  final response = await dio.get('/addresses');
  return List<Map<String, dynamic>>.from(response.data['data']);
}
```

---

### 25. Get Address by ID

**Endpoint:** `GET /addresses/{id}`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "label": "Home",
    "recipient_name": "John Doe",
    "phone": "08123456789",
    "full_address": "Complete address",
    "city": "Jakarta",
    "province": "DKI Jakarta",
    "postal_code": "12190",
    "is_default": true
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getAddressById(String id) async {
  final response = await dio.get('/addresses/$id');
  return response.data['data'];
}
```

---

### 26. Create Address

**Endpoint:** `POST /addresses`  
**Auth Required:** Yes

**Request Body:**
```json
{
  "label": "string (required: Home, Office, etc)",
  "recipient_name": "string (required)",
  "phone": "string (required)",
  "full_address": "string (required)",
  "city": "string (required)",
  "province": "string (required)",
  "postal_code": "string (required)",
  "latitude": "decimal (optional)",
  "longitude": "decimal (optional)",
  "is_default": "boolean (optional, default: false)"
}
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Address created successfully",
  "data": {
    "id": "new_uuid",
    "label": "Home",
    "recipient_name": "John Doe",
    "created_at": "timestamp"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> createAddress({
  required String label,
  required String recipientName,
  required String phone,
  required String fullAddress,
  required String city,
  required String province,
  required String postalCode,
  double? latitude,
  double? longitude,
  bool isDefault = false,
}) async {
  final response = await dio.post(
    '/addresses',
    data: {
      'label': label,
      'recipient_name': recipientName,
      'phone': phone,
      'full_address': fullAddress,
      'city': city,
      'province': province,
      'postal_code': postalCode,
      if (latitude != null) 'latitude': latitude,
      if (longitude != null) 'longitude': longitude,
      'is_default': isDefault,
    },
  );
  return response.data['data'];
}
```

---

### 27. Update Address

**Endpoint:** `PUT /addresses/{id}`  
**Auth Required:** Yes

**Request Body:** (all fields optional)
```json
{
  "label": "string",
  "recipient_name": "string",
  "phone": "string",
  "full_address": "string",
  "city": "string",
  "province": "string",
  "postal_code": "string",
  "latitude": "decimal",
  "longitude": "decimal"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Address updated successfully",
  "data": { }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> updateAddress(
  String addressId,
  Map<String, dynamic> data,
) async {
  final response = await dio.put('/addresses/$addressId', data: data);
  return response.data['data'];
}
```

---

### 28. Delete Address

**Endpoint:** `DELETE /addresses/{id}`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Address deleted successfully"
}
```

**Flutter Implementation:**
```dart
Future<void> deleteAddress(String addressId) async {
  await dio.delete('/addresses/$addressId');
}
```

---

### 29. Set Default Address

**Endpoint:** `PUT /addresses/{id}/default`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Default address updated",
  "data": { }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> setDefaultAddress(String addressId) async {
  final response = await dio.put('/addresses/$addressId/default');
  return response.data['data'];
}
```

---

## 📦 Orders

### 30. Get Order History

**Endpoint:** `GET /orders`  
**Auth Required:** Yes

**Query Parameters:**
- `page` (optional, default: 1)
- `limit` (optional, default: 10)
- `status` (optional: pending, processing, shipped, delivered, cancelled)
- `startDate` (optional: YYYY-MM-DD)
- `endDate` (optional: YYYY-MM-DD)

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "user_id": "uuid",
      "order_number": "ORD-20241219-001",
      "address_id": "uuid",
      "subtotal": "12748000.00",
      "delivery_fee": "15000.00",
      "discount": "0.00",
      "total_amount": "12763000.00",
      "payment_method": "Bank Transfer",
      "payment_status": "paid",
      "order_status": "delivered",
      "notes": null,
      "created_at": "timestamp",
      "updated_at": "timestamp",
      "address": { },
      "items": [ ]
    }
  ],
  "pagination": { }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getOrders({
  int page = 1,
  int limit = 10,
  String? status,
  DateTime? startDate,
  DateTime? endDate,
}) async {
  final response = await dio.get(
    '/orders',
    queryParameters: {
      'page': page,
      'limit': limit,
      if (status != null) 'status': status,
      if (startDate != null) 
        'startDate': startDate.toIso8601String().split('T')[0],
      if (endDate != null) 
        'endDate': endDate.toIso8601String().split('T')[0],
    },
  );
  
  return {
    'orders': response.data['data'],
    'pagination': response.data['pagination'],
  };
}
```

---

### 31. Get Order Detail

**Endpoint:** `GET /orders/{id}`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": "uuid",
    "order_number": "ORD-20241219-001",
    "subtotal": "12748000.00",
    "delivery_fee": "15000.00",
    "discount": "0.00",
    "total_amount": "12763000.00",
    "payment_method": "Bank Transfer",
    "payment_status": "paid",
    "order_status": "delivered",
    "created_at": "timestamp",
    "address": {
      "label": "Home",
      "recipient_name": "John Doe",
      "phone": "08123456789",
      "full_address": "Complete address"
    },
    "items": [
      {
        "id": "uuid",
        "product_id": "uuid",
        "product_name": "Samsung Galaxy S23",
        "quantity": 1,
        "price": "11999000.00",
        "subtotal": "11999000.00"
      }
    ]
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getOrderDetail(String orderId) async {
  final response = await dio.get('/orders/$orderId');
  return response.data['data'];
}
```

---

### 32. Create Order (Checkout)

**Endpoint:** `POST /orders`  
**Auth Required:** Yes

**Request Body:**
```json
{
  "address_id": "uuid (required)",
  "payment_method": "string (required: COD, Bank Transfer, E-wallet)",
  "delivery_fee": "decimal (required)",
  "discount": "decimal (optional, default: 0)"
}
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Order created successfully",
  "data": {
    "id": "new_order_uuid",
    "order_number": "ORD-20241219-002",
    "total_amount": "24013000.00",
    "payment_method": "Bank Transfer",
    "payment_status": "pending",
    "order_status": "pending",
    "created_at": "timestamp"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> createOrder({
  required String addressId,
  required String paymentMethod,
  required double deliveryFee,
  double discount = 0,
}) async {
  final response = await dio.post(
    '/orders',
    data: {
      'address_id': addressId,
      'payment_method': paymentMethod,
      'delivery_fee': deliveryFee,
      'discount': discount,
    },
  );
  return response.data['data'];
}
```

---

### 33. Cancel Order

**Endpoint:** `PUT /orders/{id}/cancel`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Order cancelled successfully",
  "data": {
    "id": "uuid",
    "order_status": "cancelled",
    "updated_at": "timestamp"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> cancelOrder(String orderId) async {
  final response = await dio.put('/orders/$orderId/cancel');
  return response.data['data'];
}
```

---

### 34. Track Order

**Endpoint:** `GET /orders/{id}/track`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "order_id": "uuid",
    "order_number": "ORD-20241219-001",
    "current_status": "delivered",
    "tracking_history": [
      {
        "status": "pending",
        "description": "Order placed",
        "timestamp": "2024-12-15T10:00:00Z"
      },
      {
        "status": "processing",
        "description": "Order is being processed",
        "timestamp": "2024-12-15T14:00:00Z"
      },
      {
        "status": "shipped",
        "description": "Order has been shipped",
        "timestamp": "2024-12-16T09:00:00Z"
      },
      {
        "status": "delivered",
        "description": "Order delivered",
        "timestamp": "2024-12-18T14:30:00Z"
      }
    ]
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> trackOrder(String orderId) async {
  final response = await dio.get('/orders/$orderId/track');
  return response.data['data'];
}
```

---

## ⭐ Reviews

### 35. Get Product Reviews

**Endpoint:** `GET /products/{productId}/reviews`  
**Auth Required:** No

**Query Parameters:**
- `page` (optional, default: 1)
- `limit` (optional, default: 10)

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "product_id": "uuid",
      "user_id": "uuid",
      "rating": 5,
      "comment": "Amazing product!",
      "images": ["url1", "url2"],
      "created_at": "timestamp",
      "user": {
        "id": "uuid",
        "name": "Jane Smith",
        "profile_image": "url"
      }
    }
  ],
  "pagination": { }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getProductReviews(
  String productId, {
  int page = 1,
  int limit = 10,
}) async {
  final response = await dio.get(
    '/products/$productId/reviews',
    queryParameters: {
      'page': page,
      'limit': limit,
    },
  );
  
  return {
    'reviews': response.data['data'],
    'pagination': response.data['pagination'],
  };
}
```

---

### 36. Create Review

**Endpoint:** `POST /orders/{orderId}/reviews`  
**Auth Required:** Yes  
**Content-Type:** `multipart/form-data`

**Request Body (Form Data):**
```
product_id: uuid (required)
rating: integer (required, 1-5)
comment: string (optional)
images[]: File[] (optional, max 2MB each)
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Review created successfully",
  "data": {
    "id": "new_review_uuid",
    "product_id": "uuid",
    "rating": 5,
    "comment": "Great product!",
    "images": ["url1", "url2"],
    "created_at": "timestamp"
  }
}
```

**Flutter Implementation:**
```dart
import 'package:image_picker/image_picker.dart';

Future<Map<String, dynamic>> createReview({
  required String orderId,
  required String productId,
  required int rating,
  String? comment,
  List<XFile>? images,
}) async {
  final formData = FormData.fromMap({
    'product_id': productId,
    'rating': rating,
    if (comment != null) 'comment': comment,
    if (images != null)
      'images[]': await Future.wait(
        images.map((img) async => await MultipartFile.fromFile(
          img.path,
          filename: img.name,
        )),
      ),
  });

  final response = await dio.post(
    '/orders/$orderId/reviews',
    data: formData,
  );
  return response.data['data'];
}
```

---

### 37. Update Review

**Endpoint:** `PUT /reviews/{id}`  
**Auth Required:** Yes  
**Content-Type:** `multipart/form-data`

**Request Body (Form Data):** (all optional)
```
rating: integer (1-5)
comment: string
images[]: File[]
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Review updated successfully",
  "data": { }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> updateReview({
  required String reviewId,
  int? rating,
  String? comment,
  List<XFile>? images,
}) async {
  final formData = FormData.fromMap({
    if (rating != null) 'rating': rating,
    if (comment != null) 'comment': comment,
    if (images != null)
      'images[]': await Future.wait(
        images.map((img) async => await MultipartFile.fromFile(
          img.path,
          filename: img.name,
        )),
      ),
  });

  final response = await dio.put(
    '/reviews/$reviewId',
    data: formData,
  );
  return response.data['data'];
}
```

---

### 38. Delete Review

**Endpoint:** `DELETE /reviews/{id}`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Review deleted successfully"
}
```

**Flutter Implementation:**
```dart
Future<void> deleteReview(String reviewId) async {
  await dio.delete('/reviews/$reviewId');
}
```

---

## ❤️ Favorites

### 39. Get Favorite Products

**Endpoint:** `GET /favorites`  
**Auth Required:** Yes

**Query Parameters:**
- `page` (optional, default: 1)
- `limit` (optional, default: 10)

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "favorite_uuid",
      "user_id": "uuid",
      "product_id": "uuid",
      "created_at": "timestamp",
      "product": {
        "id": "uuid",
        "name": "Samsung Galaxy S23",
        "price": "12999000.00",
        "discount_price": "11999000.00",
        "images": ["url"],
        "rating": "4.80",
        "is_available": true
      }
    }
  ],
  "pagination": { }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getFavorites({
  int page = 1,
  int limit = 10,
}) async {
  final response = await dio.get(
    '/favorites',
    queryParameters: {
      'page': page,
      'limit': limit,
    },
  );
  
  return {
    'favorites': response.data['data'],
    'pagination': response.data['pagination'],
  };
}
```

---

### 40. Add to Favorites

**Endpoint:** `POST /favorites`  
**Auth Required:** Yes

**Request Body:**
```json
{
  "product_id": "uuid (required)"
}
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Product added to favorites",
  "data": {
    "id": "new_favorite_uuid",
    "user_id": "uuid",
    "product_id": "uuid",
    "created_at": "timestamp"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> addToFavorites(String productId) async {
  final response = await dio.post(
    '/favorites',
    data: {'product_id': productId},
  );
  return response.data['data'];
}
```

---

### 41. Remove from Favorites

**Endpoint:** `DELETE /favorites/{productId}`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Product removed from favorites"
}
```

**Flutter Implementation:**
```dart
Future<void> removeFromFavorites(String productId) async {
  await dio.delete('/favorites/$productId');
}
```

---

## 🔔 Notifications

### 42. Get Notifications

**Endpoint:** `GET /notifications`  
**Auth Required:** Yes

**Query Parameters:**
- `page` (optional, default: 1)
- `limit` (optional, default: 10)

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "user_id": "uuid",
      "title": "Order Delivered",
      "message": "Your order has been delivered!",
      "type": "Order",
      "is_read": false,
      "created_at": "timestamp"
    }
  ],
  "pagination": { }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> getNotifications({
  int page = 1,
  int limit = 10,
}) async {
  final response = await dio.get(
    '/notifications',
    queryParameters: {
      'page': page,
      'limit': limit,
    },
  );
  
  return {
    'notifications': response.data['data'],
    'pagination': response.data['pagination'],
  };
}
```

---

### 43. Mark Notification as Read

**Endpoint:** `PUT /notifications/{id}/read`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Notification marked as read",
  "data": {
    "id": "uuid",
    "is_read": true
  }
}
```

**Flutter Implementation:**
```dart
Future<void> markNotificationAsRead(String notificationId) async {
  await dio.put('/notifications/$notificationId/read');
}
```

---

### 44. Mark All Notifications as Read

**Endpoint:** `PUT /notifications/read-all`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "All notifications marked as read"
}
```

**Flutter Implementation:**
```dart
Future<void> markAllNotificationsAsRead() async {
  await dio.put('/notifications/read-all');
}
```

---

### 45. Delete Notification

**Endpoint:** `DELETE /notifications/{id}`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "message": "Notification deleted successfully"
}
```

**Flutter Implementation:**
```dart
Future<void> deleteNotification(String notificationId) async {
  await dio.delete('/notifications/$notificationId');
}
```

---

## 💳 Payments

### 46. Process Payment

**Endpoint:** `POST /payments/process`  
**Auth Required:** Yes

**Request Body:**
```json
{
  "order_id": "uuid (required)",
  "payment_method": "string (required)",
  "payment_gateway_response": "object (optional)"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Payment processed successfully",
  "data": {
    "id": "payment_uuid",
    "order_id": "uuid",
    "payment_method": "Bank Transfer",
    "amount": "24013000.00",
    "status": "completed",
    "payment_date": "timestamp"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> processPayment({
  required String orderId,
  required String paymentMethod,
  Map<String, dynamic>? gatewayResponse,
}) async {
  final response = await dio.post(
    '/payments/process',
    data: {
      'order_id': orderId,
      'payment_method': paymentMethod,
      if (gatewayResponse != null) 
        'payment_gateway_response': gatewayResponse,
    },
  );
  return response.data['data'];
}
```

---

### 47. Check Payment Status

**Endpoint:** `GET /payments/{id}/status`  
**Auth Required:** Yes

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": "payment_uuid",
    "order_id": "uuid",
    "status": "completed",
    "amount": "24013000.00",
    "payment_method": "Bank Transfer",
    "payment_date": "timestamp"
  }
}
```

**Flutter Implementation:**
```dart
Future<Map<String, dynamic>> checkPaymentStatus(String paymentId) async {
  final response = await dio.get('/payments/$paymentId/status');
  return response.data['data'];
}
```

---

### 48. Payment Webhook

**Endpoint:** `POST /payments/webhook`  
**Auth Required:** No (verified with signature)

**Request Body:**
```json
{
  "payment_id": "string",
  "order_id": "uuid",
  "status": "string (completed, failed, pending)"
}
```

**Note:** Endpoint ini untuk payment gateway callback, biasanya tidak dipanggil langsung dari Flutter app.

---

## 🎨 Banners

### 49. Get Active Banners

**Endpoint:** `GET /banners`  
**Auth Required:** No

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "title": "Flash Sale",
      "image": "http://localhost:8000/storage/banners/flash-sale.jpg",
      "link": "/products?category=electronics",
      "is_active": true,
      "order": 1,
      "created_at": "timestamp"
    }
  ]
}
```

**Flutter Implementation:**
```dart
Future<List<Map<String, dynamic>>> getBanners() async {
  final response = await dio.get('/banners');
  return List<Map<String, dynamic>>.from(response.data['data']);
}
```

---

## ⚠️ Error Responses

### Validation Error (422)
```json
{
  "success": false,
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### Unauthorized (401)
```json
{
  "success": false,
  "message": "Unauthenticated."
}
```

### Forbidden (403)
```json
{
  "success": false,
  "message": "You do not have permission to perform this action."
}
```

### Not Found (404)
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

---

## 📝 Notes

### Date & Time Format
Semua timestamp menggunakan format ISO 8601:
```
2024-12-19T08:30:00.000000Z
```

### Decimal Format
Semua nilai currency dalam format string dengan 2 desimal:
```
"12999000.00"
```

### Boolean Values
API dapat mengembalikan boolean sebagai:
- `true`/`false` (boolean)
- `1`/`0` (integer)
- `"1"`/`"0"` (string)

Selalu parse dengan hati-hati di Flutter.

### Pagination
Response dengan pagination mengikuti struktur:
```json
{
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 100,
    "totalPages": 10
  }
}
```

---

## 🔧 Complete Dio Setup

```dart
import 'package:dio/dio.dart';
import 'package:shared_preferences/shared_preferences.dart';

class DioClient {
  static final DioClient _instance = DioClient._internal();
  late Dio dio;

  factory DioClient() => _instance;

  DioClient._internal() {
    dio = Dio(BaseOptions(
      baseUrl: 'http://your-server:8000/api',
      connectTimeout: Duration(seconds: 30),
      receiveTimeout: Duration(seconds: 30),
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
    ));

    // Add Authorization header
    dio.interceptors.add(InterceptorsWrapper(
      onRequest: (options, handler) async {
        final prefs = await SharedPreferences.getInstance();
        final token = prefs.getString('access_token');
        if (token != null) {
          options.headers['Authorization'] = 'Bearer $token';
        }
        return handler.next(options);
      },
      onError: (error, handler) async {
        if (error.response?.statusCode == 401) {
          // Clear token and redirect to login
          final prefs = await SharedPreferences.getInstance();
          await prefs.remove('access_token');
        }
        return handler.next(error);
      },
    ));

    // Logger (optional)
    dio.interceptors.add(LogInterceptor(
      requestBody: true,
      responseBody: true,
    ));
  }
}
```

---

**Total Endpoints: 49**

- Authentication: 6 endpoints
- User Management: 4 endpoints
- Categories: 3 endpoints
- Products: 5 endpoints
- Shopping Cart: 5 endpoints
- Addresses: 6 endpoints
- Orders: 5 endpoints
- Reviews: 4 endpoints
- Favorites: 3 endpoints
- Notifications: 4 endpoints
- Payments: 3 endpoints
- Banners: 1 endpoint

---

**Made with ❤️ for Flutter Developers**

Last Updated: 2024-12-19
