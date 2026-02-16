<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
        ]);

        // Buat 5 user dummy
        User::factory(5)->create();

        // Buat kategori dengan slug
        $categories = [
            ['name' => 'Dry Food'],
            ['name' => 'Wet Food'],
            ['name' => 'Mainan'],
            ['name' => 'Aksesoris'],
            ['name' => 'Vitamin & Obat'],
            ['name' => 'Perawatan'],
            ['name' => 'Kandang & Carrier'],
        ];

        foreach ($categories as $categoryData) {
            Category::create([
                'name' => $categoryData['name'],
                'slug' => Str::slug($categoryData['name']),
            ]);
        }

        // Buat produk dummy dengan slug
        $products = [
            [
                'name' => 'Royal Canin Kitten',
                'slug' => 'royal-canin-kitten',
                'description' => 'Makanan kucing kitten berkualitas tinggi',
                'price' => 150000,
                'stock' => 50,
                'category_id' => 1,
                'sold_count' => 120,
                'rating_avg' => 4.5,
            ],
            [
                'name' => 'Whiskas Wet Food',
                'slug' => 'whiskas-wet-food',
                'description' => 'Makanan basah untuk kucing dewasa',
                'price' => 25000,
                'stock' => 100,
                'category_id' => 2,
                'sold_count' => 85,
                'rating_avg' => 4.2,
            ],
            [
                'name' => 'Bola Mainan Kucing',
                'slug' => 'bola-mainan-kucing',
                'description' => 'Bola mainan dengan bulu dan bunyi',
                'price' => 35000,
                'stock' => 5, // Stock rendah untuk testing
                'category_id' => 3,
                'sold_count' => 45,
                'rating_avg' => 4.0,
            ],
            [
                'name' => 'Tas Carrier Kucing',
                'slug' => 'tas-carrier-kucing',
                'description' => 'Tas carrier nyaman untuk perjalanan',
                'price' => 250000,
                'stock' => 15,
                'category_id' => 7,
                'sold_count' => 30,
                'rating_avg' => 4.7,
            ],
            [
                'name' => 'Shampoo Anti Kutu',
                'slug' => 'shampoo-anti-kutu',
                'description' => 'Shampoo khusus untuk membasmi kutu',
                'price' => 75000,
                'stock' => 8, // Stock rendah untuk testing
                'category_id' => 6,
                'sold_count' => 65,
                'rating_avg' => 4.3,
            ],
            [
                'name' => 'Vitamin Kucing',
                'slug' => 'vitamin-kucing',
                'description' => 'Vitamin lengkap untuk kesehatan kucing',
                'price' => 95000,
                'stock' => 25,
                'category_id' => 5,
                'sold_count' => 40,
                'rating_avg' => 4.4,
            ],
            [
                'name' => 'Kalung Kucing',
                'slug' => 'kalung-kucing',
                'description' => 'Kalung dengan lonceng lucu',
                'price' => 45000,
                'stock' => 30,
                'category_id' => 4,
                'sold_count' => 55,
                'rating_avg' => 4.1,
            ],
            [
                'name' => 'Scratching Post',
                'slug' => 'scratching-post',
                'description' => 'Tempat cakar kucing dengan mainan',
                'price' => 180000,
                'stock' => 12,
                'category_id' => 3,
                'sold_count' => 25,
                'rating_avg' => 4.6,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}