<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategorisSeeder extends Seeder
{
    public function run(): void
    {
        $timestamp = now();
        DB::table('kategoris')->insert([
            [
                'kategori' => 'Roti',
                'keterangan' => 'Roti Kemasan',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'kategori' => 'Wafer',
                'keterangan' => 'Wafer Kemasan',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'kategori' => 'Minuman',
                'keterangan' => 'Minuman Gelas',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]
        ]);
    }
}
