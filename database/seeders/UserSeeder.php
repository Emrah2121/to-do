<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Əmrah Əliyev',
            'email' => 'emrah@gmail.com',
            'password' => Hash::make('emrah123'),
        ]);

        User::create([
            'name' => 'Perviz',
            'email' => 'perviz@gmail.com',
            'password' => Hash::make('perviz123'),
        ]);
    }
}
