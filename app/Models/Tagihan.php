<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'siswa_id',
        'jenis_pembayaran',
        'jumlah',
        'tanggal_pembayaran',
        'tanggal_jatuh_tempo',
        'status',
        'metode_pembayaran',
        'bukti_pembayaran',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'jumlah' => 'decimal:2'
    ];

    // Relationships
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Scopes
    public function scopeLunas($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeBelumLunas($query)
    {
        return $query->whereIn('status', ['pending', 'overdue']);
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'paid' => '✅ Lunas',
            'pending' => '❌ Belum',
            'overdue' => '⚠️ Terlambat',
            default => '❌ Belum'
        };
    }

    public function getPeriodeAttribute()
    {
        return $this->tanggal_jatuh_tempo->format('m/Y');
    }
}