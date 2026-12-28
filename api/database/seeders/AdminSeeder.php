<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = config('app.admin.email');
        $password = config('app.admin.password');

        if (app()->isProduction() && (blank($email) || blank($password))) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD before seeding the production administrator.');
        }

        $adminRole = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web',
        ]);

        foreach (['Staff', 'Security'] as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $admin = User::firstOrCreate(
            [
                'email' => $email ?: 'admin@smartvisitor.com',
            ],
            [
                'name' => 'System Administrator',
                'password' => Hash::make($password ?: 'Password@12345'),
            ]
        );

        $admin->assignRole($adminRole);
    }
}