<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['id' => UserRole::Admin->value, 'title' => 'Administrator (can create other users)'],
            ['id' => UserRole::User->value, 'title' => 'Simple user'],
        ];

        foreach ($items as $item) {
            Role::updateOrCreate(['id' => $item['id']], ['title' => $item['title']]);
        }
    }
}
