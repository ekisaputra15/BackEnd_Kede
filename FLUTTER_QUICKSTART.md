# Flutter Quick Start Guide

Panduan cepat untuk mengintegrasikan API Laravel E-Commerce dengan aplikasi Flutter Anda dalam 10 menit!

## 🚀 Quick Setup

### Step 1: Setup Project Flutter (2 menit)

```bash
# Buat project baru Flutter
flutter create my_ecommerce_app
cd my_ecommerce_app

# Atau gunakan project yang sudah ada
```

### Step 2: Install Dependencies (1 menit)

Tambahkan ke `pubspec.yaml`:

```yaml
dependencies:
  flutter:
    sdk: flutter
  
  # Networking
  dio: ^5.4.0
  
  # State Management
  provider: ^6.1.1
  
  # Local Storage
  shared_preferences: ^2.2.2
  
  # Image Picker
  image_picker: ^1.0.5

dev_dependencies:
  flutter_test:
    sdk: flutter
  flutter_lints: ^3.0.0
```

Kemudian run:
```bash
flutter pub get
```

### Step 3: Struktur Folder (1 menit)

Buat struktur folder berikut:

```
lib/
├── config/
│   └── api_config.dart
├── models/
│   ├── user.dart
│   ├── product.dart
│   ├── cart.dart
│   ├── order.dart
│   └── address.dart
├── services/
│   ├── dio_client.dart
│   ├── auth_service.dart
│   ├── product_service.dart
│   ├── cart_service.dart
│   └── order_service.dart
├── providers/
│   ├── auth_provider.dart
│   ├── product_provider.dart
│   └── cart_provider.dart
├── screens/
│   ├── auth/
│   │   ├── login_screen.dart
│   │   └── register_screen.dart
│   ├── home/
│   │   └── home_screen.dart
│   ├── product/
│   │   ├── product_list_screen.dart
│   │   └── product_detail_screen.dart
│   └── cart/
│       └── cart_screen.dart
└── main.dart
```

### Step 4: Copy Core Files (3 menit)

#### 4.1 API Configuration

Buat `lib/config/api_config.dart`:

```dart
class ApiConfig {
  // GANTI dengan IP server Anda!
  static const String baseUrl = 'http://192.168.1.100:8000/api';
  
  // Jika menggunakan emulator Android
  // static const String baseUrl = 'http://10.0.2.2:8000/api';
  
  // Jika menggunakan iOS Simulator
  // static const String baseUrl = 'http://localhost:8000/api';
  
  static const int connectTimeout = 30000;
  static const int receiveTimeout = 30000;
}
```

#### 4.2 Dio Client

Buat `lib/services/dio_client.dart`:

```dart
import 'package:dio/dio.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../config/api_config.dart';

class DioClient {
  static final DioClient _instance = DioClient._internal();
  late Dio dio;

  factory DioClient() => _instance;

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

    dio.interceptors.add(
      InterceptorsWrapper(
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
            final prefs = await SharedPreferences.getInstance();
            await prefs.clear();
          }
          return handler.next(error);
        },
      ),
    );
  }
}
```

#### 4.3 Auth Service

Buat `lib/services/auth_service.dart`:

```dart
import 'package:dio/dio.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'dio_client.dart';

class AuthService {
  final Dio _dio = DioClient().dio;

  Future<Map<String, dynamic>> login(String email, String password) async {
    try {
      final response = await _dio.post(
        '/auth/login',
        data: {'email': email, 'password': password},
      );

      final token = response.data['data']['access_token'];
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('access_token', token);

      return response.data['data'];
    } on DioException catch (e) {
      throw e.response?.data['message'] ?? 'Login failed';
    }
  }

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    String? phone,
  }) async {
    try {
      final response = await _dio.post(
        '/auth/register',
        data: {
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': password,
          if (phone != null) 'phone': phone,
        },
      );

      final token = response.data['data']['access_token'];
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('access_token', token);

      return response.data['data'];
    } on DioException catch (e) {
      throw e.response?.data['message'] ?? 'Registration failed';
    }
  }

  Future<void> logout() async {
    try {
      await _dio.post('/auth/logout');
    } catch (_) {}
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
  }

  Future<bool> isLoggedIn() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.containsKey('access_token');
  }
}
```

### Step 5: Create Login Screen (3 menit)

Buat `lib/screens/auth/login_screen.dart`:

