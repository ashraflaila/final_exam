<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            ['name' => 'ashraf', 'email' => 'alice@example.com', 'password' => Hash::make('password')],
            ['name' => 'omar', 'email' => 'bob@example.com', 'password' => Hash::make('password')],
            ['name' => 'ali', 'email' => 'charlie@example.com', 'password' => Hash::make('password')],
        ];

    foreach ($users as $user) {
        \App\Models\User::create($user);
    }
    }
}
