<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaian';

    protected $fillable = [
        'siswa_id',
        'mata_pelajaran_id',
        'guru_id',
        'jenis_penilaian',
        'nilai',
        'grade',
        'catatan',
        'tanggal_penilaian',
        'tahun_ajaran_id',
        'semester_id'
    ];

    protected $casts = [
        'tanggal_penilaian' => 'date',
        'nilai' => 'decimal:2',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function kategoriNilai()
    {
        return $this->belongsTo(KategoriNilai::class, 'jenis_penilaian', 'kode_kategori');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(MasterData::class, 'tahun_ajaran_id');
    }

    public function semester()
    {
        return $this->belongsTo(MasterData::class, 'semester_id');
    }
}