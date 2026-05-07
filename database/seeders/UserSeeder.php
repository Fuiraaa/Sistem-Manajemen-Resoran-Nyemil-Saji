<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Admin Nyemil Saji',
            'email' => 'admin@nyemilsaji.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890'
        ]);
        $admin->assignRole('admin');

        // Create Kasir
        $kasir = User::create([
            'name' => 'Kasir Nyemil Saji',
            'email' => 'kasir@nyemilsaji.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'phone' => '081234567891'
        ]);
        $kasir->assignRole('kasir');

        // Create Koki
        $koki = User::create([
            'name' => 'Koki Nyemil Saji',
            'email' => 'koki@nyemilsaji.com',
            'password' => Hash::make('password'),
            'role' => 'koki',
            'phone' => '081234567892'
        ]);
        $koki->assignRole('koki');
    }
}