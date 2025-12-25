---

## 0. Struktur Folder Project
Berikut adalah struktur folder utama backend Laravel yang relevan dengan implementasi ini:
```text
restapi-kede/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/        # Logika API (AuthController, ProductController, dll)
│   │   └── Traits/                 # ApiResponse untuk standarisasi JSON
│   └── Models/                     # Representasi Tabel (User, Category, Product)
├── database/
│   ├── migrations/                 # Skema Tabel Database (Lengkap di Bagian 4)
│   └── seeders/                    # Data Dummy/Awal
├── routes/
│   └── api.php                     # Endpoint REST API
├── storage/app/public/             # Folder Gambar Produk
└── .env                            # Konfigurasi Database
```

## 1. Pendahuluan
### Studi Kasus
Aplikasi ini merupakan platform e-commerce sederhana (Fruit App) yang memungkinkan pengguna untuk mengelola produk. Backend ini menyediakan REST API yang aman untuk dikonsumsi oleh aplikasi Flutter.

### Tujuan Aplikasi
- Manajemen data produk dan kategori secara terorganisir.
- Implementasi keamanan API menggunakan token.
- Mendukung fitur CRUD multi-tabel.

---

## 2. Persiapan & Setup
### Persiapan Lingkungan
1. **PHP (>= 8.2)**, **Composer**, dan **MySQL**.
2. **Framework**: Laravel 11.x.

### Langkah Instalasi
```bash
composer install
php artisan key:generate
php artisan migrate
php artisan passport:install
php artisan storage:link
```

### Konfigurasi .env
```env
DB_DATABASE=restapi_kede
DB_USERNAME=root
DB_PASSWORD=
```

---

## 3. Implementasi Autentikasi & User
Sistem menggunakan **Laravel Passport**.
- **Register & Login**: Menghasilkan `access_token` untuk akses API.
- **Middleware**: Seluruh endpoint manajemen data dilindungi oleh `auth:api`.

---

## 4. Implementasi Basis Data (Migration Lengkap)
Berikut adalah source code lengkap untuk skema database utama:

### Tabel Users (0001_01_01_000000_create_users_table.php)
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('profile_image')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
```

### Tabel Categories (2024_12_12_000001_create_categories_table.php)
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
```

### Tabel Products (2024_12_12_000002_create_products_table.php)
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('category_id');
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->decimal('discount_price', 12, 2)->nullable();
            $table->string('unit'); 
            $table->integer('stock')->default(0);
            $table->json('images')->nullable(); 
            $table->boolean('is_available')->default(true);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('review_count')->default(0);
            $table->timestamps();

            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
```

---

## 5. Implementasi Data & Model
Model menggunakan relasi **One-to-Many**. Satu kategori memiliki banyak produk.
- **Relasi Category**: `public function products() { return $this->hasMany(Product::class); }`
- **Relasi Product**: `public function category() { return $this->belongsTo(Category::class); }`

---

## 6. Implementasi API & CRUD
Endpoints utama meliputi:
- **Product**: List, Detail, Store, Update, Delete.
- **Auth**: Register, Login, Logout, Profile.
- **Proteksi**: Endpoint POST/PUT/DELETE hanya bisa diakses dengan header `Authorization: Bearer <token>`.

---

## 7. Tampilan UI & Navigasi
Fitur utama di Flutter:
1. Login & Register Form.
2. Dashboard dengan nama user.
3. Daftar Produk dan Detail Produk.
4. Form Tambah/Edit Produk.

---

## 8. Penggunaan AI
AI membantu dalam pembuatan migrasi database secara otomatis, debugging kode, dan penyusunan laporan teknis.
