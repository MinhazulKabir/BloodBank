<?php

namespace Database\Seeders;

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'password' => '$2y$10$2kK/Yjku2V2DvpXtBJMlMO3/k3vz4.TAT7wBBWwsWCNJnmTw5A4RK',
                'role_id' => User::ROLE_ADMIN,
            ],
            [
                'id' => 2,
                'name' => 'Minhazul Kabir',
                'email' => 'kabir110409@acc.edu.bd',
                'password' => '$2y$10$HqQzk.ZE78tdY6sOBzThqeo4yHpWgLwh4Jq0fXtpo7i2nJr3NA2SO',
                'role_id' => User::ROLE_ADMIN,
            ],
            [
                'id' => 3,
                'name' => 'Donor Demo User',
                'email' => 'donor@bloodbank.test',
                'password' => Hash::make('password'),
                'role_id' => User::ROLE_USER,
            ],
        ];

        foreach ($items as $item) {
            User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => $item['password'],
                    'role_id' => $item['role_id'],
                ]
            );
        }
    }
}
