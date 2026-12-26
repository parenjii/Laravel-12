<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MerekSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $timestamp = now();
        DB::table('merek')->insert([
            [
                'id_merek' => 1,
                'nama_merek' => 'Sari Roti',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'id_merek' => 2,
                'nama_merek' => 'Nabati',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'id_merek' => 3,
                'nama_merek' => 'Torabika',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]
        ]);
    }
}
