<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserRoleSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Waxroom',
            'email' => 'admin@waxroom.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin Waxroom',
        ]);

        User::create([
            'name' => 'Operator Waxroom',
            'email' => 'operator@waxroom.com',
            'password' => Hash::make('password123'),
            'role' => 'Operator Waxroom',
        ]);

        User::create([
            'name' => 'Supervisor Waxroom',
            'email' => 'supervisor@waxroom.com',
            'password' => Hash::make('password123'),
            'role' => 'Supervisor Waxroom',
        ]);
    }
}