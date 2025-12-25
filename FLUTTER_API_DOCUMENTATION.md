# Flutter API Documentation

Dokumentasi lengkap untuk mengintegrasikan API Laravel E-Commerce dengan aplikasi Flutter.

## 📋 Daftar Isi

- [Setup & Konfigurasi](#setup--konfigurasi)
- [Authentication](#authentication)
- [Model Classes](#model-classes)
- [API Services](#api-services)
- [Error Handling](#error-handling)
- [Contoh Penggunaan](#contoh-penggunaan)
- [Best Practices](#best-practices)

---

## 🚀 Setup & Konfigurasi

### 1. Tambahkan Dependencies di `pubspec.yaml`

```yaml
dependencies:
  flutter:
    sdk: flutter
  
  # HTTP Client
  dio: ^5.4.0
  
  # State Management (pilih salah satu)
  provider: ^6.1.1
  # atau
  # riverpod: ^2.4.9
  # atau
  # bloc: ^8.1.3
  
  # Local Storage untuk token
  shared_preferences: ^2.2.2
  flutter_secure_storage: ^9.0.0
  
  # Image Picker (untuk upload foto)
  image_picker: ^1.0.5
  
  # JSON serialization
  json_annotation: ^4.8.1

dev_dependencies:
  build_runner: ^2.4.7
  json_serializable: ^6.7.1
```

### 2. Base API Configuration

Buat file `lib/config/api_config.dart`:

```dart
class ApiConfig {
  // Ganti dengan URL server Anda
  static const String baseUrl = 'http://localhost:8000/api';
  
  // Atau untuk testing dari emulator Android
  // static const String baseUrl = 'http://10.0.2.2:8000/api';
  
  // Atau untuk testing dari device fisik
  // static const String baseUrl = 'http://192.168.1.100:8000/api';
  
  static const int connectTimeout = 30000;
  static const int receiveTimeout = 30000;
}
```

### 3. Dio Client Setup

Buat file `lib/services/dio_client.dart`:

```dart
import 'package:dio/dio.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../config/api_config.dart';

class DioClient {
  static final DioClient _instance = DioClient._internal();
  late Dio dio;

  factory DioClient() {
    return _instance;
  }

  DioClient._internal() {
    dio = Dio(
      BaseOptions(
        baseUrl: ApiConfig.baseUrl,
        connectTimeout: Duration(milliseconds: ApiConfig.connectTimeout),
        receiveTimeout: Duration(milliseconds: ApiConfig.receiveTimeout),
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
      ),
    );

    // Add interceptors
    dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) async {
          // Add token to header
          final token = await _getToken();
          if (token != null) {
            options.headers['Authorization'] = 'Bearer $token';
          }
          return handler.next(options);
        },
        onResponse: (response, handler) {
          return handler.next(response);
        },
        onError: (DioException error, handler) async {
          if (error.response?.statusCode == 401) {
            // Token expired, try refresh or logout
            await _handleUnauthorized();
          }
          return handler.next(error);
        },
      ),
    );

    // Logger interceptor (optional, untuk debugging)
    dio.interceptors.add(LogInterceptor(
      requestBody: true,
      responseBody: true,
    ));
  }

  Future<String?> _getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('access_token');
  }

  Future<void> _handleUnauthorized() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
    // Navigate to login screen
    // You can use a navigation service or event bus here
  }
}
```

---

## 🔐 Authentication

### Auth Models

Buat file `lib/models/user.dart`:

```dart
class User {
  final String id;
  final String name;
  final String email;
  final String? phone;
  final String? profileImage;
  final DateTime createdAt;
  final DateTime updatedAt;

  User({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    this.profileImage,
    required this.createdAt,
    required this.updatedAt,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      phone: json['phone'],
      profileImage: json['profile_image'],
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'profile_image': profileImage,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
    };
  }
}
```

Buat file `lib/models/auth_response.dart`:

```dart
import 'user.dart';

class AuthResponse {
  final bool success;
  final String message;
  final User user;
  final String accessToken;
  final String tokenType;

  AuthResponse({
    required this.success,
    required this.message,
    required this.user,
    required this.accessToken,
    required this.tokenType,
  });

  factory AuthResponse.fromJson(Map<String, dynamic> json) {
    return AuthResponse(
      success: json['success'],
      message: json['message'],
      user: User.fromJson(json['data']['user']),
      accessToken: json['data']['access_token'],
      tokenType: json['data']['token_type'],
    );
  }
}
```

### Auth Service

Buat file `lib/services/auth_service.dart`:

```dart
import 'package:dio/dio.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/auth_response.dart';
import '../models/user.dart';
import 'dio_client.dart';

class AuthService {
  final Dio _dio = DioClient().dio;

  // Register
  Future<AuthResponse> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
    String? phone,
  }) async {
    try {
      final response = await _dio.post(
        '/auth/register',
        data: {
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
          if (phone != null) 'phone': phone,
        },
      );

      final authResponse = AuthResponse.fromJson(response.data);
      await _saveToken(authResponse.accessToken);
      return authResponse;
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Login
  Future<AuthResponse> login({
    required String email,
    required String password,
  }) async {
    try {
      final response = await _dio.post(
        '/auth/login',
        data: {
          'email': email,
          'password': password,
        },
      );

      final authResponse = AuthResponse.fromJson(response.data);
      await _saveToken(authResponse.accessToken);
      return authResponse;
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Logout
  Future<void> logout() async {
    try {
      await _dio.post('/auth/logout');
      await _clearToken();
    } on DioException catch (e) {
      // Even if API call fails, clear local token
      await _clearToken();
      throw _handleError(e);
    }
  }

  // Refresh Token
  Future<AuthResponse> refreshToken() async {
    try {
      final response = await _dio.post('/auth/refresh-token');
      final authResponse = AuthResponse.fromJson(response.data);
      await _saveToken(authResponse.accessToken);
      return authResponse;
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Forgot Password
  Future<void> forgotPassword({required String email}) async {
    try {
      await _dio.post(
        '/auth/forgot-password',
        data: {'email': email},
      );
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Reset Password
  Future<void> resetPassword({
    required String token,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      await _dio.post(
        '/auth/reset-password',
        data: {
          'token': token,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
        },
      );
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Helper methods
  Future<void> _saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('access_token', token);
  }

  Future<void> _clearToken() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('access_token');
  }

  Future<bool> isLoggedIn() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.containsKey('access_token');
  }

  String _handleError(DioException error) {
    if (error.response != null) {
      final data = error.response!.data;
      if (data is Map<String, dynamic> && data.containsKey('message')) {
        return data['message'];
      }
    }
    return 'Network error. Please try again.';
  }
}
```

---

## 📦 Model Classes

### Product Model

Buat file `lib/models/product.dart`:

```dart
class Product {
  final String id;
  final String categoryId;
  final String name;
  final String description;
  final double price;
  final double? discountPrice;
  final String unit;
  final int stock;
  final List<String> images;
  final bool isAvailable;
  final double rating;
  final int reviewCount;
  final DateTime createdAt;
  final DateTime updatedAt;

  Product({
    required this.id,
    required this.categoryId,
    required this.name,
    required this.description,
    required this.price,
    this.discountPrice,
    required this.unit,
    required this.stock,
    required this.images,
    required this.isAvailable,
    required this.rating,
    required this.reviewCount,
    required this.createdAt,
    required this.updatedAt,
  });

  factory Product.fromJson(Map<String, dynamic> json) {
    return Product(
      id: json['id'],
      categoryId: json['category_id'],
      name: json['name'],
      description: json['description'],
      price: double.parse(json['price'].toString()),
      discountPrice: json['discount_price'] != null
          ? double.parse(json['discount_price'].toString())
          : null,
      unit: json['unit'],
      stock: json['stock'],
      images: List<String>.from(json['images'] ?? []),
      isAvailable: json['is_available'] == 1 || json['is_available'] == true,
      rating: double.parse(json['rating'].toString()),
      reviewCount: json['review_count'],
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }

  double get finalPrice => discountPrice ?? price;
  
  bool get hasDiscount => discountPrice != null && discountPrice! < price;
  
  int get discountPercentage {
    if (!hasDiscount) return 0;
    return (((price - discountPrice!) / price) * 100).round();
  }
}
```

### Category Model

Buat file `lib/models/category.dart`:

```dart
class Category {
  final String id;
  final String name;
  final String? description;
  final String? image;
  final bool isActive;
  final DateTime createdAt;

  Category({
    required this.id,
    required this.name,
    this.description,
    this.image,
    required this.isActive,
    required this.createdAt,
  });

  factory Category.fromJson(Map<String, dynamic> json) {
    return Category(
      id: json['id'],
      name: json['name'],
      description: json['description'],
      image: json['image'],
      isActive: json['is_active'] == 1 || json['is_active'] == true,
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
```

### Cart Models

Buat file `lib/models/cart.dart`:

```dart
import 'product.dart';

class CartItem {
  final String id;
  final String cartId;
  final String productId;
  final int quantity;
  final double price;
  final double subtotal;
  final Product product;

  CartItem({
    required this.id,
    required this.cartId,
    required this.productId,
    required this.quantity,
    required this.price,
    required this.subtotal,
    required this.product,
  });

  factory CartItem.fromJson(Map<String, dynamic> json) {
    return CartItem(
      id: json['id'],
      cartId: json['cart_id'],
      productId: json['product_id'],
      quantity: json['quantity'],
      price: double.parse(json['price'].toString()),
      subtotal: double.parse(json['subtotal'].toString()),
      product: Product.fromJson(json['product']),
    );
  }
}

class Cart {
  final String id;
  final String userId;
  final double totalAmount;
  final DateTime updatedAt;
  final List<CartItem> items;

  Cart({
    required this.id,
    required this.userId,
    required this.totalAmount,
    required this.updatedAt,
    required this.items,
  });

  factory Cart.fromJson(Map<String, dynamic> json) {
    return Cart(
      id: json['id'],
      userId: json['user_id'],
      totalAmount: double.parse(json['total_amount'].toString()),
      updatedAt: DateTime.parse(json['updated_at']),
      items: (json['items'] as List)
          .map((item) => CartItem.fromJson(item))
          .toList(),
    );
  }

  int get itemCount => items.fold(0, (sum, item) => sum + item.quantity);
}
```

### Address Model

Buat file `lib/models/address.dart`:

```dart
class Address {
  final String id;
  final String userId;
  final String label;
  final String recipientName;
  final String phone;
  final String fullAddress;
  final String city;
  final String province;
  final String postalCode;
  final double? latitude;
  final double? longitude;
  final bool isDefault;
  final DateTime createdAt;

  Address({
    required this.id,
    required this.userId,
    required this.label,
    required this.recipientName,
    required this.phone,
    required this.fullAddress,
    required this.city,
    required this.province,
    required this.postalCode,
    this.latitude,
    this.longitude,
    required this.isDefault,
    required this.createdAt,
  });

  factory Address.fromJson(Map<String, dynamic> json) {
    return Address(
      id: json['id'],
      userId: json['user_id'],
      label: json['label'],
      recipientName: json['recipient_name'],
      phone: json['phone'],
      fullAddress: json['full_address'],
      city: json['city'],
      province: json['province'],
      postalCode: json['postal_code'],
      latitude: json['latitude'] != null
          ? double.parse(json['latitude'].toString())
          : null,
      longitude: json['longitude'] != null
          ? double.parse(json['longitude'].toString())
          : null,
      isDefault: json['is_default'] == 1 || json['is_default'] == true,
      createdAt: DateTime.parse(json['created_at']),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'label': label,
      'recipient_name': recipientName,
      'phone': phone,
      'full_address': fullAddress,
      'city': city,
      'province': province,
      'postal_code': postalCode,
      'latitude': latitude,
      'longitude': longitude,
      'is_default': isDefault,
    };
  }
}
```

### Order Models

Buat file `lib/models/order.dart`:

```dart
import 'address.dart';

class OrderItem {
  final String id;
  final String orderId;
  final String productId;
  final String productName;
  final int quantity;
  final double price;
  final double subtotal;

  OrderItem({
    required this.id,
    required this.orderId,
    required this.productId,
    required this.productName,
    required this.quantity,
    required this.price,
    required this.subtotal,
  });

  factory OrderItem.fromJson(Map<String, dynamic> json) {
    return OrderItem(
      id: json['id'],
      orderId: json['order_id'],
      productId: json['product_id'],
      productName: json['product_name'],
      quantity: json['quantity'],
      price: double.parse(json['price'].toString()),
      subtotal: double.parse(json['subtotal'].toString()),
    );
  }
}

class Order {
  final String id;
  final String userId;
  final String orderNumber;
  final String addressId;
  final double subtotal;
  final double deliveryFee;
  final double discount;
  final double totalAmount;
  final String paymentMethod;
  final String paymentStatus;
  final String orderStatus;
  final String? notes;
  final DateTime createdAt;
  final DateTime updatedAt;
  final Address? address;
  final List<OrderItem> items;

  Order({
    required this.id,
    required this.userId,
    required this.orderNumber,
    required this.addressId,
    required this.subtotal,
    required this.deliveryFee,
    required this.discount,
    required this.totalAmount,
    required this.paymentMethod,
    required this.paymentStatus,
    required this.orderStatus,
    this.notes,
    required this.createdAt,
    required this.updatedAt,
    this.address,
    required this.items,
  });

  factory Order.fromJson(Map<String, dynamic> json) {
    return Order(
      id: json['id'],
      userId: json['user_id'],
      orderNumber: json['order_number'],
      addressId: json['address_id'],
      subtotal: double.parse(json['subtotal'].toString()),
      deliveryFee: double.parse(json['delivery_fee'].toString()),
      discount: double.parse(json['discount'].toString()),
      totalAmount: double.parse(json['total_amount'].toString()),
      paymentMethod: json['payment_method'],
      paymentStatus: json['payment_status'],
      orderStatus: json['order_status'],
      notes: json['notes'],
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
      address: json['address'] != null
          ? Address.fromJson(json['address'])
          : null,
      items: (json['items'] as List)
          .map((item) => OrderItem.fromJson(item))
          .toList(),
    );
  }
}
```

---

## 🛠️ API Services

### Product Service

Buat file `lib/services/product_service.dart`:

```dart
import 'package:dio/dio.dart';
import '../models/product.dart';
import 'dio_client.dart';

class ProductService {
  final Dio _dio = DioClient().dio;

  // Get all products with filters
  Future<Map<String, dynamic>> getProducts({
    int page = 1,
    int limit = 10,
    String? sort,
    double? minPrice,
    double? maxPrice,
    String? categoryId,
    String? search,
  }) async {
    try {
      final queryParams = <String, dynamic>{
        'page': page,
        'limit': limit,
        if (sort != null) 'sort': sort,
        if (minPrice != null) 'minPrice': minPrice,
        if (maxPrice != null) 'maxPrice': maxPrice,
        if (categoryId != null) 'category': categoryId,
        if (search != null) 'search': search,
      };

      final response = await _dio.get('/products', queryParameters: queryParams);
      
      return {
        'products': (response.data['data'] as List)
            .map((json) => Product.fromJson(json))
            .toList(),
        'pagination': response.data['pagination'],
      };
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Get product detail
  Future<Product> getProductDetail(String productId) async {
    try {
      final response = await _dio.get('/products/$productId');
      return Product.fromJson(response.data['data']);
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Search products
  Future<List<Product>> searchProducts({
    required String query,
    int page = 1,
    int limit = 10,
  }) async {
    try {
      final response = await _dio.get(
        '/products/search',
        queryParameters: {
          'q': query,
          'page': page,
          'limit': limit,
        },
      );

      return (response.data['data'] as List)
          .map((json) => Product.fromJson(json))
          .toList();
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Get popular products
  Future<List<Product>> getPopularProducts() async {
    try {
      final response = await _dio.get('/products/popular');
      return (response.data['data'] as List)
          .map((json) => Product.fromJson(json))
          .toList();
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Get products with deals
  Future<List<Product>> getDeals() async {
    try {
      final response = await _dio.get('/products/deals');
      return (response.data['data'] as List)
          .map((json) => Product.fromJson(json))
          .toList();
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  String _handleError(DioException error) {
    if (error.response != null) {
      final data = error.response!.data;
      if (data is Map<String, dynamic> && data.containsKey('message')) {
        return data['message'];
      }
    }
    return 'Network error. Please try again.';
  }
}
```

### Cart Service

Buat file `lib/services/cart_service.dart`:

```dart
import 'package:dio/dio.dart';
import '../models/cart.dart';
import 'dio_client.dart';

class CartService {
  final Dio _dio = DioClient().dio;

  // Get cart
  Future<Cart> getCart() async {
    try {
      final response = await _dio.get('/cart');
      return Cart.fromJson(response.data['data']);
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Add item to cart
  Future<Cart> addItem({
    required String productId,
    required int quantity,
  }) async {
    try {
      final response = await _dio.post(
        '/cart/items',
        data: {
          'product_id': productId,
          'quantity': quantity,
        },
      );
      return Cart.fromJson(response.data['data']);
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Update cart item
  Future<Cart> updateItem({
    required String itemId,
    required int quantity,
  }) async {
    try {
      final response = await _dio.put(
        '/cart/items/$itemId',
        data: {'quantity': quantity},
      );
      return Cart.fromJson(response.data['data']);
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Remove item from cart
  Future<void> removeItem(String itemId) async {
    try {
      await _dio.delete('/cart/items/$itemId');
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Clear cart
  Future<void> clearCart() async {
    try {
      await _dio.delete('/cart');
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  String _handleError(DioException error) {
    if (error.response != null) {
      final data = error.response!.data;
      if (data is Map<String, dynamic> && data.containsKey('message')) {
        return data['message'];
      }
    }
    return 'Network error. Please try again.';
  }
}
```

### Order Service

Buat file `lib/services/order_service.dart`:

```dart
import 'package:dio/dio.dart';
import '../models/order.dart';
import 'dio_client.dart';

class OrderService {
  final Dio _dio = DioClient().dio;

  // Get orders
  Future<Map<String, dynamic>> getOrders({
    int page = 1,
    int limit = 10,
    String? status,
    DateTime? startDate,
    DateTime? endDate,
  }) async {
    try {
      final queryParams = <String, dynamic>{
        'page': page,
        'limit': limit,
        if (status != null) 'status': status,
        if (startDate != null) 'startDate': startDate.toIso8601String().split('T')[0],
        if (endDate != null) 'endDate': endDate.toIso8601String().split('T')[0],
      };

      final response = await _dio.get('/orders', queryParameters: queryParams);
      
      return {
        'orders': (response.data['data'] as List)
            .map((json) => Order.fromJson(json))
            .toList(),
        'pagination': response.data['pagination'],
      };
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Get order detail
  Future<Order> getOrderDetail(String orderId) async {
    try {
      final response = await _dio.get('/orders/$orderId');
      return Order.fromJson(response.data['data']);
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Create order (checkout)
  Future<Order> createOrder({
    required String addressId,
    required String paymentMethod,
    required double deliveryFee,
    double discount = 0,
  }) async {
    try {
      final response = await _dio.post(
        '/orders',
        data: {
          'address_id': addressId,
          'payment_method': paymentMethod,
          'delivery_fee': deliveryFee,
          'discount': discount,
        },
      );
      return Order.fromJson(response.data['data']);
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Cancel order
  Future<Order> cancelOrder(String orderId) async {
    try {
      final response = await _dio.put('/orders/$orderId/cancel');
      return Order.fromJson(response.data['data']);
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  // Track order
  Future<Map<String, dynamic>> trackOrder(String orderId) async {
    try {
      final response = await _dio.get('/orders/$orderId/track');
      return response.data['data'];
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  String _handleError(DioException error) {
    if (error.response != null) {
      final data = error.response!.data;
      if (data is Map<String, dynamic> && data.containsKey('message')) {
        return data['message'];
      }
    }
    return 'Network error. Please try again.';
  }
}
```

---

## ⚠️ Error Handling

Buat file `lib/utils/api_exception.dart`:

```dart
class ApiException implements Exception {
  final String message;
  final int? statusCode;
  final Map<String, dynamic>? errors;

  ApiException({
    required this.message,
    this.statusCode,
    this.errors,
  });

  @override
  String toString() => message;
}
```

Buat file `lib/utils/error_handler.dart`:

```dart
import 'package:dio/dio.dart';
import 'api_exception.dart';

class ErrorHandler {
  static ApiException handle(dynamic error) {
    if (error is DioException) {
      switch (error.type) {
        case DioExceptionType.connectionTimeout:
        case DioExceptionType.sendTimeout:
        case DioExceptionType.receiveTimeout:
          return ApiException(
            message: 'Connection timeout. Please check your internet connection.',
          );

        case DioExceptionType.badResponse:
          return _handleBadResponse(error.response!);

        case DioExceptionType.cancel:
          return ApiException(message: 'Request cancelled');

        default:
          return ApiException(
            message: 'Network error. Please try again.',
          );
      }
    }

    return ApiException(message: error.toString());
  }

  static ApiException _handleBadResponse(Response response) {
    final data = response.data;
    
    if (data is Map<String, dynamic>) {
      return ApiException(
        message: data['message'] ?? 'An error occurred',
        statusCode: response.statusCode,
        errors: data['errors'],
      );
    }

    switch (response.statusCode) {
      case 400:
        return ApiException(
          message: 'Bad request',
          statusCode: 400,
        );
      case 401:
        return ApiException(
          message: 'Unauthorized. Please login again.',
          statusCode: 401,
        );
      case 403:
        return ApiException(
          message: 'Forbidden',
          statusCode: 403,
        );
      case 404:
        return ApiException(
          message: 'Resource not found',
          statusCode: 404,
        );
      case 422:
        return ApiException(
          message: 'Validation error',
          statusCode: 422,
        );
      case 500:
        return ApiException(
          message: 'Server error. Please try again later.',
          statusCode: 500,
        );
      default:
        return ApiException(
          message: 'An error occurred',
          statusCode: response.statusCode,
        );
    }
  }
}
```

---

## 💡 Contoh Penggunaan

### 1. Login Screen

```dart
import 'package:flutter/material.dart';
import '../services/auth_service.dart';
import '../utils/error_handler.dart';

class LoginScreen extends StatefulWidget {
  @override
  _LoginScreenState createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _formKey = GlobalKey<FormState>();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  final _authService = AuthService();
  
  bool _isLoading = false;

  Future<void> _login() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => _isLoading = true);

    try {
      final response = await _authService.login(
        email: _emailController.text.trim(),
        password: _passwordController.text,
      );

      // Navigate to home screen
      Navigator.pushReplacementNamed(context, '/home');
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Welcome, ${response.user.name}!')),
      );
    } catch (e) {
      final error = ErrorHandler.handle(e);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(error.message),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Login')),
      body: Padding(
        padding: EdgeInsets.all(16),
        child: Form(
          key: _formKey,
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              TextFormField(
                controller: _emailController,
                decoration: InputDecoration(labelText: 'Email'),
                keyboardType: TextInputType.emailAddress,
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Please enter email';
                  }
                  return null;
                },
              ),
              SizedBox(height: 16),
              TextFormField(
                controller: _passwordController,
                decoration: InputDecoration(labelText: 'Password'),
                obscureText: true,
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Please enter password';
                  }
                  return null;
                },
              ),
              SizedBox(height: 24),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _isLoading ? null : _login,
                  child: _isLoading
                      ? CircularProgressIndicator()
                      : Text('Login'),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  void dispose() {
    _emailController.dispose();
    _passwordController.dispose();
    super.dispose();
  }
}
```

### 2. Product List dengan Provider

```dart
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/product.dart';
import '../services/product_service.dart';

class ProductProvider with ChangeNotifier {
  final ProductService _productService = ProductService();
  List<Product> _products = [];
  bool _isLoading = false;
  String? _error;

  List<Product> get products => _products;
  bool get isLoading => _isLoading;
  String? get error => _error;

  Future<void> loadProducts() async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final result = await _productService.getProducts();
      _products = result['products'];
    } catch (e) {
      _error = e.toString();
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }
}

class ProductListScreen extends StatefulWidget {
  @override
  _ProductListScreenState createState() => _ProductListScreenState();
}

class _ProductListScreenState extends State<ProductListScreen> {
  @override
  void initState() {
    super.initState();
    // Load products when screen opens
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<ProductProvider>().loadProducts();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Products')),
      body: Consumer<ProductProvider>(
        builder: (context, provider, child) {
          if (provider.isLoading) {
            return Center(child: CircularProgressIndicator());
          }

          if (provider.error != null) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Text(provider.error!),
                  ElevatedButton(
                    onPressed: () => provider.loadProducts(),
                    child: Text('Retry'),
                  ),
                ],
              ),
            );
          }

          return ListView.builder(
            itemCount: provider.products.length,
            itemBuilder: (context, index) {
              final product = provider.products[index];
              return ProductCard(product: product);
            },
          );
        },
      ),
    );
  }
}

class ProductCard extends StatelessWidget {
  final Product product;

  const ProductCard({required this.product});

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: EdgeInsets.all(8),
      child: ListTile(
        leading: product.images.isNotEmpty
            ? Image.network(
                product.images.first,
                width: 60,
                height: 60,
                fit: BoxFit.cover,
              )
            : Container(width: 60, height: 60, color: Colors.grey),
        title: Text(product.name),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (product.hasDiscount)
              Text(
                'Rp ${product.price.toStringAsFixed(0)}',
                style: TextStyle(
                  decoration: TextDecoration.lineThrough,
                  color: Colors.grey,
                ),
              ),
            Text(
              'Rp ${product.finalPrice.toStringAsFixed(0)}',
              style: TextStyle(
                fontWeight: FontWeight.bold,
                color: product.hasDiscount ? Colors.red : Colors.black,
              ),
            ),
          ],
        ),
        trailing: product.hasDiscount
            ? Chip(
                label: Text('${product.discountPercentage}% OFF'),
                backgroundColor: Colors.red,
                labelStyle: TextStyle(color: Colors.white),
              )
            : null,
        onTap: () {
          // Navigate to product detail
          Navigator.pushNamed(
            context,
            '/product-detail',
            arguments: product.id,
          );
        },
      ),
    );
  }
}
```

### 3. Add to Cart

```dart
import 'package:flutter/material.dart';
import '../services/cart_service.dart';
import '../models/product.dart';

class AddToCartButton extends StatefulWidget {
  final Product product;

  const AddToCartButton({required this.product});

  @override
  _AddToCartButtonState createState() => _AddToCartButtonState();
}

class _AddToCartButtonState extends State<AddToCartButton> {
  final CartService _cartService = CartService();
  bool _isLoading = false;

  Future<void> _addToCart() async {
    setState(() => _isLoading = true);

    try {
      await _cartService.addItem(
        productId: widget.product.id,
        quantity: 1,
      );

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('${widget.product.name} added to cart'),
          backgroundColor: Colors.green,
        ),
      );
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(e.toString()),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      if (mounted) {
        setState(() => _isLoading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return ElevatedButton.icon(
      onPressed: _isLoading ? null : _addToCart,
      icon: _isLoading
          ? SizedBox(
              width: 16,
              height: 16,
              child: CircularProgressIndicator(strokeWidth: 2),
            )
          : Icon(Icons.shopping_cart),
      label: Text('Add to Cart'),
    );
  }
}
```

### 4. Checkout Flow

```dart
import 'package:flutter/material.dart';
import '../services/order_service.dart';
import '../models/address.dart';

class CheckoutScreen extends StatefulWidget {
  @override
  _CheckoutScreenState createState() => _CheckoutScreenState();
}

class _CheckoutScreenState extends State<CheckoutScreen> {
  final OrderService _orderService = OrderService();
  Address? _selectedAddress;
  String _paymentMethod = 'COD';
  bool _isLoading = false;

  Future<void> _checkout() async {
    if (_selectedAddress == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Please select an address')),
      );
      return;
    }

    setState(() => _isLoading = true);

    try {
      final order = await _orderService.createOrder(
        addressId: _selectedAddress!.id,
        paymentMethod: _paymentMethod,
        deliveryFee: 10000,
        discount: 0,
      );

      // Navigate to order success screen
      Navigator.pushReplacementNamed(
        context,
        '/order-success',
        arguments: order.id,
      );
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(e.toString()),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Checkout')),
      body: Column(
        children: [
          // Address selection
          ListTile(
            title: Text('Delivery Address'),
            subtitle: Text(_selectedAddress?.label ?? 'Select address'),
            trailing: Icon(Icons.chevron_right),
            onTap: () async {
              // Navigate to address selection
              final selected = await Navigator.pushNamed(
                context,
                '/select-address',
              );
              if (selected is Address) {
                setState(() => _selectedAddress = selected);
              }
            },
          ),
          Divider(),
          
          // Payment method
          RadioListTile<String>(
            title: Text('Cash on Delivery (COD)'),
            value: 'COD',
            groupValue: _paymentMethod,
            onChanged: (value) {
              setState(() => _paymentMethod = value!);
            },
          ),
          RadioListTile<String>(
            title: Text('Bank Transfer'),
            value: 'Bank Transfer',
            groupValue: _paymentMethod,
            onChanged: (value) {
              setState(() => _paymentMethod = value!);
            },
          ),
          RadioListTile<String>(
            title: Text('E-wallet'),
            value: 'E-wallet',
            groupValue: _paymentMethod,
            onChanged: (value) {
              setState(() => _paymentMethod = value!);
            },
          ),
          
          Spacer(),
          
          // Checkout button
          Padding(
            padding: EdgeInsets.all(16),
            child: SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _isLoading ? null : _checkout,
                child: _isLoading
                    ? CircularProgressIndicator()
                    : Text('Place Order'),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
```

---

## 🎯 Best Practices

### 1. Gunakan State Management

Pilih salah satu state management yang sesuai:
- **Provider**: Mudah dipelajari, cocok untuk project kecil-menengah
- **Riverpod**: Lebih modern, type-safe, dependency injection
- **BLoC**: Cocok untuk project besar dengan tim besar

### 2. Caching dengan Hive atau SharedPreferences

```dart
// Simpan data product untuk offline access
import 'package:hive/hive.dart';

class ProductCache {
  static const String boxName = 'products';

  Future<void> saveProducts(List<Product> products) async {
    final box = await Hive.openBox(boxName);
    await box.put('all_products', products.map((p) => p.toJson()).toList());
  }

  Future<List<Product>?> getProducts() async {
    final box = await Hive.openBox(boxName);
    final data = box.get('all_products');
    if (data != null) {
      return (data as List).map((json) => Product.fromJson(json)).toList();
    }
    return null;
  }
}
```

### 3. Image Handling

```dart
// Upload profile image
import 'package:image_picker/image_picker.dart';
import 'package:dio/dio.dart';

class UserService {
  final Dio _dio = DioClient().dio;

  Future<void> uploadProfileImage(XFile image) async {
    try {
      final formData = FormData.fromMap({
        'image': await MultipartFile.fromFile(
          image.path,
          filename: image.name,
        ),
      });

      await _dio.post(
        '/users/profile-image',
        data: formData,
      );
    } catch (e) {
      throw Exception('Failed to upload image');
    }
  }
}
```

### 4. Pagination Helper

```dart
class PaginatedList<T> {
  final List<T> items;
  final int currentPage;
  final int totalPages;
  final int total;
  final bool hasNextPage;

  PaginatedList({
    required this.items,
    required this.currentPage,
    required this.totalPages,
    required this.total,
  }) : hasNextPage = currentPage < totalPages;

  factory PaginatedList.fromJson(
    Map<String, dynamic> json,
    T Function(Map<String, dynamic>) fromJson,
  ) {
    return PaginatedList(
      items: (json['data'] as List).map((item) => fromJson(item)).toList(),
      currentPage: json['pagination']['page'],
      totalPages: json['pagination']['totalPages'],
      total: json['pagination']['total'],
    );
  }
}
```

### 5. Loading States

```dart
enum LoadingState { initial, loading, success, error }

class ProductViewModel extends ChangeNotifier {
  LoadingState _state = LoadingState.initial;
  List<Product> _products = [];
  String? _errorMessage;

  LoadingState get state => _state;
  List<Product> get products => _products;
  String? get errorMessage => _errorMessage;

  Future<void> loadProducts() async {
    _state = LoadingState.loading;
    notifyListeners();

    try {
      final result = await ProductService().getProducts();
      _products = result['products'];
      _state = LoadingState.success;
    } catch (e) {
      _errorMessage = e.toString();
      _state = LoadingState.error;
    }
    notifyListeners();
  }
}
```

---

## 📱 Testing API dengan Postman

Import file `POSTMAN_COLLECTION.json` yang sudah tersedia di project ini ke Postman untuk testing API dengan mudah.

---

## 🔗 Resources

- **Laravel API Base URL**: `http://localhost:8000/api`
- **API Documentation**: Lihat file `API_DOCUMENTATION.md`
- **Postman Collection**: Import file `POSTMAN_COLLECTION.json`

---

## 📞 Support

Jika ada pertanyaan atau masalah dalam mengintegrasikan API dengan Flutter, silakan:
1. Periksa kembali endpoint URL di `ApiConfig`
2. Pastikan token authentication tersimpan dengan benar
3. Periksa console untuk error logs
4. Gunakan Postman untuk test API secara manual

---

**Happy Coding! 🚀**
