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
                'name' => 'Engine Oil 5W-30',
                'description' => 'High performance synthetic engine oil',
                'price' => 4200,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Oil Filter',
                'description' => 'Genuine oil filter for Honda & Toyota',
                'price' => 800,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Air Filter',
                'description' => 'Improves airflow and engine efficiency',
                'price' => 1200,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Brake Pads (Front)',
                'description' => 'Durable front brake pads',
                'price' => 6500,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Brake Pads (Front)',
                'description' => 'Durable front brake pads',
                'price' => 6500,
                'created_at' => now(), 'updated_at' => now()
            ],
        ]);
    }
}
