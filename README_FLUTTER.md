# 📱 Flutter Integration Guide

Dokumentasi lengkap untuk mengintegrasikan Laravel E-Commerce REST API dengan aplikasi Flutter.

---

## 🎯 Overview

Project ini adalah REST API backend untuk aplikasi E-Commerce yang dibangun dengan Laravel 10 dan Laravel Passport untuk OAuth2 authentication. API ini dirancang khusus untuk dikonsumsi oleh aplikasi mobile Flutter dengan fitur-fitur lengkap seperti:

- ✅ Authentication & Authorization (Register, Login, Logout)
- ✅ User Profile Management
- ✅ Product Catalog dengan filter & search
- ✅ Shopping Cart Management
- ✅ Multiple Address Management
- ✅ Order & Checkout Flow
- ✅ Payment Processing
- ✅ Product Reviews & Ratings
- ✅ Favorites/Wishlist
- ✅ Push Notifications
- ✅ Order Tracking

---

## 📚 Dokumentasi

Project ini memiliki 4 dokumentasi lengkap untuk memudahkan development Flutter:

### 1. 🚀 [FLUTTER_QUICKSTART.md](./FLUTTER_QUICKSTART.md)
**Quick Start Guide - Setup dalam 10 menit**

Panduan cepat untuk memulai integration:
- Setup project Flutter
- Install dependencies
- Konfigurasi API client
- Implementasi login screen
- Testing pertama kali

**Mulai dari sini jika Anda baru memulai!**

### 2. 📖 [FLUTTER_API_DOCUMENTATION.md](./FLUTTER_API_DOCUMENTATION.md)
**Complete Flutter Documentation**

Dokumentasi lengkap mencakup:
- Dio client setup & configuration
- Model classes (User, Product, Cart, Order, dll)
- Service classes untuk semua endpoint
- Error handling
- Best practices
- Contoh implementasi dengan Provider/State Management
- Image upload handling
- Pagination helper

**Baca ini untuk implementasi production-ready!**

### 3. 📋 [API_RESPONSE_EXAMPLES.md](./API_RESPONSE_EXAMPLES.md)
**All API Response Examples**

Contoh lengkap response dari setiap endpoint:
- Request format
- Response structure
- Success responses
- Error responses
- Pagination examples

**Perfect untuk reference saat coding!**

### 4. 🔧 [API_DOCUMENTATION.md](./API_DOCUMENTATION.md)
**Laravel API Documentation**

Dokumentasi teknis API:
- Semua endpoints
- HTTP methods
- Parameters
- Headers
- Database schema

**Untuk memahami API secara detail!**

---

## 🏃 Quick Start

### Prasyarat

- Flutter SDK (3.0+)
- Dart (3.0+)
- Laravel API Server running
- Android Studio / VS Code
- Emulator atau Physical Device

### Installation dalam 3 langkah:

#### 1. Clone & Setup Laravel API

```bash
# Clone repository
git clone <repository-url>
cd restapi-kede

# Install dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate --seed

# Generate Passport keys
php artisan passport:install

# Start server
php artisan serve
```

Server akan berjalan di: `http://localhost:8000`

#### 2. Setup Flutter Project

```bash
# Create new Flutter project
flutter create my_ecommerce_app
cd my_ecommerce_app

# Add dependencies to pubspec.yaml
# dio: ^5.4.0
# provider: ^6.1.1
# shared_preferences: ^2.2.2
# image_picker: ^1.0.5

flutter pub get
```

#### 3. Copy Integration Files

Ikuti panduan lengkap di [FLUTTER_QUICKSTART.md](./FLUTTER_QUICKSTART.md) untuk copy files:
- API Configuration
- Dio Client
- Auth Service
- Login Screen
- Main.dart setup

---

## 🔌 API Endpoints Overview

### Public Endpoints (No Auth Required)

```dart
// Authentication
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/forgot-password
POST   /api/auth/reset-password

// Categories
GET    /api/categories
GET    /api/categories/{id}
GET    /api/categories/{id}/products

// Products
GET    /api/products
GET    /api/products/{id}
GET    /api/products/search
GET    /api/products/popular
GET    /api/products/deals

// Banners
GET    /api/banners
```

### Protected Endpoints (Auth Required)

