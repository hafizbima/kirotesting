<?php

namespace Database\Seeders;

use App\Models\Tournament;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@dbc.com'],
            [
                'name'     => 'Admin DBC',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Wasit user
        User::updateOrCreate(
            ['email' => 'wasit@dbc.com'],
            [
                'name'     => 'Wasit DBC',
                'password' => Hash::make('password'),
                'role'     => 'wasit',
            ]
        );

        // Sample tournament
        Tournament::updateOrCreate(
            ['name' => 'DBC Cup 2026', 'year' => 2026],
            [
                'point_target' => 40,
                'status'       => 'draft',
            ]
        );
    }
}
