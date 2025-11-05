<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\View\Components\Info;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Whoops\Run;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class
        ]);
        // User::factory(100)->create();
        $user = User::create([
            'name' => 'Superadmin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password'),
        ]);

        $user->assignRole('SuperAdmin');
        $role = Role::where('slug', 'super_admin')->first();
        if ($role) {
            $role->givePermissionTo(Permission::all());
        }
    }
}
