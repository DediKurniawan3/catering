<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@catering.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'dapur@catering.com'],
            [
                'name' => 'Dapur',
                'password' => Hash::make('dapur123'),
                'role' => 'dapur',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@catering.com'],
            [
                'name' => 'Pelanggan',
                'password' => Hash::make('pelanggan123'),
                'role' => 'pelanggan',
            ]
        );
    }
}
