<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Ergonomic Wireless Mouse', 'image_path' => 'product1.png', 'description' => '...', 'price' => 45.00, 'stock' => 15],
            ['name' => 'Extended Gaming Mouse Pad', 'image_path' => 'product2.png', 'description' => '...', 'price' => 19.99, 'stock' => 25],
            ['name' => 'USB-C Multimedia Hub', 'image_path' => 'product3.png', 'description' => '...', 'price' => 34.50, 'stock' => 12],
            ['name' => '4K Ultra HD Webcam', 'image_path' => 'product4.png', 'description' => '...', 'price' => 110.00, 'stock' => 8],
            ['name' => 'Noise-Canceling Headphones', 'image_path' => 'product5.png', 'description' => '...', 'price' => 129.00, 'stock' => 10],
            ['name' => 'Dual Monitor Stand', 'image_path' => 'product6.png', 'description' => '...', 'price' => 55.00, 'stock' => 6],
            ['name' => 'LED Desk Lamp', 'image_path' => 'product7.png', 'description' => '...', 'price' => 38.00, 'stock' => 20],
            ['name' => 'Internal SSD 1TB', 'image_path' => 'product8.png', 'description' => '...', 'price' => 95.00, 'stock' => 18],
            ['name' => 'External Hard Drive 2TB', 'image_path' => 'product9.png', 'description' => '...', 'price' => 65.00, 'stock' => 14],
            ['name' => 'Streamer Microphone Kit', 'image_path' => 'product10.png', 'description' => '...', 'price' => 72.00, 'stock' => 7],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
