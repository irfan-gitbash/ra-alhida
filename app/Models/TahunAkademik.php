<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAkademik extends Model
{
    use HasFactory;

    protected $table = 'tahun_akademik';

    protected $fillable = [
        'tahun',
        'status',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Scope untuk tahun akademik aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Relasi dengan siswa melalui master_data
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'tahun_ajaran_id');
    }

    // Relasi dengan jadwal pembelajaran
    public function jadwalPembelajaran()
    {
        return $this->hasMany(JadwalPembelajaran::class, 'tahun_ajaran_id');
    }
}
