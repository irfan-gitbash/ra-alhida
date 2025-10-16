<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Guru;
use Illuminate\Support\Facades\DB;

class GuruSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Hapus data lama jika ada
        DB::table('guru')->truncate();
        
        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $gurus = [
            [
                'nama_lengkap' => 'Wantini, S.Pd.I',
                'jabatan' => 'Kepala Sekolah',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1980-05-15',
                'alamat' => 'Jl. Raya No. 123, Jakarta',
                'no_handphone' => '081234567890',
                'pendidikan' => 'S1 Pendidikan Islam',
                'status' => 'aktif'
            ],
            [
                'nama_lengkap' => 'Ruri Nurmalia',
                'jabatan' => 'TU & Operator',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1985-08-20',
                'alamat' => 'Jl. Merdeka No. 456, Bandung',
                'no_handphone' => '081234567891',
                'pendidikan' => 'S1 Administrasi',
                'status' => 'aktif'
            ],
            [
                'nama_lengkap' => 'Isti Yuliana, S.Pd',
                'jabatan' => 'Guru',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1990-03-10',
                'alamat' => 'Jl. Pendidikan No. 789, Surabaya',
                'no_handphone' => '081234567892',
                'pendidikan' => 'S1 Pendidikan',
                'status' => 'aktif'
            ],
            [
                'nama_lengkap' => 'Siti Luthfiah, S.Pd',
                'jabatan' => 'Guru',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1988-12-05',
                'alamat' => 'Jl. Guru No. 321, Yogyakarta',
                'no_handphone' => '081234567893',
                'pendidikan' => 'S1 Pendidikan',
                'status' => 'aktif'
            ]
        ];

        foreach ($gurus as $guru) {
            Guru::create($guru);
        }
    }
}
