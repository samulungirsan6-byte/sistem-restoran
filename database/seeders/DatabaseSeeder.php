<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengujian untuk 3 Role
        User::create([
            'name' => 'Admin Restoran',
            'email' => 'admin@restoran.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Pelayan Budi',
            'email' => 'pelayan@restoran.test',
            'password' => Hash::make('password'),
            'role' => 'pelayan',
        ]);

        User::create([
            'name' => 'Pelanggan Sari',
            'email' => 'pelanggan@restoran.test',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
        ]);

        // 2. Data Master Kategori & Menu Awal
        $makanan = Category::create(['name' => 'Makanan Utama', 'slug' => 'makanan-utama']);
        $minuman = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);

        Menu::create([
            'category_id' => $makanan->id,
            'name' => 'Nasi Goreng Spesial',
            'description' => 'Nasi goreng dengan ayam suwir, telur mata sapi, dan acar.',
            'price' => 25000,
            'stock' => 50,
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $minuman->id,
            'name' => 'Es Teh Manis',
            'description' => 'Teh melati segar dingin.',
            'price' => 6000,
            'stock' => 100,
            'is_available' => true,
        ]);

        // 3. Data Master Meja
        foreach (range(1, 5) as $nomor) {
            Table::create([
                'table_number' => 'Meja 0' . $nomor,
                'capacity' => 4,
                'status' => 'available',
            ]);
        }
    }
}