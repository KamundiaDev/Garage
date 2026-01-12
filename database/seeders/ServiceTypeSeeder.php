<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //<?php


        DB::table('services')->insert([
            ['name' => 'Oil Change', 'price' => 2500, 'description' => 'Engine oil replacement with filter', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Brake Service', 'price' => 3500, 'description' => 'Brake pad and disc inspection/replacement', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Battery Check', 'price' => 1000, 'description' => 'Battery health and voltage check', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tyre Rotation', 'price' => 1500, 'description' => 'Rotate and balance wheels', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'AC Service', 'price' => 4000, 'description' => 'Air conditioning refill and diagnostics', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Engine Diagnostics', 'price' => 3000, 'description' => 'Full engine scan and fault detection', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Wheel Alignment', 'price' => 2000, 'description' => 'Correct camber, toe, and caster', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Suspension Repair', 'price' => 5000, 'description' => 'Shock absorbers, springs, struts repair/replacement', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}

