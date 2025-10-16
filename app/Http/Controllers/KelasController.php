<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['waliKelas', 'mataPelajaran'])->aktif()->orderBy('kode_kelas')->get();
        $guru = Guru::aktif()->orderBy('nama_lengkap')->get();
        $mataPelajaran = MataPelajaran::with('guru')->orderBy('nama_mapel')->get();

        return view('admin.Kelas.kelas', compact('kelas', 'guru', 'mataPelajaran'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_kelas' => 'required|string|max:10|unique:kelas',
            'nama_kelas' => 'required|string|max:100',
            'wali_kelas_id' => 'nullable|exists:guru,id',
            'mata_pelajaran_ids' => 'nullable|array',
            'mata_pelajaran_ids.*' => 'exists:mata_pelajaran,id',
            'keterangan' => 'nullable|string|max:500'
        ], [
            'kode_kelas.required' => 'Kode kelas wajib diisi',
            'kode_kelas.unique' => 'Kode kelas sudah digunakan',
            'nama_kelas.required' => 'Nama kelas wajib diisi',
            'wali_kelas_id.exists' => 'Wali kelas tidak valid',
            'mata_pelajaran_ids.*.exists' => 'Mata pelajaran tidak valid'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->except('mata_pelajaran_ids');
            $data['status'] = 'aktif';
            $data['jumlah_pelajaran'] = count($request->mata_pelajaran_ids ?? []);
            
            $kelas = Kelas::create($data);

            // Sync mata pelajaran relationship
            if ($request->mata_pelajaran_ids) {
                $kelas->mataPelajaran()->sync($request->mata_pelajaran_ids);
            }
            
            \Illuminate\Support\Facades\Log::info('Data kelas berhasil disimpan:', $kelas->toArray());
            
            return response()->json([
                'success' => true,
                'message' => 'Data kelas berhasil disimpan!',
                'data' => $kelas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data kelas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $kelas = Kelas::with('waliKelas', 'siswa')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $kelas
        ]);
    }

    public function edit($id)
    {
        try {
            $kelas = Kelas::with('mataPelajaran')->findOrFail($id);
            
            // Format data untuk response
            $kelasData = $kelas->toArray();
            $kelasData['mata_pelajaran_ids'] = $kelas->mataPelajaran->pluck('id')->toArray();
            
            return response()->json($kelasData);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data kelas tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'kode_kelas' => 'required|string|max:10|unique:kelas,kode_kelas,' . $id,
            'nama_kelas' => 'required|string|max:100',
            'wali_kelas_id' => 'nullable|exists:guru,id',
            'mata_pelajaran_ids' => 'nullable|array',
            'mata_pelajaran_ids.*' => 'exists:mata_pelajaran,id',
            'keterangan' => 'nullable|string|max:500'
        ], [
            'kode_kelas.required' => 'Kode kelas wajib diisi',
            'kode_kelas.unique' => 'Kode kelas sudah digunakan',
            'nama_kelas.required' => 'Nama kelas wajib diisi',
            'wali_kelas_id.exists' => 'Wali kelas tidak valid',
            'mata_pelajaran_ids.*.exists' => 'Mata pelajaran tidak valid'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $kelas = Kelas::findOrFail($id);
            $data = $request->except('mata_pelajaran_ids');
            $data['status'] = 'aktif';
            $data['jumlah_pelajaran'] = count($request->mata_pelajaran_ids ?? []);
            
            $kelas->update($data);

            // Update mata pelajaran relationship
            if ($request->mata_pelajaran_ids) {
                $kelas->mataPelajaran()->sync($request->mata_pelajaran_ids);
            } else {
                $kelas->mataPelajaran()->detach();
            }

            return response()->json([
                'success' => true,
                'message' => 'Data kelas berhasil diperbarui!',
                'data' => $kelas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data kelas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $kelas = Kelas::findOrFail($id);
            $kelas->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data kelas berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data kelas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function print()
    {
        $kelas = Kelas::with(['waliKelas', 'mataPelajaran', 'siswa'])->aktif()->orderBy('kode_kelas')->get();
        
        $pdf = Pdf::loadView('admin.kelas.pdf', compact('kelas'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('Data_Kelas_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
