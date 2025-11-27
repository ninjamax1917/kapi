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
    public function run()
    {
        Product::insert([
            [
                'title' => 'Охотничья',
                'imageUrl' => '/images/products/piccy/hunting.png',
                'price' => 450,
                'category_id' => 1,
            ],
            [
                'title' => 'С ананасами',
                'imageUrl' => '/images/products/piccy/ananas.png',
                'price' => 500,
                'category_id' => 2,
            ],
            [
                'title' => 'Сырная',
                'imageUrl' => '/images/products/piccy/cheese.png',
                'price' => 400,
                'category_id' => 3,
            ],

            [
                'title' => 'Беконара',
                'imageUrl' => '/images/products/piccy/beckon.png',
                'price' => 400,
                'category_id' => 3,
            ],

            [
                'title' => 'Пепперони',
                'imageUrl' => '/images/products/piccy/pepperoni.png',
                'price' => 400,
                'category_id' => 3,
            ],

            [
                'title' => 'Морская',
                'imageUrl' => '/images/products/piccy/sea.png',
                'price' => 400,
                'category_id' => 3,
            ],
        ]);
    }
}
