<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'أحمد المشرف',
            'username' => 'supervisor',
            'password' => Hash::make('123456'),
            'role' => 'Supervisor',
        ]);

        User::create([
            'name' => 'محمد المهندس',
            'username' => 'engineer',
            'password' => Hash::make('123456'),
            'role' => 'Engineer',
        ]);
    }
}
