<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterData extends Model
{
    use HasFactory;

    protected $table = 'master_data';

    protected $fillable = [
        'category',
        'code',
        'name',
        'description',
        'status'
    ];

    // Scopes untuk kategori
    public function scopeKelas($query)
    {
        return $query->where('category', 'kelas');
    }

    public function scopeMataPelajaran($query)
    {
        return $query->where('category', 'mata_pelajaran');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}