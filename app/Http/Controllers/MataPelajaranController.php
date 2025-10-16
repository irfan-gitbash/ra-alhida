<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mataPelajaran = MataPelajaran::with('guru')->orderBy('kode_mapel')->get();
        $guru = Guru::where('status', 'aktif')->orderBy('nama_lengkap')->get();

        return view('admin.mata-pelajaran.index', compact('mataPelajaran', 'guru'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_mapel' => 'required|string|max:10|unique:mata_pelajaran,kode_mapel',
            'nama_mapel' => 'required|string|max:100',
            'guru_pengampu' => 'required|exists:guru,id',
            'kkm' => 'required|integer|min:1|max:100',
        ], [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi',
            'guru_pengampu.required' => 'Guru pengampu wajib dipilih',
            'guru_pengampu.exists' => 'Guru pengampu tidak valid',
            'kkm.required' => 'KKM wajib diisi',
            'kkm.integer' => 'KKM harus berupa angka',
            'kkm.min' => 'KKM minimal 1',
            'kkm.max' => 'KKM maksimal 100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            MataPelajaran::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data mata pelajaran berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data'
            ], 500);
        }
    }

    public function edit($id)
    {
        try {
            $mataPelajaran = MataPelajaran::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $mataPelajaran
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'kode_mapel' => 'required|string|max:10|unique:mata_pelajaran,kode_mapel,' . $id,
            'nama_mapel' => 'required|string|max:100',
            'guru_pengampu' => 'required|exists:guru,id',
            'kkm' => 'required|integer|min:1|max:100',
            'keterangan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $mataPelajaran = MataPelajaran::findOrFail($id);
            $mataPelajaran->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data mata pelajaran berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $mataPelajaran = MataPelajaran::findOrFail($id);
            $mataPelajaran->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data mata pelajaran berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data'
            ], 500);
        }
    }

    public function print()
    {
        $mataPelajaran = MataPelajaran::with('guru')->orderBy('kode_mapel')->get();
        
        $pdf = Pdf::loadView('admin.mata-pelajaran.pdf', compact('mataPelajaran'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('Data_Mata_Pelajaran_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
