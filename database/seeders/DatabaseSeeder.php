<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Membuat akun admin awal untuk login.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tokoagung.com'],
            [
                'name'     => 'Admin Toko Agung',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}