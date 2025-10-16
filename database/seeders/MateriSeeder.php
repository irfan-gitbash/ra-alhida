<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Guru;
use App\Models\Kelas;

class MateriSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Ambil data yang diperlukan
        $mataPelajaran = MataPelajaran::first();
        $guru = Guru::first();
        $kelas = Kelas::first();

        if ($mataPelajaran && $guru && $kelas) {
            $materiData = [
                [
                    'judul_materi' => 'Pengenalan Huruf Hijaiyah',
                    'deskripsi' => 'Materi pembelajaran mengenai huruf-huruf hijaiyah untuk anak-anak',
                    'mata_pelajaran_id' => $mataPelajaran->id,
                    'guru_id' => $guru->id,
                    'kelas_id' => $kelas->id,
                    'youtube_url' => 'https://www.youtube.com/watch?v=example1',
                    'status' => 'aktif',
                    'tanggal_dibuat' => now()->format('Y-m-d'),
                ],
                [
                    'judul_materi' => 'Belajar Angka 1-10',
                    'deskripsi' => 'Pembelajaran angka dasar untuk anak usia dini',
                    'mata_pelajaran_id' => $mataPelajaran->id,
                    'guru_id' => $guru->id,
                    'kelas_id' => $kelas->id,
                    'youtube_url' => 'https://www.youtube.com/watch?v=example2',
                    'status' => 'aktif',
                    'tanggal_dibuat' => now()->format('Y-m-d'),
                ],
            ];

            foreach ($materiData as $data) {
                Materi::create($data);
            }
        }
    }
}