```dart
import 'package:flutter/material.dart';
import '../../services/auth_service.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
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
      final data = await _authService.login(
        _emailController.text.trim(),
        _passwordController.text,
      );

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Welcome, ${data['user']['name']}!'),
            backgroundColor: Colors.green,
          ),
        );
        Navigator.pushReplacementNamed(context, '/home');
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(e.toString()),
            backgroundColor: Colors.red,
          ),
        );
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Form(
            key: _formKey,
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                // Logo atau Title
                const Text(
                  'Welcome Back!',
                  style: TextStyle(
                    fontSize: 32,
                    fontWeight: FontWeight.bold,
                  ),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 8),
                const Text(
                  'Login to continue shopping',
                  style: TextStyle(
                    fontSize: 16,
                    color: Colors.grey,
                  ),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 48),

                // Email Field
                TextFormField(
                  controller: _emailController,
                  keyboardType: TextInputType.emailAddress,
                  decoration: const InputDecoration(
                    labelText: 'Email',
                    prefixIcon: Icon(Icons.email),
                    border: OutlineInputBorder(),
                  ),
                  validator: (value) {
                    if (value == null || value.isEmpty) {
                      return 'Please enter your email';
                    }
                    if (!value.contains('@')) {
                      return 'Please enter a valid email';
                    }
                    return null;
                  },
                ),
                const SizedBox(height: 16),

                // Password Field
                TextFormField(
                  controller: _passwordController,
                  obscureText: true,
                  decoration: const InputDecoration(
                    labelText: 'Password',
                    prefixIcon: Icon(Icons.lock),
                    border: OutlineInputBorder(),
                  ),
                  validator: (value) {
                    if (value == null || value.isEmpty) {
                      return 'Please enter your password';
                    }
                    return null;
                  },
                ),
                const SizedBox(height: 24),

                // Login Button
                ElevatedButton(
                  onPressed: _isLoading ? null : _login,
                  style: ElevatedButton.styleFrom(
                    padding: const EdgeInsets.symmetric(vertical: 16),
                  ),
                  child: _isLoading
                      ? const SizedBox(
                          height: 20,
                          width: 20,
                          child: CircularProgressIndicator(strokeWidth: 2),
                        )
                      : const Text(
                          'Login',
                          style: TextStyle(fontSize: 16),
                        ),
                ),
                const SizedBox(height: 16),

                // Register Link
                TextButton(
                  onPressed: () {
                    Navigator.pushNamed(context, '/register');
                  },
                  child: const Text("Don't have an account? Register"),
                ),
              ],
            ),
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

### Step 6: Setup Main.dart

Update `lib/main.dart`:

```dart
import 'package:flutter/material.dart';
import 'screens/auth/login_screen.dart';
import 'services/auth_service.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'E-Commerce App',
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: Colors.blue),
        useMaterial3: true,
      ),
      home: const SplashScreen(),
      routes: {
        '/login': (context) => const LoginScreen(),
        '/home': (context) => const HomeScreen(),
      },
    );
  }
}

class SplashScreen extends StatefulWidget {
  const SplashScreen({super.key});

  @override
  State<SplashScreen> createState() => _SplashScreenState();
}

class _SplashScreenState extends State<SplashScreen> {
  final _authService = AuthService();

  @override
  void initState() {
    super.initState();
    _checkAuth();
  }

  Future<void> _checkAuth() async {
    await Future.delayed(const Duration(seconds: 1));
    final isLoggedIn = await _authService.isLoggedIn();
    
    if (mounted) {
      if (isLoggedIn) {
        Navigator.pushReplacementNamed(context, '/home');
      } else {
        Navigator.pushReplacementNamed(context, '/login');
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return const Scaffold(
      body: Center(
        child: CircularProgressIndicator(),
      ),
    );
  }
}

class HomeScreen extends StatelessWidget {
  const HomeScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('E-Commerce App'),
        actions: [
          IconButton(
            icon: const Icon(Icons.logout),
            onPressed: () async {
              await AuthService().logout();
              if (context.mounted) {
                Navigator.pushReplacementNamed(context, '/login');
              }
            },
          ),
        ],
      ),
      body: const Center(
        child: Text('Home Screen - Coming Soon!'),
      ),
    );
  }
}
```

---

## ✅ Test Your Integration

### 1. Pastikan Laravel API Running

```bash
cd restapi-kede
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

### 2. Cek IP Address (untuk testing di device fisik)

**Windows:**
```bash
ipconfig
```

**Linux/Mac:**
```bash
ifconfig
```

Catat IPv4 Address Anda (contoh: 192.168.1.100)

