<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pelajaran';

    protected $fillable = [
        'guru_id',
        'kelas_id',
        'mata_pelajaran_id',
        'waktu_mengajar_id',
        'hari',
        'tanggal',
        'bulan',
        'tahun',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'bulan' => 'integer',
        'tahun' => 'integer'
    ];

    // Relasi ke Guru
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    // Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Relasi ke Mata Pelajaran
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    // Relasi ke Waktu Mengajar
    public function waktuMengajar()
    {
        return $this->belongsTo(WaktuMengajar::class);
    }

    // Scope untuk filter aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Scope untuk filter berdasarkan hari
    public function scopeByHari($query, $hari)
    {
        return $query->where('hari', $hari);
    }

    // Scope untuk filter berdasarkan kelas
    public function scopeByKelas($query, $kelasId)
    {
        return $query->where('kelas_id', $kelasId);
    }

    // Scope untuk filter berdasarkan guru
    public function scopeByGuru($query, $guruId)
    {
        return $query->where('guru_id', $guruId);
    }

    // Accessor untuk nama hari dalam bahasa Indonesia
    public function getHariIndonesiaAttribute()
    {
        $hari = [
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu'
        ];

        return $hari[$this->hari] ?? ucfirst($this->hari);
    }

    // Accessor untuk nama bulan dalam bahasa Indonesia
    public function getBulanIndonesiaAttribute()
    {
        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        return $bulan[$this->bulan] ?? $this->bulan;
    }

    // Method untuk mendapatkan siswa berdasarkan kelas
    public function getSiswaByKelas()
    {
        return Siswa::where('kelas_id', $this->kelas_id)->orderBy('nama_lengkap')->get();
    }

    // Method untuk format tanggal lengkap
    public function getTanggalLengkapAttribute()
    {
        return $this->tanggal->format('d') . ' ' . $this->bulan_indonesia . ' ' . $this->tahun;
    }

    // Method untuk cek apakah jadwal bentrok
    public static function cekBentrok($guruId, $kelasId, $hari, $tanggal, $waktuMengajarId, $excludeId = null)
    {
        $query = self::where('hari', $hari)
                    ->where('tanggal', $tanggal)
                    ->where('waktu_mengajar_id', $waktuMengajarId)
                    ->where('status', 'aktif');

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        // Cek bentrok guru atau kelas
        return $query->where(function($q) use ($guruId, $kelasId) {
            $q->where('guru_id', $guruId)
              ->orWhere('kelas_id', $kelasId);
        })->exists();
    }
}