```dart
// User Profile
GET    /api/users/profile
PUT    /api/users/profile
PUT    /api/users/password
POST   /api/users/profile-image

// Cart
GET    /api/cart
POST   /api/cart/items
PUT    /api/cart/items/{id}
DELETE /api/cart/items/{id}
DELETE /api/cart

// Addresses
GET    /api/addresses
POST   /api/addresses
GET    /api/addresses/{id}
PUT    /api/addresses/{id}
DELETE /api/addresses/{id}
PUT    /api/addresses/{id}/default

// Orders
GET    /api/orders
POST   /api/orders
GET    /api/orders/{id}
PUT    /api/orders/{id}/cancel
GET    /api/orders/{id}/track

// Reviews
GET    /api/products/{productId}/reviews
POST   /api/orders/{orderId}/reviews
PUT    /api/reviews/{id}
DELETE /api/reviews/{id}

// Favorites
GET    /api/favorites
POST   /api/favorites
DELETE /api/favorites/{productId}

// Notifications
GET    /api/notifications
PUT    /api/notifications/{id}/read
PUT    /api/notifications/read-all
DELETE /api/notifications/{id}

// Payments
POST   /api/payments/process
GET    /api/payments/{id}/status
```

---

## 💻 Code Examples

### Login

```dart
final authService = AuthService();

try {
  final data = await authService.login(
    email: 'user@example.com',
    password: 'password123',
  );
  
  print('Logged in as: ${data['user']['name']}');
  print('Token: ${data['access_token']}');
} catch (e) {
  print('Error: $e');
}
```

### Get Products

```dart
final productService = ProductService();

try {
  final result = await productService.getProducts(
    page: 1,
    limit: 10,
    sort: 'newest',
  );
  
  List<Product> products = result['products'];
  print('Found ${products.length} products');
} catch (e) {
  print('Error: $e');
}
```

### Add to Cart

```dart
final cartService = CartService();

try {
  await cartService.addItem(
    productId: 'prod-001',
    quantity: 2,
  );
  
  print('Item added to cart!');
} catch (e) {
  print('Error: $e');
}
```

### Checkout

```dart
final orderService = OrderService();

try {
  final order = await orderService.createOrder(
    addressId: 'addr-001',
    paymentMethod: 'Bank Transfer',
    deliveryFee: 15000,
    discount: 0,
  );
  
  print('Order created: ${order.orderNumber}');
} catch (e) {
  print('Error: $e');
}
```

---

## 🎨 Response Format

### Success Response

```json
{
  "success": true,
  "message": "Success message",
  "data": { ... }
}
```

### Success with Pagination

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

### Error Response

```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    "field": ["Error detail"]
  }
}
```

---

## 🔐 Authentication

API menggunakan **Bearer Token Authentication** dengan Laravel Passport.

### Cara Kerja:

1. **Register/Login** → Dapatkan `access_token`
2. **Simpan token** di SharedPreferences/SecureStorage
3. **Kirim token** di setiap request: `Authorization: Bearer {token}`
4. **Refresh token** jika expired

### Implementation:

```dart
// Dio Interceptor automatically adds token
dio.interceptors.add(
  InterceptorsWrapper(
    onRequest: (options, handler) async {
      final token = await _getToken();
      if (token != null) {
        options.headers['Authorization'] = 'Bearer $token';
      }
      return handler.next(options);
    },
  ),
);
```

---

## 📱 Testing

### Test dengan Emulator Android

```dart
// lib/config/api_config.dart
static const String baseUrl = 'http://10.0.2.2:8000/api';
```

### Test dengan iOS Simulator

```dart
static const String baseUrl = 'http://localhost:8000/api';
```

### Test dengan Physical Device

1. Cek IP address laptop Anda:
   ```bash
   # Windows
   ipconfig
   
   # Mac/Linux
   ifconfig
   ```

2. Update API config:
   ```dart
   static const String baseUrl = 'http://192.168.1.100:8000/api';
   ```

3. Pastikan device dan laptop di WiFi yang sama

### Test Data

```
Email: test@example.com
Password: password123
```

Atau gunakan Seeder untuk generate test data:
```bash
php artisan db:seed
```

---

## 🛠️ Tools & Resources

### Recommended Tools

- **Postman**: Test API endpoints
  - Import: `POSTMAN_COLLECTION.json`
- **Android Studio**: Untuk Android development
- **Xcode**: Untuk iOS development (Mac only)
- **VS Code**: Lightweight editor with Flutter extension

### Useful Packages

