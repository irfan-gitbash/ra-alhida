<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::orderBy('nama_lengkap', 'asc')->get();
        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'jabatan' => 'required|in:Kepala Sekolah,TU & Operator,Guru',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string',
            'no_handphone' => 'required|string|max:15|regex:/^[0-9+\-\s]+$/',
            'pendidikan' => 'required|string|max:255',
            'status' => 'required|in:aktif,non_aktif'
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'jabatan.required' => 'Jabatan wajib dipilih',
            'jabatan.in' => 'Jabatan tidak valid',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'alamat.required' => 'Alamat wajib diisi',
            'no_handphone.required' => 'No handphone wajib diisi',
            'no_handphone.regex' => 'Format no handphone tidak valid',
            'pendidikan.required' => 'Pendidikan wajib diisi'
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
    
        try {
            Guru::create($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Data guru berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data guru: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Guru $guru)
    {
        return view('admin.guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'jabatan' => 'required|in:Kepala Sekolah,TU & Operator,Guru',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string',
            'no_handphone' => 'required|string|max:15|regex:/^[0-9+\\-\\s]+$/',
            'pendidikan' => 'required|string|max:255',
            'status' => 'required|in:aktif,non_aktif'
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
    
        try {
            $guru->update($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Data guru berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data guru: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Guru $guru)
    {
        try {
            // Cek apakah guru memiliki relasi dengan data lain
            $hasKelas = $guru->kelas()->exists();
            $hasPenilaian = $guru->penilaian()->exists();

            if ($hasKelas || $hasPenilaian) {
                $relations = [];
                if ($hasKelas) $relations[] = 'kelas';
                if ($hasPenilaian) $relations[] = 'penilaian';
                
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus guru karena masih terkait dengan: ' . implode(', ', $relations)
                ], 400);
            }

            // Set guru_pengampu ke null untuk mata pelajaran yang terkait
            $guru->mataPelajaran()->update(['guru_pengampu' => null]);

            $guru->delete();
            return response()->json([
                'success' => true,
                'message' => 'Data guru berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data guru: ' . $e->getMessage()
            ], 500);
        }
    }

    public function print()
    {
        $gurus = Guru::orderBy('nama_lengkap', 'asc')->get();
        return view('admin.guru.print', compact('gurus'));
    }
}