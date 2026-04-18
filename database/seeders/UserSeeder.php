<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Counter;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $counterA = Counter::where('name', 'Konter A')->first();

        // 1. SUPERADMIN DEVELOPER (auliacell) - Akses penuh untuk coding/design
        $superadminDev = User::where('username', 'auliacell')->first();
        if ($superadminDev) {
            $superadminDev->update([
                'name' => 'Superadmin Developer',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('12345@@//'),
                'role' => 'superadmin',
                'counter_id' => $counterA->id ?? null,
                'permissions' => [], // Tidak perlu permissions, akses penuh
            ]);
        } else {
            User::create([
                'name' => 'Superadmin Developer',
                'username' => 'auliacell',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('12345@@//'),
                'role' => 'superadmin',
                'counter_id' => $counterA->id ?? null,
                'permissions' => [],
            ]);
        }

        // 2. OWNER (Pemilik Bisnis) - Akses sesuai permission di gambar
        $owner = User::where('username', 'owner')->first();
        if ($owner) {
            $owner->update([
                'name' => 'Owner',
                'email' => 'owner@gmail.com',
                'password' => Hash::make('12345@@//'),
                'role' => 'owner',
                'counter_id' => $counterA->id ?? null,
                'permissions' => ['full', 'input_data', 'edit_all', 'delete', 'edit_customer_only', 'transaction', 'action_reward'],
            ]);
        } else {
            User::create([
                'name' => 'Owner',
                'username' => 'owner',
                'email' => 'owner@gmail.com',
                'password' => Hash::make('12345@@//'),
                'role' => 'owner',
                'counter_id' => $counterA->id ?? null,
                'permissions' => ['full', 'input_data', 'edit_all', 'delete', 'edit_customer_only', 'transaction', 'action_reward'],
            ]);
        }
    }
}
