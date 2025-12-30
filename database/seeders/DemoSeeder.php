<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Category, Product};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo user
        $user = User::create([
            'name' => 'Admin Demo',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        echo "✅ User created: admin@example.com / password123\n";

        // Create categories
        $categories = [
            ['name' => 'Makanan', 'description' => 'Produk makanan'],
            ['name' => 'Minuman', 'description' => 'Produk minuman'],
            ['name' => 'Snack', 'description' => 'Produk camilan'],
            ['name' => 'Elektronik', 'description' => 'Produk elektronik'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'is_active' => true,
            ]);
        }

        echo "✅ Categories created\n";

        // Create products
        $products = [
            ['category_id' => 1, 'name' => 'Nasi Goreng', 'price' => 15000, 'cost' => 8000, 'stock' => 50],
            ['category_id' => 1, 'name' => 'Mie Ayam', 'price' => 12000, 'cost' => 6000, 'stock' => 40],
            ['category_id' => 1, 'name' => 'Ayam Bakar', 'price' => 25000, 'cost' => 15000, 'stock' => 30],
            ['category_id' => 2, 'name' => 'Es Teh', 'price' => 5000, 'cost' => 2000, 'stock' => 100],
            ['category_id' => 2, 'name' => 'Es Jeruk', 'price' => 7000, 'cost' => 3000, 'stock' => 80],
            ['category_id' => 2, 'name' => 'Kopi', 'price' => 10000, 'cost' => 4000, 'stock' => 60],
            ['category_id' => 3, 'name' => 'Keripik Singkong', 'price' => 8000, 'cost' => 4000, 'stock' => 25],
            ['category_id' => 3, 'name' => 'Coklat', 'price' => 5000, 'cost' => 2500, 'stock' => 50],
            ['category_id' => 4, 'name' => 'Powerbank', 'price' => 150000, 'cost' => 100000, 'stock' => 10],
            ['category_id' => 4, 'name' => 'Kabel USB', 'price' => 25000, 'cost' => 15000, 'stock' => 20],
        ];

        foreach ($products as $prod) {
            Product::create([
                'category_id' => $prod['category_id'],
                'sku' => 'SKU-' . strtoupper(Str::random(8)),
                'name' => $prod['name'],
                'description' => 'Deskripsi ' . $prod['name'],
                'price' => $prod['price'],
                'cost' => $prod['cost'],
                'stock' => $prod['stock'],
                'min_stock' => 5,
                'is_active' => true,
            ]);
        }

        echo "✅ Products created\n";
        echo "\n🎉 Demo data seeding completed!\n";
        echo "Login dengan: admin@example.com / password123\n";
    }
}