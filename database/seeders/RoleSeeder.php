<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'SuperAdmin',
                'guard_name' => 'web',
                'slug' => 'super_admin',
            ],
            [
                'name' => 'Admin',
                'guard_name' => 'web',
                'slug' => 'admin',
            ],
            [
                'name' => 'User',
                'guard_name' => 'web',
                'slug' => 'user',
            ],
        ];

        foreach ($roles as $role) {
            \Spatie\Permission\Models\Role::firstOrCreate($role);
        }
    }
}
