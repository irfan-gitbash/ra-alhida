<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Jalankan seeder dalam urutan yang benar karena ada dependency
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            GuruSeeder::class,
            PenggajianSeeder::class,
        ]);
    }
}
