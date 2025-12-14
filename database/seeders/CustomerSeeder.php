<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Customer::create([
            'business_unit_id' => 1,
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '081234567890',
            'address' => '123 Main Street',
        ]);

        Customer::create([
            'business_unit_id' => 2,
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '089876543210',
            'address' => '456 Oak Avenue',
        ]);
    }
}