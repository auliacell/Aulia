<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Counter;

class CounterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Counter::create([
            'name' => 'Konter A',
            'address' => 'Jln. X',
        ]);

        Counter::create([
            'name' => 'Konter B',
            'address' => 'Jln. Y',
        ]);
    }
}
