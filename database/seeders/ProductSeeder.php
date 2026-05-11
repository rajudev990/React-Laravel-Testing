<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'img' => 'adidas-running.jpg',
                'brand' => 'Adidas',
                'title' => 'Adidas Running Pro',
                'rating' => 4.5,
                'reviews' => 120,
                'sellPrice' => 2999.00,
                'orders' => '500',
                'mrp' => '3999',
                'discount' => 25,
                'category' => 'men',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'img' => 'puma-casual.jpg',
                'brand' => 'Puma',
                'title' => 'Puma Women Casual',
                'rating' => 4.2,
                'reviews' => 85,
                'sellPrice' => 2499.00,
                'orders' => '300',
                'mrp' => '3499',
                'discount' => 28,
                'category' => 'women',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
        ]);
    }
}