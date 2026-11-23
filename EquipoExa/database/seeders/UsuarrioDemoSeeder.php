<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsuarrioDemoSeeder extends Seeder
{

    public function run(): void
    {
            User::updateOrCreate (
                ['email' => 'admin'],
                ['name' => 'prueba',
                'password' => Hash::make('12345678')]
            );
    }
}
