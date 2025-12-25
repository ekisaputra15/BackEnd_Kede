<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Alpukat Mentega Premium',
                'description' => 'Alpukat mentega pilihan berkualitas tinggi, daging tebal dan rasanya gurih. Cocok untuk jus atau dimakan langsung. Alpukat kaya akan lemak tak jenuh yang baik untuk kesehatan jantung.',
                'price' => 25000,
                'discount_price' => 22000,
                'unit' => 'kg',
                'stock' => 50,
                'category_name' => 'Buah-buahan',
                'image_filename' => 'alpukat.jpg',
                'rating' => 4.8,
                'review_count' => 15,
            ],
            [
                'name' => 'Anggur Merah Manis',
                'description' => 'Anggur merah impor segar dengan rasa manis alami dan tekstur renyah. Kaya akan antioksidan, vitamin C, dan K. Pilihan tepat untuk camilan sehat keluarga.',
                'price' => 45000,
                'discount_price' => null,
                'unit' => 'kg',
                'stock' => 30,
                'category_name' => 'Buah-buahan',
                'image_filename' => 'anggur1.jpg',
                'rating' => 4.5,
                'review_count' => 8,
            ],
            [
                'name' => 'Brokoli Segar Organik',
                'description' => 'Brokoli segar yang ditanam secara organik tanpa pestisida berbahaya. Sayuran hijau yang kaya akan serat, vitamin C, dan K. Sangat baik untuk menu diet sehat.',
                'price' => 15000,
                'discount_price' => null,
                'unit' => 'kg',
                'stock' => 20,
                'category_name' => 'Sayuran',
                'image_filename' => 'brokoli.jpg',
                'rating' => 4.9,
                'review_count' => 22,
            ],
            [
                'name' => 'Semangka Merah Tanpa Biji',
                'description' => 'Semangka merah segar tanpa biji berukuran sedang. Daging buah merah merona, manis, dan kaya air. Sangat menyegarkan dinikmati saat cuaca panas.',
                'price' => 35000,
                'discount_price' => 30000,
                'unit' => 'buah',
                'stock' => 15,
                'category_name' => 'Buah-buahan',
                'image_filename' => 'semangka.jpg',
                'rating' => 4.7,
                'review_count' => 10,
            ],
            [
                'name' => 'Tomat Merah Segar',
                'description' => 'Tomat merah pilihan yang matang sempurna di pohon. Kulit kencang dan daging tebal. Cocok untuk bahan sambal, jus, salad, atau pelengkap masakan.',
                'price' => 12000,
                'discount_price' => null,
                'unit' => 'kg',
                'stock' => 100,
                'category_name' => 'Sayuran',
                'image_filename' => 'tomat1.jpg',
                'rating' => 4.6,
                'review_count' => 35,
            ],
        ];

        foreach ($products as $item) {
            // Find or create category
            $category = Category::firstOrCreate(
                ['name' => $item['category_name']],
                [
                    'description' => 'Kategori untuk ' . $item['category_name'],
                    'is_active' => true
                ]
            );

            // Construct image path
            $imagePath = 'products/' . $item['image_filename'];
            
            // In a real scenario, you might want to verify file existence:
            // if (!Storage::disk('public')->exists($imagePath)) { ... }

            Product::create([
                'category_id' => $category->id,
                'name' => $item['name'],
                'description' => $item['description'],
                'price' => $item['price'],
                'discount_price' => $item['discount_price'],
                'unit' => $item['unit'],
                'stock' => $item['stock'],
                'images' => [$imagePath], // Store as array for JSON column
                'is_available' => true,
                'rating' => $item['rating'],
                'review_count' => $item['review_count'],
            ]);
        }
    }
}
