<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Penggajian;
use App\Models\Guru;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenggajianSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Hapus data lama jika ada
        DB::table('penggajian')->truncate();
        
        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $gurus = Guru::all();
        
        if ($gurus->count() > 0) {
            foreach ($gurus as $guru) {
                // Buat data penggajian untuk 3 bulan terakhir
                for ($i = 2; $i >= 0; $i--) {
                    $date = Carbon::now()->subMonths($i);
                    
                    // Tentukan gaji berdasarkan jabatan
                    $gaji = match($guru->jabatan) {
                        'Kepala Sekolah' => 5000000,
                        'TU & Operator' => 3000000,
                        'Guru' => 2500000,
                        default => 2000000
                    };
                    
                    // Status random (sebagian sudah dibayar, sebagian pending)
                    $status = $i > 0 ? 'dibayar' : 'pending';
                    $tanggalBayar = $status === 'dibayar' ? $date->copy()->addDays(25) : null;
                    
                    Penggajian::create([
                        'guru_id' => $guru->id,
                        'gaji_pokok' => $gaji,
                        'periode_bulan' => $date->month,
                        'periode_tahun' => $date->year,
                        'status' => $status,
                        'tanggal_bayar' => $tanggalBayar,
                        'keterangan' => $status === 'dibayar' ? 'Gaji bulan ' . $date->format('F Y') : null
                    ]);
                }
            }
        }
    }
}
