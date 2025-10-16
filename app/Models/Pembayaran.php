<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    
    protected $fillable = [
        'siswa_id',
        'jenis_pembayaran',
        'periode',
        'jumlah',
        'tanggal_jatuh_tempo',
        'tanggal_pembayaran',
        'status',
        'metode_pembayaran',
        'bukti_pembayaran',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_pembayaran' => 'date',
        'jumlah' => 'decimal:2'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function getStatusLabelAttribute()
    {
        switch ($this->status) {
            case 'paid':
                return '<span class="badge badge-success">Lunas</span>';
            case 'pending':
                return '<span class="badge badge-warning">Belum Lunas</span>';
            case 'overdue':
                return '<span class="badge badge-danger">Terlambat</span>';
            default:
                return '<span class="badge badge-secondary">Unknown</span>';
        }
    }
}