<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create default Admin account
        User::create([
            'UserNama' => 'Admin PASTAR',
            'UserNamaToko' => null,
            'UserRole' => 'Admin',
            'UserSellerStatus' => 'None',
            'UserEmail' => 'admin@pastar.com',
            'UserPassword' => bcrypt('admin123'),
            'UserNomorTelepon' => '081234567890',
            'UserAlamat' => 'Kantor PASTAR',
            'UserGambar' => null,
        ]);

        // Create default Penjual account
        User::create([
            'UserNama' => 'Toko Sayur Segar',
            'UserNamaToko' => 'Sayur Segar Jaya',
            'UserRole' => 'Penjual',
            'UserSellerStatus' => 'Aktif',
            'UserEmail' => 'penjual@pastar.com',
            'UserPassword' => bcrypt('penjual123'),
            'UserNomorTelepon' => '082345678901',
            'UserAlamat' => 'Pasar Tradisional Blok A',
            'UserGambar' => null,
        ]);

        // Create default Pembeli account
        User::create([
            'UserNama' => 'Pembeli Demo',
            'UserNamaToko' => null,
            'UserRole' => 'Pembeli',
            'UserSellerStatus' => 'None',
            'UserEmail' => 'pembeli@pastar.com',
            'UserPassword' => bcrypt('pembeli123'),
            'UserNomorTelepon' => '083456789012',
            'UserAlamat' => 'Jl. Contoh No. 123',
            'UserGambar' => null,
        ]);
    }
}


