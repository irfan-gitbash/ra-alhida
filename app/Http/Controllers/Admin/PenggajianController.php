<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penggajian;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PenggajianController extends Controller
{
    public function index()
    {
        $penggajian = Penggajian::with('guru')
                                ->orderBy('periode_tahun', 'desc')
                                ->orderBy('periode_bulan', 'desc')
                                ->get();
        return view('admin.penggajian.index', compact('penggajian'));
    }

    public function create()
    {
        $gurus = Guru::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('admin.penggajian.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guru_id' => 'required|exists:guru,id',
            'gaji_pokok' => 'required|numeric|min:0',
            'periode_bulan' => 'required|integer|between:1,12',
            'periode_tahun' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'status' => 'required|in:pending,dibayar',
            'keterangan' => 'nullable|string|max:500'
        ], [
            'guru_id.required' => 'Guru wajib dipilih',
            'guru_id.exists' => 'Guru tidak ditemukan',
            'gaji_pokok.required' => 'Gaji pokok wajib diisi',
            'gaji_pokok.numeric' => 'Gaji pokok harus berupa angka',
            'gaji_pokok.min' => 'Gaji pokok tidak boleh negatif',
            'periode_bulan.required' => 'Periode bulan wajib dipilih',
            'periode_bulan.between' => 'Periode bulan tidak valid',
            'periode_tahun.required' => 'Periode tahun wajib diisi',
            'periode_tahun.min' => 'Periode tahun minimal 2020',
            'status.required' => 'Status wajib dipilih'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek duplikasi periode untuk guru yang sama
        $exists = Penggajian::where('guru_id', $request->guru_id)
                           ->where('periode_bulan', $request->periode_bulan)
                           ->where('periode_tahun', $request->periode_tahun)
                           ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Data gaji untuk guru dan periode tersebut sudah ada'
            ], 422);
        }

        $data = $request->all();
        if ($request->status === 'dibayar') {
            $data['tanggal_bayar'] = now();
        }

        Penggajian::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Data penggajian berhasil ditambahkan'
        ]);
    }

    public function show($id)
    {
        $penggajian = Penggajian::with('guru')->findOrFail($id);
        return view('admin.penggajian.show', compact('penggajian'));
    }

    public function edit($id)
    {
        $penggajian = Penggajian::findOrFail($id);
        $gurus = Guru::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('admin.penggajian.edit', compact('penggajian', 'gurus'));
    }

    public function update(Request $request, $id)
    {
        $penggajian = Penggajian::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'guru_id' => 'required|exists:guru,id',
            'gaji_pokok' => 'required|numeric|min:0',
            'periode_bulan' => 'required|integer|between:1,12',
            'periode_tahun' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'status' => 'required|in:pending,dibayar',
            'keterangan' => 'nullable|string|max:500'
        ], [
            'guru_id.required' => 'Guru wajib dipilih',
            'gaji_pokok.required' => 'Gaji pokok wajib diisi',
            'gaji_pokok.numeric' => 'Gaji pokok harus berupa angka',
            'periode_bulan.required' => 'Periode bulan wajib dipilih',
            'periode_tahun.required' => 'Periode tahun wajib diisi',
            'status.required' => 'Status wajib dipilih'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek duplikasi periode untuk guru yang sama (kecuali data saat ini)
        $exists = Penggajian::where('guru_id', $request->guru_id)
                           ->where('periode_bulan', $request->periode_bulan)
                           ->where('periode_tahun', $request->periode_tahun)
                           ->where('id', '!=', $id)
                           ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Data gaji untuk guru dan periode tersebut sudah ada'
            ], 422);
        }

        $data = $request->all();
        
        // Update tanggal bayar jika status berubah menjadi dibayar
        if ($request->status === 'dibayar' && $penggajian->status === 'pending') {
            $data['tanggal_bayar'] = now();
        } elseif ($request->status === 'pending') {
            $data['tanggal_bayar'] = null;
        }

        $penggajian->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data penggajian berhasil diperbarui'
        ]);
    }

    public function destroy($id)
    {
        $penggajian = Penggajian::findOrFail($id);
        $penggajian->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data penggajian berhasil dihapus'
        ]);
    }

    public function riwayat()
    {
        $penggajian = Penggajian::with('guru')
                                ->where('status', 'dibayar')
                                ->orderBy('tanggal_bayar', 'desc')
                                ->get();
        return view('admin.penggajian.riwayat', compact('penggajian'));
    }

    public function laporan(Request $request)
    {
        $query = Penggajian::with('guru');
        
        if ($request->filled('bulan')) {
            $query->where('periode_bulan', $request->bulan);
        }
        
        if ($request->filled('tahun')) {
            $query->where('periode_tahun', $request->tahun);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $penggajian = $query->orderBy('periode_tahun', 'desc')
                           ->orderBy('periode_bulan', 'desc')
                           ->get();
        
        return view('admin.penggajian.laporan', compact('penggajian'));
    }

    public function cetakSlip($id)
    {
        $penggajian = Penggajian::with('guru')->findOrFail($id);
        
        $pdf = Pdf::loadView('admin.penggajian.slip', compact('penggajian'));
        
        return $pdf->download('slip-gaji-' . $penggajian->guru->nama_lengkap . '-' . $penggajian->formatted_periode . '.pdf');
    }

    public function getGuruJabatan($id)
    {
        $guru = Guru::findOrFail($id);
        return response()->json([
            'jabatan' => $guru->jabatan
        ]);
    }
}