<?php

namespace Database\Seeders;

use App\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['id' => 1, 'title' => 'Administrator (can create other users)'],
            ['id' => 2, 'title' => 'Simple user'],
        ];

        foreach ($items as $item) {
            Role::updateOrCreate(['id' => $item['id']], ['title' => $item['title']]);
        }
    }
}
