<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPembelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pembelajaran';

    protected $fillable = [
        'kelas_id',
        'guru_id',
        'mata_pelajaran_id',
        'tema',
        'sub_tema',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'tahun_ajaran_id',
        'semester_id',
        'status'
    ];

    protected $casts = [
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    public function kelas()
    {
        return $this->belongsTo(MasterData::class, 'kelas_id');
    }

    public function guru()
    {
        return $this->belongsTo(GuruKaryawan::class, 'guru_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MasterData::class, 'mata_pelajaran_id');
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