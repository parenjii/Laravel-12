<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        $timestamp = now();
        DB::table('products')->truncate();
        DB::table('products')->insert([
            [
                'nama' => 'Roti Sari',
                'id_kategori' => 1,
                'id_merek' => 1,
                'qty' => 10,
                'harga_beli' => 6000,
                'harga_jual' => 9000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               'nama' => 'Nabati Wafer Cheese',
                'id_kategori' => 1,
                'id_merek' => 2,
                'qty' => 10,
                'harga_beli' => 6000,
                'harga_jual' => 9000,
                'created_at' => now(),
                'updated_at' => now(), 
            ],
            [
               'nama' => 'Kopikap',
                'id_kategori' => 1,
                'id_merek' => 2,
                'qty' => 10,
                'harga_beli' => 6000,
                'harga_jual' => 9000,
                'created_at' => now(),
                'updated_at' => now(), 
            ]
        ]);

    }
}
