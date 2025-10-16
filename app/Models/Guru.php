<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'nama_lengkap',
        'jabatan',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_handphone',
        'pendidikan',
        'status'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relationship dengan tabel lain
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    public function mataPelajaran()
    {
        return $this->hasMany(MataPelajaran::class, 'guru_pengampu');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function penggajian()
    {
        return $this->hasMany(Penggajian::class, 'guru_id');
    }

    // Scope untuk filter guru aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Accessor untuk format tanggal lahir
    public function getFormattedTanggalLahirAttribute()
    {
        return $this->tanggal_lahir ? $this->tanggal_lahir->format('d/m/Y') : '-';
    }

    // Accessor untuk tempat tanggal lahir
    public function getTempatTanggalLahirAttribute()
    {
        return $this->tempat_lahir . ', ' . $this->formatted_tanggal_lahir;
    }
}
