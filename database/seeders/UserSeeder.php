<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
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
        DB::table('users')->truncate();
        
        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        // Ambil role admin
        $adminRole = Role::where('name', 'admin')->first();
        
        // Buat user admin (irfan@gmail.com)
        User::create([
            'name' => 'Irfan Administrator',
            'username' => 'irfan_admin',
            'email' => 'irfan@gmail.com',
            'password' => Hash::make('monyed8844'),
            'role_id' => $adminRole->id,
            'phone' => '081234567890',
            'address' => 'Alamat Admin',
            'status' => 'active',
        ]);
    }
}