### 3. Update API Config

Update `lib/config/api_config.dart` dengan IP yang benar:

```dart
// Untuk Emulator Android
static const String baseUrl = 'http://10.0.2.2:8000/api';

// Untuk Device Fisik (ganti dengan IP Anda)
static const String baseUrl = 'http://192.168.1.100:8000/api';
```

### 4. Run Flutter App

```bash
flutter run
```

### 5. Test Login

Gunakan kredensial test atau daftar user baru:

**Email:** `test@example.com`  
**Password:** `password123`

Atau register akun baru melalui app.

---

## 🎯 Next Steps

Setelah basic setup berhasil, Anda bisa lanjutkan dengan:

### 1. Product List Screen

```dart
// lib/screens/product/product_list_screen.dart
import 'package:flutter/material.dart';
import '../../services/product_service.dart';

class ProductListScreen extends StatefulWidget {
  const ProductListScreen({super.key});

  @override
  State<ProductListScreen> createState() => _ProductListScreenState();
}

class _ProductListScreenState extends State<ProductListScreen> {
  final _productService = ProductService();
  List<dynamic> _products = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _loadProducts();
  }

  Future<void> _loadProducts() async {
    setState(() => _isLoading = true);
    try {
      final result = await _productService.getProducts();
      setState(() {
        _products = result['products'];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString())),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Products')),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : ListView.builder(
              itemCount: _products.length,
              itemBuilder: (context, index) {
                final product = _products[index];
                return ListTile(
                  title: Text(product['name']),
                  subtitle: Text('Rp ${product['price']}'),
                  onTap: () {
                    // Navigate to detail
                  },
                );
              },
            ),
    );
  }
}
```

### 2. Product Service

```dart
// lib/services/product_service.dart
import 'package:dio/dio.dart';
import 'dio_client.dart';

class ProductService {
  final Dio _dio = DioClient().dio;

  Future<Map<String, dynamic>> getProducts({
    int page = 1,
    int limit = 10,
  }) async {
    try {
      final response = await _dio.get(
        '/products',
        queryParameters: {'page': page, 'limit': limit},
      );
      return {
        'products': response.data['data'],
        'pagination': response.data['pagination'],
      };
    } on DioException catch (e) {
      throw e.response?.data['message'] ?? 'Failed to load products';
    }
  }

  Future<dynamic> getProductDetail(String id) async {
    try {
      final response = await _dio.get('/products/$id');
      return response.data['data'];
    } on DioException catch (e) {
      throw e.response?.data['message'] ?? 'Failed to load product';
    }
  }
}
```

### 3. Cart Functionality

Implementasikan cart management dengan `CartService` dan UI untuk menampilkan cart items.

### 4. Order & Checkout Flow

Buat flow checkout lengkap dengan address selection dan payment method.

---

## 🐛 Troubleshooting

### Problem 1: Connection Timeout

**Solusi:**
1. Pastikan Laravel server running
2. Check firewall Windows/Mac
3. Pastikan device dan laptop di network WiFi yang sama
4. Test API dengan Postman terlebih dahulu

### Problem 2: 401 Unauthorized

**Solusi:**
1. Check token tersimpan dengan benar
2. Pastikan header Authorization dikirim
3. Check token expiry

### Problem 3: CORS Error (jika pakai web)

Tambahkan di Laravel `config/cors.php`:

```php
'allowed_origins' => ['*'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

---

## 📚 Resources

- **Full Documentation**: `FLUTTER_API_DOCUMENTATION.md`
- **Response Examples**: `API_RESPONSE_EXAMPLES.md`
- **API Documentation**: `API_DOCUMENTATION.md`
- **Postman Collection**: `POSTMAN_COLLECTION.json`

---

## 💡 Tips

1. **Gunakan State Management** (Provider/Riverpod/BLoC) untuk app yang lebih kompleks
2. **Implement Caching** untuk offline access
3. **Add Error Handling** yang comprehensive
4. **Use Loading States** untuk UX yang lebih baik
5. **Implement Refresh Token** logic untuk session management yang lebih baik

---

**Selamat! Anda sudah berhasil setup Flutter app dengan Laravel API! 🎉**

Untuk dokumentasi lengkap dan contoh code yang lebih advanced, lihat file:
- `FLUTTER_API_DOCUMENTATION.md` - Lengkap dengan models dan services
- `API_RESPONSE_EXAMPLES.md` - Semua contoh response dari API

**Happy Coding! 🚀**
