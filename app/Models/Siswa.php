<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'nama_lengkap',
        'nisn',
        'nik',
        'umur',
        'bulan',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'mata_pelajaran_id',
        'kelas_id',
        'alamat',
        'no_telepon',
        'nama_ayah_kandung',
        'nama_ibu_kandung',
        'nama_wali',
        'user_id'
        // Hapus 'nama_orangtua' karena tidak ada di database
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];


    // Mutator untuk hash password

    // Accessor untuk menghitung umur otomatis dari tanggal lahir
    public function getUmurAttribute()
    {
        if ($this->tanggal_lahir) {
            return Carbon::parse($this->tanggal_lahir)->age;
        }
        return $this->attributes['umur'] ?? null;
    }

    // Accessor untuk format jenis kelamin
    public function getJenisKelaminTextAttribute()
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    // Relationships


    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class);
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi many-to-many ke Materi (untuk assignment)
    public function materi()
    {
        return $this->belongsToMany(Materi::class, 'materi_siswa', 'siswa_id', 'materi_id')
                    ->withPivot('status_baca', 'tanggal_baca')
                    ->withTimestamps();
    }

    // Scope untuk siswa aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
