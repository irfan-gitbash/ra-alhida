<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'kode_kelas',
        'nama_kelas',
        'wali_kelas_id',
        'jumlah_pelajaran',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'jumlah_pelajaran' => 'integer',
    ];

    // Relasi ke Guru sebagai Wali Kelas
    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    // Relasi ke Siswa
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }

    // Relasi many-to-many ke MataPelajaran
    public function mataPelajaran()
    {
        return $this->belongsToMany(MataPelajaran::class, 'kelas_mata_pelajaran');
    }

    // Scope untuk kelas aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Accessor untuk nama lengkap kelas
    public function getNamaLengkapAttribute()
    {
        return $this->kode_kelas . ' - ' . $this->nama_kelas;
    }
}
