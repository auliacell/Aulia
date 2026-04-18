<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'unique_code' => '08042026001',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'total_points' => 500,
        ]);

        Customer::create([
            'unique_code' => '08042026002',
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'phone' => '081234567891',
            'total_points' => 1200,
        ]);

        Customer::create([
            'unique_code' => '08042026003',
            'name' => 'Ahmad Wijaya',
            'email' => null,
            'phone' => '081234567892',
            'total_points' => 300,
        ]);
    }
}
