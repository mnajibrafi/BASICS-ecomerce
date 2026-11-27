<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\CustomerModule\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'description' => 'Administrator']
        );
        $admin = User::updateOrCreate(
            ['email' => config('app.admin.email')],
            [
                'name' => 'Administrator',
                'password' => config('app.admin.password'),
            ]
        );
        $admin->forceFill(['email_verified_at' => now()])->save();
        $admin->roles()->sync([$adminRole->id]);
    }
}
