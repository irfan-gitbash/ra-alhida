<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\WaktuMengajar;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalPelajaranController extends Controller
{
    public function index()
    {
        $jadwalPelajaran = JadwalPelajaran::with(['guru', 'kelas', 'mataPelajaran', 'waktuMengajar'])
                                         ->orderBy('hari')
                                         ->orderBy('waktu_mengajar_id')
                                         ->get();
        
        $guru = Guru::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $kelas = Kelas::where('status', 'aktif')->orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $waktuMengajar = WaktuMengajar::orderBy('jam_ke')->get();
        
        return view('admin.jadwal-pelajaran.index', compact('jadwalPelajaran', 'guru', 'kelas', 'mataPelajaran', 'waktuMengajar'));
    }

    public function create()
    {
        $guru = Guru::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $kelas = Kelas::where('status', 'aktif')->orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $waktuMengajar = WaktuMengajar::orderBy('jam_ke')->get();
        
        return view('admin.jadwal-pelajaran.create', compact('guru', 'kelas', 'mataPelajaran', 'waktuMengajar'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guru_id' => 'required|exists:guru,id',
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'waktu_mengajar_id' => 'required|exists:waktu_mengajar,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'tanggal' => 'required|date',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020|max:2030',
            'status' => 'required|in:aktif,non_aktif',
            'keterangan' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek konflik jadwal
        $konflik = $this->cekKonflikJadwal($request->all());
        if ($konflik) {
            return response()->json([
                'success' => false,
                'message' => $konflik
            ], 422);
        }

        try {
            DB::beginTransaction();

            $jadwalPelajaran = JadwalPelajaran::create($request->all());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Jadwal pelajaran berhasil ditambahkan',
                'data' => $jadwalPelajaran
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $jadwalPelajaran = JadwalPelajaran::with(['guru', 'kelas', 'mataPelajaran', 'waktuMengajar'])->findOrFail($id);
        $siswa = Siswa::where('kelas_id', $jadwalPelajaran->kelas_id)->orderBy('nama_lengkap')->get();
        
        return view('admin.jadwal-pelajaran.show', compact('jadwalPelajaran', 'siswa'));
    }

    public function edit($id)
    {
        $jadwalPelajaran = JadwalPelajaran::findOrFail($id);
        $guru = Guru::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $kelas = Kelas::where('status', 'aktif')->orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $waktuMengajar = WaktuMengajar::orderBy('jam_ke')->get();
        
        return view('admin.jadwal-pelajaran.edit', compact('jadwalPelajaran', 'guru', 'kelas', 'mataPelajaran', 'waktuMengajar'));
    }

    public function update(Request $request, $id)
    {
        $jadwalPelajaran = JadwalPelajaran::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'guru_id' => 'required|exists:guru,id',
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'waktu_mengajar_id' => 'required|exists:waktu_mengajar,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'tanggal' => 'required|date',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020|max:2030',
            'status' => 'required|in:aktif,non_aktif',
            'keterangan' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek konflik jadwal (kecuali jadwal yang sedang diedit)
        $konflik = $this->cekKonflikJadwal($request->all(), $id);
        if ($konflik) {
            return response()->json([
                'success' => false,
                'message' => $konflik
            ], 422);
        }

        try {
            DB::beginTransaction();

            $jadwalPelajaran->update($request->all());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Jadwal pelajaran berhasil diperbarui',
                'data' => $jadwalPelajaran
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $jadwalPelajaran = JadwalPelajaran::findOrFail($id);
            $jadwalPelajaran->delete();

            return response()->json([
                'success' => true,
                'message' => 'Jadwal pelajaran berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getSiswaByKelas(Request $request)
    {
        $kelasId = $request->get('kelas_id');
        
        if (!$kelasId) {
            return response()->json([
                'success' => false,
                'message' => 'Kelas ID diperlukan'
            ], 400);
        }

        $siswa = Siswa::where('kelas_id', $kelasId)
                     ->orderBy('nama_lengkap')
                     ->get(['id', 'nama_lengkap', 'jenis_kelamin']);

        return response()->json([
            'success' => true,
            'data' => $siswa
        ]);
    }

    public function cetak(Request $request)
    {
        $query = JadwalPelajaran::with(['guru', 'kelas', 'mataPelajaran', 'waktuMengajar']);

        // Filter berdasarkan parameter
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }

        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $jadwalPelajaran = $query->orderBy('hari')
                                ->orderBy('waktu_mengajar_id')
                                ->get();

        $pdf = Pdf::loadView('admin.jadwal-pelajaran.pdf', compact('jadwalPelajaran'));
        
        return $pdf->download('jadwal-pelajaran-' . date('Y-m-d') . '.pdf');
    }

    private function cekKonflikJadwal($data, $excludeId = null)
    {
        $query = JadwalPelajaran::where('hari', $data['hari'])
                               ->where('tanggal', $data['tanggal'])
                               ->where('waktu_mengajar_id', $data['waktu_mengajar_id'])
                               ->where('status', 'aktif');

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        // Cek konflik guru
        $konflikGuru = $query->where('guru_id', $data['guru_id'])->first();
        if ($konflikGuru) {
            return 'Guru sudah memiliki jadwal pada hari dan waktu yang sama';
        }

        // Cek konflik kelas
        $konflikKelas = $query->where('kelas_id', $data['kelas_id'])->first();
        if ($konflikKelas) {
            return 'Kelas sudah memiliki jadwal pada hari dan waktu yang sama';
        }

        return null;
    }
}