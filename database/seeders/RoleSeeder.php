<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Hapus data lama jika ada
        DB::table('roles')->truncate();

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert semua role yang diperlukan
        Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator',
            'description' => 'Full system access and management'
        ]);

        Role::create([
            'name' => 'siswa',
            'display_name' => 'Siswa',
            'description' => 'Student access to view materials and assignments'
        ]);
    }
}
