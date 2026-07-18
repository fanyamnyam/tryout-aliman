<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Syafira Fanya',
            'username' => 'admin01',
            'password' => Hash::make('admincangtik'),
            'role' => 'admin',
            'gender' => 'P',
            'class' => 'Admin',
        ]);
    }
}