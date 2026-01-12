<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\ServiceJob;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ServiceJobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $faker = Faker::create();
        $customers = Customer::all();
        $services = Service::all();

        if ($customers->isEmpty() || $services->isEmpty()) {
            $this->command->info('No customers or service types found. Seed them first!');
            return;
        }

        // Create 10 fake service jobs
        for ($i = 0; $i < 10; $i++) {
            $customer = $customers->random();
            $serviceType = $services->random();

            ServiceJob::create([
                'customer_id' => $customer->id,
                'service_id' => $serviceType->id,
                'labor_cost' => $faker->numberBetween(1000, 5000),
                'status' => $faker->randomElement(['pending', 'in_progress', 'completed']),
                'notes' => $faker->sentence(),
            ]);
        }
    }
}
