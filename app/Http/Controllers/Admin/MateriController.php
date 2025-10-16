<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class MateriController extends Controller
{
    public function index()
    {
        $materi = Materi::with(['mataPelajaran', 'guru', 'kelas'])
                        ->orderBy('tanggal_dibuat', 'desc')
                        ->get();
        
        return view('admin.materi.index', compact('materi'));
    }

    public function create()
    {
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $guru = Guru::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $kelas = Kelas::where('status', 'aktif')->orderBy('nama_kelas')->get();
        $siswa = Siswa::with('kelas')->orderBy('nama_lengkap')->get();

        return view('admin.materi.create', compact('mataPelajaran', 'guru', 'kelas', 'siswa'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul_materi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:guru,id',
            'kelas_id' => 'required|exists:kelas,id',
            'file_pdf' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
            'youtube_url' => 'nullable|url',
            'siswa_ids' => 'nullable|array',
            'siswa_ids.*' => 'exists:siswa,id',
            'tanggal_dibuat' => 'required|date',
            'status' => 'required|in:aktif,non_aktif'
        ], [
            'judul_materi.required' => 'Judul materi wajib diisi',
            'mata_pelajaran_id.required' => 'Mata pelajaran wajib dipilih',
            'guru_id.required' => 'Guru wajib dipilih',
            'kelas_id.required' => 'Kelas wajib dipilih',
            'file_pdf.mimes' => 'File harus berformat PDF',
            'file_pdf.max' => 'Ukuran file PDF maksimal 10MB',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.max' => 'Ukuran gambar maksimal 5MB',
            'youtube_url.url' => 'URL YouTube tidak valid',
            'tanggal_dibuat.required' => 'Tanggal dibuat wajib diisi'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->only([
                'judul_materi', 'deskripsi', 'mata_pelajaran_id', 
                'guru_id', 'kelas_id', 'youtube_url', 'tanggal_dibuat', 'status'
            ]);

            // Handle file PDF upload
            if ($request->hasFile('file_pdf')) {
                $file = $request->file('file_pdf');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/materi/pdf', $fileName);
                $data['file_pdf'] = $fileName;
            }

            // Handle gambar upload
            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/materi/gambar', $fileName);
                $data['gambar'] = $fileName;
            }

            $materi = Materi::create($data);

            // Assign siswa jika ada
            if ($request->has('siswa_ids') && is_array($request->siswa_ids)) {
                $siswaData = [];
                foreach ($request->siswa_ids as $siswaId) {
                    $siswaData[$siswaId] = [
                        'status_baca' => 'belum_baca',
                        'tanggal_baca' => null
                    ];
                }
                $materi->siswa()->attach($siswaData);
            }

            return response()->json([
                'success' => true,
                'message' => 'Materi berhasil ditambahkan!',
                'data' => $materi
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan materi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $materi = Materi::with(['mataPelajaran', 'guru', 'kelas', 'siswa'])
                        ->findOrFail($id);
        
        return view('admin.materi.show', compact('materi'));
    }

    public function edit($id)
    {
        $materi = Materi::with('siswa')->findOrFail($id);
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $guru = Guru::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $kelas = Kelas::where('status', 'aktif')->orderBy('nama_kelas')->get();
        $siswa = Siswa::with('kelas')->orderBy('nama_lengkap')->get();

        return view('admin.materi.edit', compact('materi', 'mataPelajaran', 'guru', 'kelas', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'judul_materi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:guru,id',
            'kelas_id' => 'required|exists:kelas,id',
            'file_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'youtube_url' => 'nullable|url',
            'siswa_ids' => 'nullable|array',
            'siswa_ids.*' => 'exists:siswa,id',
            'tanggal_dibuat' => 'required|date',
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
            $data = $request->only([
                'judul_materi', 'deskripsi', 'mata_pelajaran_id', 
                'guru_id', 'kelas_id', 'youtube_url', 'tanggal_dibuat', 'status'
            ]);

            // Handle file PDF upload
            if ($request->hasFile('file_pdf')) {
                // Delete old file
                if ($materi->file_pdf) {
                    Storage::delete('public/materi/pdf/' . $materi->file_pdf);
                }
                
                $file = $request->file('file_pdf');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/materi/pdf', $fileName);
                $data['file_pdf'] = $fileName;
            }

            // Handle gambar upload
            if ($request->hasFile('gambar')) {
                // Delete old file
                if ($materi->gambar) {
                    Storage::delete('public/materi/gambar/' . $materi->gambar);
                }
                
                $file = $request->file('gambar');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/materi/gambar', $fileName);
                $data['gambar'] = $fileName;
            }

            $materi->update($data);

            // Update siswa assignment
            if ($request->has('siswa_ids')) {
                $siswaData = [];
                foreach ($request->siswa_ids as $siswaId) {
                    // Cek apakah siswa sudah ada di pivot table
                    $existingPivot = $materi->siswa()->where('siswa_id', $siswaId)->first();
                    if ($existingPivot) {
                        // Jika sudah ada, pertahankan status dan tanggal baca yang ada
                        $siswaData[$siswaId] = [
                            'status_baca' => $existingPivot->pivot->status_baca,
                            'tanggal_baca' => $existingPivot->pivot->tanggal_baca
                        ];
                    } else {
                        // Jika belum ada, set default belum_baca
                        $siswaData[$siswaId] = [
                            'status_baca' => 'belum_baca',
                            'tanggal_baca' => null
                        ];
                    }
                }
                $materi->siswa()->sync($siswaData);
            } else {
                $materi->siswa()->detach();
            }

            return response()->json([
                'success' => true,
                'message' => 'Materi berhasil diperbarui!',
                'data' => $materi
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui materi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $materi = Materi::findOrFail($id);

            // Delete files
            if ($materi->file_pdf) {
                Storage::delete('public/materi/pdf/' . $materi->file_pdf);
            }
            if ($materi->gambar) {
                Storage::delete('public/materi/gambar/' . $materi->gambar);
            }

            // Delete relationships
            $materi->siswa()->detach();
            
            // Delete materi
            $materi->delete();

            return response()->json([
                'success' => true,
                'message' => 'Materi berhasil dihapus!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus materi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getSiswaByKelas(Request $request)
    {
        $kelasId = $request->get('kelas_id');
        
        if ($kelasId) {
            $siswa = Siswa::where('kelas_id', $kelasId)
                          ->where('status', 'aktif')
                          ->orderBy('nama_lengkap')
                          ->get(['id', 'nama_lengkap']);
        } else {
            $siswa = Siswa::where('status', 'aktif')
                          ->orderBy('nama_lengkap')
                          ->get(['id', 'nama_lengkap']);
        }

        return response()->json($siswa);
    }

    public function updateStatusBaca(Request $request, $id)
    {
        try {
            $materi = Materi::findOrFail($id);
            $status = $request->input('status'); // 'sudah_baca' atau 'belum_baca'
            $siswaIds = $request->input('siswa_ids', []); // Array ID siswa, kosong = semua siswa
            
            if (empty($siswaIds)) {
                // Update semua siswa yang ditugaskan
                $siswaIds = $materi->siswa->pluck('id')->toArray();
            }
            
            foreach ($siswaIds as $siswaId) {
                $updateData = [
                    'status_baca' => $status,
                    'tanggal_baca' => $status === 'sudah_baca' ? now() : null
                ];
                
                $materi->siswa()->updateExistingPivot($siswaId, $updateData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Status baca berhasil diperbarui!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status baca: ' . $e->getMessage()
            ], 500);
        }
    }

    public function print()
    {
        $materi = Materi::with(['mataPelajaran', 'guru', 'kelas'])
                        ->orderBy('tanggal_dibuat', 'desc')
                        ->get();

        $pdf = Pdf::loadView('admin.materi.print', compact('materi'));
        return $pdf->download('laporan-materi.pdf');
    }
}