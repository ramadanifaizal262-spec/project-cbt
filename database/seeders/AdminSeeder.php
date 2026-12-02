<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun admin. Email dan password admin disimpan di sini.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@wikrama.sch.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );
    }
}