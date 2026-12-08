<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoStaffSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Demo darbinieks',
                'email' => 'staff@example.test',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'is_staff' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}