<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Dongle USB WiFi',
            'description' => 'USB WiFi adapter untuk koneksi internet nirkabel',
            'price' => 75000,
            'points_reward' => 75,
            'stock' => 50,
            'image' => 'products/dongle.jpg',
        ]);

        Product::create([
            'name' => 'Kabel LAN Cat6',
            'description' => 'Kabel jaringan Cat6 panjang 5 meter',
            'price' => 50000,
            'points_reward' => 50,
            'stock' => 100,
            'image' => 'products/kabel-lan.jpg',
        ]);

        Product::create([
            'name' => 'Printer Thermal',
            'description' => 'Printer thermal untuk kasir dan struk',
            'price' => 1500000,
            'points_reward' => 1500,
            'stock' => 10,
            'image' => 'products/printer.jpg',
        ]);

        Product::create([
            'name' => 'Router WiFi',
            'description' => 'Router WiFi dual band untuk jaringan rumah',
            'price' => 350000,
            'points_reward' => 350,
            'stock' => 25,
            'image' => 'products/router.jpg',
        ]);
    }
}
