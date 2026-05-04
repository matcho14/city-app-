<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin Matcho',
            'email' => 'matcho1419@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('marwamai1986'),
            'is_admin' => true,
        ]);
    }
}
