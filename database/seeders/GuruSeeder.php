<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Imron Rosadi',
            'username' => '081234567890', // nomor HP untuk login
            'password' => Hash::make('Budi123!'),
            'role' => 'guru',
            'gender' => 'L',
            'class' => null,
            'angkatan' => null,
            'student_nisn' => null,
        ]);

        User::create([
            'name' => 'Ntin Pringatin, S.Pd.',
            'username' => '081298765432',
            'password' => Hash::make('buntincantik'),
            'role' => 'guru',
            'gender' => 'P',
            'class' => null,
            'angkatan' => null,
            'student_nisn' => null,
        ]);
    }
}