```yaml
dependencies:
  # HTTP Client
  dio: ^5.4.0
  
  # State Management
  provider: ^6.1.1
  flutter_riverpod: ^2.4.9
  flutter_bloc: ^8.1.3
  
  # Local Storage
  shared_preferences: ^2.2.2
  flutter_secure_storage: ^9.0.0
  hive: ^2.2.3
  
  # Image Handling
  image_picker: ^1.0.5
  cached_network_image: ^3.3.0
  
  # UI Components
  flutter_svg: ^2.0.9
  shimmer: ^3.0.0
  pull_to_refresh: ^2.0.0
  
  # Utils
  intl: ^0.18.1
  uuid: ^4.2.1
```

---

## 🐛 Common Issues & Solutions

### 1. Connection Timeout

**Problem:** `DioException: Connection timeout`

**Solution:**
- Check Laravel server is running: `php artisan serve`
- Verify API URL in `api_config.dart`
- Check firewall settings
- Ensure device and laptop on same WiFi

### 2. 401 Unauthorized

**Problem:** `Unauthorized` error on protected endpoints

**Solution:**
- Verify token is saved after login
- Check token is sent in Authorization header
- Try logout and login again

### 3. CORS Error (Web)

**Problem:** CORS policy error when testing on web

**Solution:** Update Laravel `config/cors.php`:
```php
'allowed_origins' => ['*'],
```

### 4. Certificate Error

**Problem:** SSL/Certificate verification error

**Solution:** For development only:
```dart
dio.httpClientAdapter = IOHttpClientAdapter()
  ..onHttpClientCreate = (client) {
    client.badCertificateCallback = (cert, host, port) => true;
    return client;
  };
```

### 5. Image Upload Failed

**Problem:** Images not uploading

**Solution:**
- Check file size (max 2MB)
- Use `multipart/form-data` content type
- Verify storage permissions

---

## 🚀 Production Checklist

Sebelum publish ke production:

- [ ] Ganti API URL ke production server
- [ ] Implement proper error handling
- [ ] Add loading states di semua screens
- [ ] Implement token refresh logic
- [ ] Add offline caching
- [ ] Setup Firebase Cloud Messaging (notifications)
- [ ] Implement analytics
- [ ] Add crash reporting (Sentry/Firebase Crashlytics)
- [ ] Optimize images
- [ ] Test di berbagai devices & screen sizes
- [ ] Security review (secure storage untuk sensitive data)
- [ ] Performance testing
- [ ] Add app icons & splash screen

---

## 📞 Support & Contact

### Dokumentasi Files:
1. **FLUTTER_QUICKSTART.md** - Quick start guide
2. **FLUTTER_API_DOCUMENTATION.md** - Complete Flutter docs
3. **API_RESPONSE_EXAMPLES.md** - Response examples
4. **API_DOCUMENTATION.md** - API technical docs

### Need Help?

Jika mengalami masalah:
1. Check dokumentasi terkait
2. Review code examples
3. Test dengan Postman terlebih dahulu
4. Check Laravel logs: `storage/logs/laravel.log`
5. Enable debug mode di Dio untuk see requests/responses

---

## 🎯 Roadmap

### Features Coming Soon:
- [ ] Social Login (Google, Facebook)
- [ ] Real-time Chat dengan admin
- [ ] Live tracking dengan Google Maps
- [ ] QR Code scanning
- [ ] Barcode scanner
- [ ] Multi-language support
- [ ] Dark mode
- [ ] Promo codes & vouchers
- [ ] Product recommendations
- [ ] Advanced search filters

---

## 📄 License

This project is open-source and available under the MIT License.

---

## 👏 Credits

Built with:
- **Laravel 10** - PHP Framework
- **Laravel Passport** - OAuth2 Authentication
- **Flutter** - Mobile Framework
- **Dio** - HTTP Client for Flutter

---

**Made with ❤️ for Flutter Developers**

**Happy Coding! 🚀**

---

## Quick Links

- 🚀 [Quick Start Guide](./FLUTTER_QUICKSTART.md)
- 📖 [Complete Flutter Documentation](./FLUTTER_API_DOCUMENTATION.md)
- 📋 [API Response Examples](./API_RESPONSE_EXAMPLES.md)
- 🔧 [API Technical Documentation](./API_DOCUMENTATION.md)
- 📮 [Postman Collection](./POSTMAN_COLLECTION.json)
