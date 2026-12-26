<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // $this->call([
        //     KategorisSeeder::class,
        //     MerekSeeder::class,
        //     ProductsSeeder::class,
        // ]);

        User::truncate();
        User::factory(100)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('adminpassword')
        ]);
    }
}