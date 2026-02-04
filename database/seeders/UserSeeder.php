<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('role', 'admin')->first();
        $userRole  = Role::where('role', 'user')->first();

        // Admin
        User::firstOrCreate(
            ['Username' => 'admin'],
            [
                'name'     => 'admin',
                'password' => Hash::make('1234'),
                'role_id'  => $adminRole->id,
            ]
        );

        // User biasa
        User::firstOrCreate(
            ['Username' => 'user'],
            [
                'name'     => 'user',
                'password' => Hash::make('1234'),
                'role_id'  => $userRole->id,
            ]
        );
    }
}
