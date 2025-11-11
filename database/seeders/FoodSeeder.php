<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('foods')->insert([
            [
                'foodName'      => 'Grilled Salmon',
                'foodPrice'     => 12.99,
                'foodCategory'  => 'Seafood',
                'foodCalories'  => 450,
                'foodAvailable' => true,
            ],
            [
                'foodName'      => 'Kung Pao Chicken',
                'foodPrice'     => 10.50,
                'foodCategory'  => 'Chinese',
                'foodCalories'  => 600,
                'foodAvailable' => true,
            ],
            [
                'foodName'      => 'Bibimbap',
                'foodPrice'     => 11.00,
                'foodCategory'  => 'Korean',
                'foodCalories'  => 700,
                'foodAvailable' => true,
            ],
            [
                'foodName'      => 'Cheeseburger',
                'foodPrice'     => 5.99,
                'foodCategory'  => 'Fastfood',
                'foodCalories'  => 750,
                'foodAvailable' => true,
            ],
            [
                'foodName'      => 'Fried Shrimp',
                'foodPrice'     => 9.50,
                'foodCategory'  => 'Seafood',
                'foodCalories'  => 500,
                'foodAvailable' => true,
            ],
            [
                'foodName'      => 'Sweet and Sour Pork',
                'foodPrice'     => 10.00,
                'foodCategory'  => 'Chinese',
                'foodCalories'  => 650,
                'foodAvailable' => false,
            ],
            [
                'foodName'      => 'Kimchi Stew',
                'foodPrice'     => 9.75,
                'foodCategory'  => 'Korean',
                'foodCalories'  => 550,
                'foodAvailable' => true,
            ],
            [
                'foodName'      => 'French Fries',
                'foodPrice'     => 2.99,
                'foodCategory'  => 'Fastfood',
                'foodCalories'  => 350,
                'foodAvailable' => true,
            ],
            [
                'foodName'      => 'Crab Cakes',
                'foodPrice'     => 13.50,
                'foodCategory'  => 'Seafood',
                'foodCalories'  => 600,
                'foodAvailable' => true,
            ],
            [
                'foodName'      => 'Chow Mein',
                'foodPrice'     => 9.25,
                'foodCategory'  => 'Chinese',
                'foodCalories'  => 550,
                'foodAvailable' => true,
            ],
        ]);
    }
}
