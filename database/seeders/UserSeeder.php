<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Manajer',
            'password' => Hash::make('manajer123'),
            'role' => 'Manajer',
        ]);

        User::create([
            'name' => 'Kasir',
            'password' => Hash::make('kasir123'),
            'role' => 'Kasir',
        ]);
    }
}
