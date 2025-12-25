# Flutter Provider Implementation Examples

Contoh implementasi lengkap menggunakan Provider untuk state management dalam aplikasi E-Commerce Flutter.

## 📋 Table of Contents

- [Setup Provider](#setup-provider)
- [Auth Provider](#auth-provider)
- [Product Provider](#product-provider)
- [Cart Provider](#cart-provider)
- [Order Provider](#order-provider)
- [Complete App Example](#complete-app-example)

---

## 🚀 Setup Provider

### pubspec.yaml

```yaml
dependencies:
  flutter:
    sdk: flutter
  dio: ^5.4.0
  provider: ^6.1.1
  shared_preferences: ^2.2.2
```

### main.dart dengan MultiProvider

```dart
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'providers/auth_provider.dart';
import 'providers/product_provider.dart';
import 'providers/cart_provider.dart';
import 'providers/order_provider.dart';
import 'screens/splash_screen.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider()),
        ChangeNotifierProvider(create: (_) => ProductProvider()),
        ChangeNotifierProvider(create: (_) => CartProvider()),
        ChangeNotifierProvider(create: (_) => OrderProvider()),
      ],
      child: MaterialApp(
        title: 'E-Commerce App',
        theme: ThemeData(
          colorScheme: ColorScheme.fromSeed(seedColor: Colors.blue),
          useMaterial3: true,
        ),
        home: const SplashScreen(),
      ),
    );
  }
}
```

---

## 🔐 Auth Provider

### lib/providers/auth_provider.dart

```dart
import 'package:flutter/material.dart';
import '../models/user.dart';
import '../services/auth_service.dart';

enum AuthState { initial, loading, authenticated, unauthenticated, error }

class AuthProvider with ChangeNotifier {
  final AuthService _authService = AuthService();
  
  AuthState _state = AuthState.initial;
  User? _user;
  String? _errorMessage;

  AuthState get state => _state;
  User? get user => _user;
  String? get errorMessage => _errorMessage;
  bool get isAuthenticated => _state == AuthState.authenticated;

  // Check if user is logged in
  Future<void> checkAuth() async {
    _state = AuthState.loading;
    notifyListeners();

    try {
      final isLoggedIn = await _authService.isLoggedIn();
      if (isLoggedIn) {
        // Fetch user profile
        await loadProfile();
      } else {
        _state = AuthState.unauthenticated;
        notifyListeners();
      }
    } catch (e) {
      _state = AuthState.unauthenticated;
      notifyListeners();
    }
  }

  // Login
  Future<bool> login(String email, String password) async {
    _state = AuthState.loading;
    _errorMessage = null;
    notifyListeners();

    try {
      final data = await _authService.login(email, password);
      _user = User.fromJson(data['user']);
      _state = AuthState.authenticated;
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      _state = AuthState.error;
      notifyListeners();
      return false;
    }
  }

  // Register
  Future<bool> register({
    required String name,
    required String email,
    required String password,
    String? phone,
  }) async {
    _state = AuthState.loading;
    _errorMessage = null;
    notifyListeners();

    try {
      final data = await _authService.register(
        name: name,
        email: email,
        password: password,
        phone: phone,
      );
      _user = User.fromJson(data['user']);
      _state = AuthState.authenticated;
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      _state = AuthState.error;
      notifyListeners();
      return false;
    }
  }

  // Logout
  Future<void> logout() async {
    try {
      await _authService.logout();
    } catch (e) {
      // Ignore error, clear local state anyway
    }
    
    _user = null;
    _state = AuthState.unauthenticated;
    notifyListeners();
  }

  // Load user profile
  Future<void> loadProfile() async {
    try {
      final data = await _authService.getProfile();
      _user = User.fromJson(data);
      _state = AuthState.authenticated;
      notifyListeners();
    } catch (e) {
      _state = AuthState.error;
      _errorMessage = e.toString();
      notifyListeners();
    }
  }

  // Update profile
  Future<bool> updateProfile({String? name, String? phone}) async {
    try {
      final data = await _authService.updateProfile(name: name, phone: phone);
      _user = User.fromJson(data);
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      return false;
    }
  }

  // Clear error
  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}
```

### Usage Example: Login Screen

```dart
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/auth_provider.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _formKey = GlobalKey<FormState>();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Consumer<AuthProvider>(
            builder: (context, authProvider, child) {
              return Form(
                key: _formKey,
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Text(
                      'Welcome Back!',
                      style: TextStyle(fontSize: 32, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 48),

                    // Email field
                    TextFormField(
                      controller: _emailController,
                      decoration: const InputDecoration(
                        labelText: 'Email',
                        border: OutlineInputBorder(),
                      ),
                      validator: (value) =>
                          value?.isEmpty ?? true ? 'Required' : null,
                    ),
                    const SizedBox(height: 16),

                    // Password field
                    TextFormField(
                      controller: _passwordController,
                      decoration: const InputDecoration(
                        labelText: 'Password',
                        border: OutlineInputBorder(),
                      ),
                      obscureText: true,
                      validator: (value) =>
                          value?.isEmpty ?? true ? 'Required' : null,
                    ),
                    const SizedBox(height: 24),

                    // Error message
                    if (authProvider.errorMessage != null)
                      Padding(
                        padding: const EdgeInsets.only(bottom: 16),
                        child: Text(
                          authProvider.errorMessage!,
                          style: const TextStyle(color: Colors.red),
                        ),
                      ),

                    // Login button
                    SizedBox(
                      width: double.infinity,
                      child: ElevatedButton(
                        onPressed: authProvider.state == AuthState.loading
                            ? null
                            : () async {
                                if (_formKey.currentState!.validate()) {
                                  final success = await authProvider.login(
                                    _emailController.text.trim(),
                                    _passwordController.text,
                                  );

                                  if (success && mounted) {
                                    Navigator.pushReplacementNamed(context, '/home');
                                  }
                                }
                              },
                        child: authProvider.state == AuthState.loading
                            ? const SizedBox(
                                height: 20,
                                width: 20,
                                child: CircularProgressIndicator(strokeWidth: 2),
                              )
                            : const Text('Login'),
                      ),
                    ),
                  ],
                ),
              );
            },
          ),
        ),
      ),
    );
  }
}
```

---

## 🛍️ Product Provider

### lib/providers/product_provider.dart

```dart
import 'package:flutter/material.dart';
import '../models/product.dart';
import '../services/product_service.dart';

enum LoadState { initial, loading, loaded, error }

class ProductProvider with ChangeNotifier {
  final ProductService _productService = ProductService();

  LoadState _state = LoadState.initial;
  List<Product> _products = [];
  Product? _selectedProduct;
  String? _errorMessage;

  // Pagination
  int _currentPage = 1;
  int _totalPages = 1;
  bool _hasMore = true;

  // Getters
  LoadState get state => _state;
  List<Product> get products => _products;
  Product? get selectedProduct => _selectedProduct;
  String? get errorMessage => _errorMessage;
  bool get hasMore => _hasMore;
  bool get isLoading => _state == LoadState.loading;

  // Load products
  Future<void> loadProducts({
    bool refresh = false,
    String? sort,
    String? categoryId,
  }) async {
    if (refresh) {
      _currentPage = 1;
      _products.clear();
    }

    if (!refresh && !_hasMore) return;

    _state = LoadState.loading;
    notifyListeners();

    try {
      final result = await _productService.getProducts(
        page: _currentPage,
        limit: 10,
        sort: sort,
        categoryId: categoryId,
      );

      final newProducts = result['products'] as List<Product>;
      final pagination = result['pagination'];

      if (refresh) {
        _products = newProducts;
      } else {
        _products.addAll(newProducts);
      }

      _totalPages = pagination['totalPages'];
      _hasMore = _currentPage < _totalPages;
      _state = LoadState.loaded;
      
      notifyListeners();
    } catch (e) {
      _errorMessage = e.toString();
      _state = LoadState.error;
      notifyListeners();
    }
  }

  // Load more (pagination)
  Future<void> loadMore({String? sort, String? categoryId}) async {
    if (_hasMore && _state != LoadState.loading) {
      _currentPage++;
      await loadProducts(sort: sort, categoryId: categoryId);
    }
  }

  // Load product detail
  Future<void> loadProductDetail(String productId) async {
    _state = LoadState.loading;
    notifyListeners();

    try {
      _selectedProduct = await _productService.getProductDetail(productId);
      _state = LoadState.loaded;
      notifyListeners();
    } catch (e) {
      _errorMessage = e.toString();
      _state = LoadState.error;
      notifyListeners();
    }
  }

  // Search products
  Future<void> searchProducts(String query) async {
    _state = LoadState.loading;
    _products.clear();
    notifyListeners();

    try {
      _products = await _productService.searchProducts(query: query);
      _state = LoadState.loaded;
      notifyListeners();
    } catch (e) {
      _errorMessage = e.toString();
      _state = LoadState.error;
      notifyListeners();
    }
  }

  // Load popular products
  Future<void> loadPopularProducts() async {
    try {
      _products = await _productService.getPopularProducts();
      _state = LoadState.loaded;
      notifyListeners();
    } catch (e) {
      _errorMessage = e.toString();
      _state = LoadState.error;
      notifyListeners();
    }
  }

  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}
```

### Usage Example: Product List Screen

```dart
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/product_provider.dart';

class ProductListScreen extends StatefulWidget {
  const ProductListScreen({super.key});

  @override
  State<ProductListScreen> createState() => _ProductListScreenState();
}

class _ProductListScreenState extends State<ProductListScreen> {
  final _scrollController = ScrollController();

  @override
  void initState() {
    super.initState();
    
    // Load products on init
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<ProductProvider>().loadProducts(refresh: true);
    });

    // Setup infinite scroll
    _scrollController.addListener(() {
      if (_scrollController.position.pixels >=
          _scrollController.position.maxScrollExtent * 0.9) {
        context.read<ProductProvider>().loadMore();
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Products'),
        actions: [
          IconButton(
            icon: const Icon(Icons.search),
            onPressed: () {
              // Navigate to search screen
            },
          ),
        ],
      ),
      body: Consumer<ProductProvider>(
        builder: (context, productProvider, child) {
          // Loading state
          if (productProvider.state == LoadState.loading &&
              productProvider.products.isEmpty) {
            return const Center(child: CircularProgressIndicator());
          }

          // Error state
          if (productProvider.state == LoadState.error) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Text(productProvider.errorMessage ?? 'Error'),
                  ElevatedButton(
                    onPressed: () {
                      productProvider.loadProducts(refresh: true);
                    },
                    child: const Text('Retry'),
                  ),
                ],
              ),
            );
          }

          // Products list
          return RefreshIndicator(
            onRefresh: () => productProvider.loadProducts(refresh: true),
            child: ListView.builder(
              controller: _scrollController,
              itemCount: productProvider.products.length +
                  (productProvider.hasMore ? 1 : 0),
              itemBuilder: (context, index) {
                if (index == productProvider.products.length) {
                  return const Center(
                    child: Padding(
                      padding: EdgeInsets.all(16.0),
                      child: CircularProgressIndicator(),
                    ),
                  );
                }

                final product = productProvider.products[index];
                return ProductCard(product: product);
              },
            ),
          );
        },
      ),
    );
  }

  @override
  void dispose() {
    _scrollController.dispose();
    super.dispose();
  }
}

class ProductCard extends StatelessWidget {
  final Product product;

  const ProductCard({super.key, required this.product});

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.all(8),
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
        subtitle: Text('Rp ${product.finalPrice.toStringAsFixed(0)}'),
        trailing: product.hasDiscount
            ? Chip(
                label: Text('${product.discountPercentage}% OFF'),
                backgroundColor: Colors.red,
              )
            : null,
        onTap: () {
          // Navigate to detail
          Navigator.pushNamed(context, '/product-detail', arguments: product.id);
        },
      ),
    );
  }
}
```

---

## 🛒 Cart Provider

### lib/providers/cart_provider.dart

```dart
import 'package:flutter/material.dart';
import '../models/cart.dart';
import '../services/cart_service.dart';

class CartProvider with ChangeNotifier {
  final CartService _cartService = CartService();

  Cart? _cart;
  bool _isLoading = false;
  String? _errorMessage;

  Cart? get cart => _cart;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  int get itemCount => _cart?.itemCount ?? 0;
  double get totalAmount => _cart?.totalAmount ?? 0;

  // Load cart
  Future<void> loadCart() async {
    _isLoading = true;
    notifyListeners();

    try {
      _cart = await _cartService.getCart();
      _errorMessage = null;
    } catch (e) {
      _errorMessage = e.toString();
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  // Add item to cart
  Future<bool> addItem(String productId, int quantity) async {
    try {
      _cart = await _cartService.addItem(
        productId: productId,
        quantity: quantity,
      );
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      notifyListeners();
      return false;
    }
  }

  // Update item quantity
  Future<bool> updateItemQuantity(String itemId, int quantity) async {
    try {
      _cart = await _cartService.updateItem(
        itemId: itemId,
        quantity: quantity,
      );
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      notifyListeners();
      return false;
    }
  }

  // Remove item
  Future<bool> removeItem(String itemId) async {
    try {
      await _cartService.removeItem(itemId);
      await loadCart(); // Reload cart
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      notifyListeners();
      return false;
    }
  }

  // Clear cart
  Future<bool> clearCart() async {
    try {
      await _cartService.clearCart();
      _cart = null;
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      notifyListeners();
      return false;
    }
  }

  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}
```

### Usage Example: Cart Screen

```dart
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/cart_provider.dart';

class CartScreen extends StatefulWidget {
  const CartScreen({super.key});

  @override
  State<CartScreen> createState() => _CartScreenState();
}

class _CartScreenState extends State<CartScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<CartProvider>().loadCart();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Shopping Cart'),
        actions: [
          IconButton(
            icon: const Icon(Icons.delete_outline),
            onPressed: () async {
              final confirmed = await showDialog<bool>(
                context: context,
                builder: (context) => AlertDialog(
                  title: const Text('Clear Cart'),
                  content: const Text('Remove all items from cart?'),
                  actions: [
                    TextButton(
                      onPressed: () => Navigator.pop(context, false),
                      child: const Text('Cancel'),
                    ),
                    TextButton(
                      onPressed: () => Navigator.pop(context, true),
                      child: const Text('Clear'),
                    ),
                  ],
                ),
              );

              if (confirmed == true && mounted) {
                await context.read<CartProvider>().clearCart();
              }
            },
          ),
        ],
      ),
      body: Consumer<CartProvider>(
        builder: (context, cartProvider, child) {
          if (cartProvider.isLoading) {
            return const Center(child: CircularProgressIndicator());
          }

          if (cartProvider.cart == null || cartProvider.cart!.items.isEmpty) {
            return const Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.shopping_cart_outlined, size: 100, color: Colors.grey),
                  SizedBox(height: 16),
                  Text('Your cart is empty'),
                ],
              ),
            );
          }

          return Column(
            children: [
              Expanded(
                child: ListView.builder(
                  itemCount: cartProvider.cart!.items.length,
                  itemBuilder: (context, index) {
                    final item = cartProvider.cart!.items[index];
                    return CartItemCard(item: item);
                  },
                ),
              ),
              
              // Bottom total and checkout
              Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.white,
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.1),
                      blurRadius: 10,
                    ),
                  ],
                ),
                child: Column(
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text(
                          'Total:',
                          style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        Text(
                          'Rp ${cartProvider.totalAmount.toStringAsFixed(0)}',
                          style: const TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.bold,
                            color: Colors.blue,
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    SizedBox(
                      width: double.infinity,
                      child: ElevatedButton(
                        onPressed: () {
                          Navigator.pushNamed(context, '/checkout');
                        },
                        child: const Text('Checkout'),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          );
        },
      ),
    );
  }
}

class CartItemCard extends StatelessWidget {
  final CartItem item;

  const CartItemCard({super.key, required this.item});

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.all(8),
      child: Padding(
        padding: const EdgeInsets.all(8.0),
        child: Row(
          children: [
            // Product image
            if (item.product.images.isNotEmpty)
              Image.network(
                item.product.images.first,
                width: 80,
                height: 80,
                fit: BoxFit.cover,
              ),
            const SizedBox(width: 12),

            // Product info
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    item.product.name,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 16,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text('Rp ${item.price.toStringAsFixed(0)}'),
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      // Decrease button
                      IconButton(
                        icon: const Icon(Icons.remove_circle_outline),
                        onPressed: () {
                          if (item.quantity > 1) {
                            context.read<CartProvider>().updateItemQuantity(
                              item.id,
                              item.quantity - 1,
                            );
                          }
                        },
                      ),
                      // Quantity
                      Text('${item.quantity}'),
                      // Increase button
                      IconButton(
                        icon: const Icon(Icons.add_circle_outline),
                        onPressed: () {
                          context.read<CartProvider>().updateItemQuantity(
                            item.id,
                            item.quantity + 1,
                          );
                        },
                      ),
                    ],
                  ),
                ],
              ),
            ),

            // Remove button
            IconButton(
              icon: const Icon(Icons.delete_outline, color: Colors.red),
              onPressed: () {
                context.read<CartProvider>().removeItem(item.id);
              },
            ),
          ],
        ),
      ),
    );
  }
}
```

---

## 📦 Order Provider

### lib/providers/order_provider.dart

```dart
import 'package:flutter/material.dart';
import '../models/order.dart';
import '../services/order_service.dart';

class OrderProvider with ChangeNotifier {
  final OrderService _orderService = OrderService();

  List<Order> _orders = [];
  Order? _selectedOrder;
  bool _isLoading = false;
  String? _errorMessage;

  List<Order> get orders => _orders;
  Order? get selectedOrder => _selectedOrder;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  // Load orders
  Future<void> loadOrders({String? status}) async {
    _isLoading = true;
    notifyListeners();

    try {
      final result = await _orderService.getOrders(status: status);
      _orders = result['orders'];
      _errorMessage = null;
    } catch (e) {
      _errorMessage = e.toString();
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  // Load order detail
  Future<void> loadOrderDetail(String orderId) async {
    _isLoading = true;
    notifyListeners();

    try {
      _selectedOrder = await _orderService.getOrderDetail(orderId);
      _errorMessage = null;
    } catch (e) {
      _errorMessage = e.toString();
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  // Create order (checkout)
  Future<Order?> createOrder({
    required String addressId,
    required String paymentMethod,
    required double deliveryFee,
    double discount = 0,
  }) async {
    _isLoading = true;
    notifyListeners();

    try {
      final order = await _orderService.createOrder(
        addressId: addressId,
        paymentMethod: paymentMethod,
        deliveryFee: deliveryFee,
        discount: discount,
      );
      _errorMessage = null;
      _isLoading = false;
      notifyListeners();
      return order;
    } catch (e) {
      _errorMessage = e.toString();
      _isLoading = false;
      notifyListeners();
      return null;
    }
  }

  // Cancel order
  Future<bool> cancelOrder(String orderId) async {
    try {
      final order = await _orderService.cancelOrder(orderId);
      // Update in list
      final index = _orders.indexWhere((o) => o.id == orderId);
      if (index != -1) {
        _orders[index] = order;
      }
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      notifyListeners();
      return false;
    }
  }

  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}
```

---

## 🎯 Complete App Example

### Main App with Full Provider Setup

```dart
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'providers/auth_provider.dart';
import 'providers/product_provider.dart';
import 'providers/cart_provider.dart';
import 'providers/order_provider.dart';
import 'screens/splash_screen.dart';
import 'screens/auth/login_screen.dart';
import 'screens/home/home_screen.dart';
import 'screens/product/product_list_screen.dart';
import 'screens/cart/cart_screen.dart';
import 'screens/order/order_list_screen.dart';

void main() {
  runApp(const MyEcommerceApp());
}

class MyEcommerceApp extends StatelessWidget {
  const MyEcommerceApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider()),
        ChangeNotifierProvider(create: (_) => ProductProvider()),
        ChangeNotifierProvider(create: (_) => CartProvider()),
        ChangeNotifierProvider(create: (_) => OrderProvider()),
      ],
      child: MaterialApp(
        title: 'E-Commerce App',
        theme: ThemeData(
          colorScheme: ColorScheme.fromSeed(seedColor: Colors.blue),
          useMaterial3: true,
        ),
        home: const SplashScreen(),
        routes: {
          '/login': (context) => const LoginScreen(),
          '/home': (context) => const HomeScreen(),
          '/products': (context) => const ProductListScreen(),
          '/cart': (context) => const CartScreen(),
          '/orders': (context) => const OrderListScreen(),
        },
      ),
    );
  }
}
```

---

## 💡 Best Practices

1. **Always dispose providers properly** - Provider handles this automatically
2. **Use `Consumer` for specific widgets** - More efficient than rebuilding entire tree
3. **Use `context.read()` for methods** - Use when you don't need to rebuild widget
4. **Use `context.watch()` for values** - Use when widget needs to rebuild on changes
5. **Handle loading states** - Show loaders while fetching data
6. **Handle errors gracefully** - Show user-friendly error messages
7. **Implement pull-to-refresh** - Better UX for data refresh
8. **Implement pagination** - For better performance with large lists

---

**Provider makes state management simple and powerful! 🚀**
