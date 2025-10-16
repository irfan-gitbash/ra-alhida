<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with(['kelas', 'mataPelajaran'])->orderBy('nama_lengkap')->get();
        $kelas = Kelas::where('status', 'aktif')->orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();

        return view('admin.siswa.index', compact('siswa', 'kelas', 'mataPelajaran'));
    }

    public function create()
    {
        $kelas = Kelas::where('status', 'aktif')->orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();

        return view('admin.siswa.create', compact('kelas', 'mataPelajaran'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:siswa,nisn',
            'nik' => 'required|string|max:20|unique:siswa,nik',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas_id' => 'required|exists:kelas,id',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:15',
            'nama_ayah_kandung' => 'required|string|max:255',
            'nama_ibu_kandung' => 'required|string|max:255',
            'nama_wali' => 'nullable|string|max:255',
            'umur_tahun' => 'nullable|integer|min:0|max:100',
            'umur_bulan' => 'nullable|integer|min:0|max:11',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'nisn.required' => 'NISN wajib diisi',
            'nisn.unique' => 'NISN sudah terdaftar',
            'nik.required' => 'NIK wajib diisi',
            'nik.unique' => 'NIK sudah terdaftar',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'kelas_id.required' => 'Kelas wajib dipilih',
            'alamat.required' => 'Alamat wajib diisi',
            'no_telepon.required' => 'No telepon wajib diisi',
            'nama_ayah_kandung.required' => 'Nama ayah kandung wajib diisi',
            'nama_ibu_kandung.required' => 'Nama ibu kandung wajib diisi',
            'umur_tahun.max' => 'Umur tahun maksimal 100',
            'umur_bulan.max' => 'Umur bulan maksimal 11',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->all();
            
            // Hitung umur dari tanggal lahir jika umur manual tidak diisi
            if (empty($request->umur_tahun) && empty($request->umur_bulan)) {
                $birthDate = Carbon::parse($request->tanggal_lahir);
                $now = Carbon::now();
                
                $data['umur'] = $birthDate->age;
                $data['bulan'] = $now->diffInMonths($birthDate) % 12;
            } else {
                // Gunakan umur manual yang diinput
                $data['umur'] = $request->umur_tahun ?? 0;
                $data['bulan'] = $request->umur_bulan ?? 0;
            }
            
            $data['status'] = 'aktif';
            $data['tanggal_masuk'] = now();
            
            // Hapus field temporary
            unset($data['umur_tahun'], $data['umur_bulan']);

            $siswa = Siswa::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil ditambahkan',
                'data' => $siswa->load(['kelas', 'mataPelajaran'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $siswa = Siswa::with(['kelas', 'mataPelajaran'])->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $siswa
        ]);
    }

    public function edit($id)
    {
        try {
            $siswa = Siswa::with(['kelas', 'mataPelajaran'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'id' => $siswa->id,
                'nama_lengkap' => $siswa->nama_lengkap,
                'nisn' => $siswa->nisn,
                'nik' => $siswa->nik,
                'umur' => $siswa->umur,
                'bulan' => $siswa->bulan,
                'tempat_lahir' => $siswa->tempat_lahir,
                'tanggal_lahir' => $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : null,
                'jenis_kelamin' => $siswa->jenis_kelamin,
                'mata_pelajaran_id' => $siswa->mata_pelajaran_id,
                'kelas_id' => $siswa->kelas_id,
                'alamat' => $siswa->alamat,
                'no_telepon' => $siswa->no_telepon,
                'nama_ayah_kandung' => $siswa->nama_ayah_kandung,
                'nama_ibu_kandung' => $siswa->nama_ibu_kandung,
                'nama_wali' => $siswa->nama_wali,
                'user_id' => $siswa->user_id,
                'status' => $siswa->status ?? 'aktif',
                // Tambahan informasi relasi
                'kelas_nama' => $siswa->kelas ? $siswa->kelas->nama_kelas : null,
                'mata_pelajaran_nama' => $siswa->mataPelajaran ? $siswa->mataPelajaran->nama_mapel : null
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:siswa,nisn,' . $id,
            'nik' => 'required|string|max:20|unique:siswa,nik,' . $id,
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas_id' => 'required|exists:kelas,id',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:15',
            'nama_ayah_kandung' => 'required|string|max:255',
            'nama_ibu_kandung' => 'required|string|max:255',
            'nama_wali' => 'nullable|string|max:255',
            'umur_tahun' => 'nullable|integer|min:0|max:100',
            'umur_bulan' => 'nullable|integer|min:0|max:11',
        ], [
            'umur_tahun.max' => 'Umur tahun maksimal 100',
            'umur_bulan.max' => 'Umur bulan maksimal 11',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->all();

            // Hitung ulang umur jika tanggal lahir berubah atau jika umur manual diisi
            if ($request->tanggal_lahir !== $siswa->tanggal_lahir->format('Y-m-d')) {
                if (empty($request->umur_tahun) && empty($request->umur_bulan)) {
                    // Hitung otomatis dari tanggal lahir
                    $birthDate = Carbon::parse($request->tanggal_lahir);
                    $now = Carbon::now();
                    
                    $data['umur'] = $birthDate->age;
                    $data['bulan'] = $now->diffInMonths($birthDate) % 12;
                } else {
                    // Gunakan umur manual
                    $data['umur'] = $request->umur_tahun ?? 0;
                    $data['bulan'] = $request->umur_bulan ?? 0;
                }
            } else {
                // Tanggal lahir tidak berubah, gunakan umur manual jika diisi
                if (!empty($request->umur_tahun) || !empty($request->umur_bulan)) {
                    $data['umur'] = $request->umur_tahun ?? 0;
                    $data['bulan'] = $request->umur_bulan ?? 0;
                }
            }

            // Jika password diisi, hash password baru
            if ($request->filled('password')) {
                $data['password'] = $request->password;
            } else {
                unset($data['password']);
            }
            
            // Hapus field temporary
            unset($data['umur_tahun'], $data['umur_bulan']);

            $siswa->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil diperbarui',
                'data' => $siswa->load(['kelas', 'mataPelajaran'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $siswa = Siswa::findOrFail($id);

            // Check if siswa has related pembayaran records
            $pembayaranCount = $siswa->pembayaran()->count();
            if ($pembayaranCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus siswa karena masih memiliki data pembayaran. Hapus data pembayaran terlebih dahulu atau ubah status siswa menjadi non-aktif.'
                ], 422);
            }

            // Check if siswa has related penilaian records
            $penilaianCount = $siswa->penilaian()->count();
            if ($penilaianCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus siswa karena masih memiliki data penilaian. Hapus data penilaian terlebih dahulu atau ubah status siswa menjadi non-aktif.'
                ], 422);
            }

            $siswa->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function printPdf($id = null)
    {
        if ($id) {
            // Print single student
            $siswa = Siswa::with(['kelas', 'mataPelajaran'])->findOrFail($id);
            $data = ['siswa' => [$siswa], 'title' => 'Data Siswa - ' . $siswa->nama_lengkap];
        } else {
            // Print all students
            $siswa = Siswa::with(['kelas', 'mataPelajaran'])->orderBy('nama_lengkap')->get();
            $data = ['siswa' => $siswa, 'title' => 'Data Seluruh Siswa'];
        }

        $pdf = Pdf::loadView('admin.siswa.pdf', $data);
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('data-siswa-' . date('Y-m-d') . '.pdf');
    }
}
