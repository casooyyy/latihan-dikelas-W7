<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Electronics',
                'description' => 'Gadgets and devices',
                'price' => 199.99,
                'category_id' => 1, // Assuming Electronics category has ID 1
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Veni cantik banget',
                'description' => 'Gadgets and devices',
                'price' => 199.99,
                'category_id' => 1, // Assuming Electronics category has ID 1
                'created_at' => now(),
                'updated_at' => now()
            ],

        ]);
    }
}
