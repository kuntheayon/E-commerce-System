<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'description' => 'High quality wireless headphones with noise cancellation',
                'price' => 99.99,
                'stock' => 50,
                'category_id' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Cotton T-Shirt',
                'slug' => 'cotton-t-shirt',
                'description' => 'Comfortable 100% cotton t-shirt',
                'price' => 19.99,
                'stock' => 200,
                'category_id' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Garden Shovel',
                'slug' => 'garden-shovel',
                'description' => 'Durable garden shovel for all your planting needs',
                'price' => 24.50,
                'stock' => 80,
                'category_id' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Novel - Mystery',
                'slug' => 'novel-mystery',
                'description' => 'Bestselling mystery novel of the year',
                'price' => 14.99,
                'stock' => 120,
                'category_id' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }
}
