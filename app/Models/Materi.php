<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materi';

    protected $fillable = [
        'judul_materi',
        'deskripsi',
        'mata_pelajaran_id',
        'guru_id',
        'kelas_id',
        'file_pdf',
        'gambar',
        'youtube_url',
        'status',
        'tanggal_dibuat'
    ];

    protected $casts = [
        'tanggal_dibuat' => 'date',
    ];

    // Relasi ke MataPelajaran
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    // Relasi ke Guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    // Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi many-to-many ke Siswa (untuk assignment)
    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'materi_siswa', 'materi_id', 'siswa_id')
                    ->withPivot('status_baca', 'tanggal_baca')
                    ->withTimestamps();
    }

    // Scope untuk materi aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Accessor untuk format file PDF
    public function getFilePdfUrlAttribute()
    {
        if ($this->file_pdf) {
            return asset('storage/materi/pdf/' . $this->file_pdf);
        }
        return null;
    }

    // Accessor untuk format gambar
    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/materi/gambar/' . $this->gambar);
        }
        return null;
    }

    // Accessor untuk embed YouTube URL
    public function getYoutubeEmbedUrlAttribute()
    {
        if ($this->youtube_url) {
            // Convert YouTube URL to embed format
            $videoId = null;
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->youtube_url, $matches)) {
                $videoId = $matches[1];
            }
            
            if ($videoId) {
                return "https://www.youtube.com/embed/{$videoId}";
            }
        }
        return null;
    }
}