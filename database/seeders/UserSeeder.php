<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            'name' => 'Admin User',
            'email' => 'admin@mailinator.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Requester User',
            'email' => 'requester@mailinator.com',
            'password' => Hash::make('password'),
            'role' => 'requester'
        ]);

        User::create([
            'name' => 'Contributor User',
            'email' => 'contributor@mailinator.com',
            'password' => Hash::make('password'),
            'role' => 'contributor'
        ]);
    }
}
