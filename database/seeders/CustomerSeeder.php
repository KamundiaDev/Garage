<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'John Mwangi',
            'phone' => '0712345678',
            'vehicle_number' => 'KBC 123A',
            'vehicle_model' => 'Toyota Probox',
        ]);

        Customer::create([
            'name' => 'Mary Wanjiku',
            'phone' => '0723456789',
            'vehicle_number' => 'KCD 456B',
            'vehicle_model' => 'Honda Fit',
        ]);

        Customer::create([
            'name' => 'Peter Otieno',
            'phone' => '0734567890',
            'vehicle_number' => 'KCE 789C',
            'vehicle_model' => 'Nissan X-Trail',
        ]);
    }
}
