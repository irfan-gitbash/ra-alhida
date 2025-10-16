<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\KategoriNilai;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    public function index()
    {
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $kelas = Kelas::all();
        $kategoriNilai = KategoriNilai::all();
        $penilaian = Penilaian::with(['siswa', 'mataPelajaran'])->get();
        
        return view('admin.penilaian.index', compact('mataPelajaran', 'kelas', 'kategoriNilai', 'penilaian'));
    }

    public function getSiswaByKelas(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->kelas_id)->get();
        return response()->json($siswa);
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'jenis_penilaian' => 'required|string',
            'nilai' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string'
        ]);

        // Determine grade based on nilai
        $grade = $this->determineGrade($request->nilai);

        Penilaian::create([
            'siswa_id' => $request->siswa_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id' => Auth::user()->guru->id ?? null,
            'jenis_penilaian' => $request->jenis_penilaian,
            'nilai' => $request->nilai,
            'grade' => $grade,
            'catatan' => $request->catatan,
            'tanggal_penilaian' => now(),
        ]);

        return redirect()->route('admin.penilaian.index')
                        ->with('success', 'Nilai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $kelas = Kelas::all();
        $kategoriNilai = KategoriNilai::all();
        $siswa = Siswa::where('kelas_id', $penilaian->siswa->kelas_id)->get();
        
        return view('admin.penilaian.edit', compact('penilaian', 'mataPelajaran', 'kelas', 'kategoriNilai', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $penilaian = Penilaian::findOrFail($id);
        
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'jenis_penilaian' => 'required|string',
            'nilai' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string'
        ]);

        $grade = $this->determineGrade($request->nilai);

        $penilaian->update([
            'siswa_id' => $request->siswa_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'jenis_penilaian' => $request->jenis_penilaian,
            'nilai' => $request->nilai,
            'grade' => $grade,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('admin.penilaian.index')
                        ->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $penilaian->delete();

        return redirect()->route('admin.penilaian.index')
                        ->with('success', 'Nilai berhasil dihapus.');
    }

    public function generatePdf()
    {
        $penilaian = Penilaian::with(['siswa', 'mataPelajaran'])->get();
        
        $pdf = \PDF::loadView('admin.penilaian.pdf', compact('penilaian'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('laporan-penilaian-' . date('Y-m-d') . '.pdf');
    }

    private function determineGrade($nilai)
    {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        if ($nilai >= 60) return 'D';
        return 'E';
    }
}