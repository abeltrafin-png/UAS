<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BusinessUnit;

class BusinessUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BusinessUnit::create([
            'name' => 'Head Office',
            'status' => true,
        ]);

        BusinessUnit::create([
            'name' => 'Branch Office',
            'status' => true,
        ]);
    }
}