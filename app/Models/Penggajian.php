<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Penggajian extends Model
{
    use HasFactory;

    protected $table = 'penggajian';

    protected $fillable = [
        'guru_id',
        'gaji_pokok',
        'periode_bulan',
        'periode_tahun',
        'status',
        'tanggal_bayar',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'gaji_pokok' => 'decimal:2'
    ];

    // Relationship dengan tabel guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    // Accessor untuk format periode
    public function getFormattedPeriodeAttribute()
    {
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        return $bulan[$this->periode_bulan] . ' ' . $this->periode_tahun;
    }

    // Accessor untuk format gaji
    public function getFormattedGajiAttribute()
    {
        return 'Rp ' . number_format($this->gaji_pokok, 0, ',', '.');
    }

    // Scope untuk filter berdasarkan status
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Scope untuk filter berdasarkan periode
    public function scopePeriode($query, $bulan, $tahun)
    {
        return $query->where('periode_bulan', $bulan)
                    ->where('periode_tahun', $tahun);
    }
}