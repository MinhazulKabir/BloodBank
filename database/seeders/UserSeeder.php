<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'password' => 'password',
                'role_id' => UserRole::Admin->value,
            ],
            [
                'name' => 'Minhazul Kabir',
                'email' => 'kabir110409@acc.edu.bd',
                'password' => 'password',
                'role_id' => UserRole::Admin->value,
            ],
            [
                'name' => 'Donor Demo User',
                'email' => 'donor@bloodbank.test',
                'password' => 'password',
                'role_id' => UserRole::User->value,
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
