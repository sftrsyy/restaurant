<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            [
                'username' => 'waiters',
                'password' => Hash::make('waiters123'),
                'role' => 'waiters',
            ],
            [
                'username' => 'kasir',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
            ],
            [
                'username' => 'owner',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
