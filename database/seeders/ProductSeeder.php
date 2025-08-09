<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Buat kategori
        $categories = [
            ['name' => 'Elektronik'],
            ['name' => 'Pakaian'],
            ['name' => 'Makanan'],
        ];

        foreach ($categories as $category) {
            ProductCategory::create($category);
        }

        // Buat produk
        $products = [
            [
                'name' => 'Laptop Asus',
                'description' => 'Laptop gaming dengan performa tinggi.',
                'price' => 15000000,
                'image_url' => 'https://source.unsplash.com/random/300x200/?laptop',
                'category_id' => 1,
            ],
            [
                'name' => 'Sepatu Sneakers',
                'description' => 'Sepatu olahraga nyaman digunakan.',
                'price' => 750000,
                'image_url' => 'https://source.unsplash.com/random/300x200/?shoes',
                'category_id' => 2,
            ],
            [
                'name' => 'Nasi Goreng Spesial',
                'description' => 'Menu nasi goreng lezat dengan topping ekstra.',
                'price' => 35000,
                'image_url' => 'https://source.unsplash.com/random/300x200/?food',
                'category_id' => 3,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}