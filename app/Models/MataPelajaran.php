<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'guru_pengampu',
        'kkm',
    ];

    protected $casts = [
        'kkm' => 'integer'
    ];

    // Relasi dengan Guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_pengampu');
    }

    // Relasi many-to-many ke Kelas
    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_mata_pelajaran');
    }
}
