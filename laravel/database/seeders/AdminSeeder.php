<?php

namespace Database\Seeders;

use App\Models\Kullanici;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Kullanici::updateOrCreate(
            ['email' => 'admin@eticaret.com'],
            [
                'ad' => 'Sistem',
                'soyad' => 'Yöneticisi',
                'sifre' => Hash::make('Admin123!'),
                'rol' => 'admin',
            ]
        );
    }
}