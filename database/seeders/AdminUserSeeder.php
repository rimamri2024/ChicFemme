<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'rimamri@gmail.com'],
            [
                'name' => 'Rim Amri',
                'password' => Hash::make('rim12345'),
                'is_admin' => true,
            ]
        );
    }
}
