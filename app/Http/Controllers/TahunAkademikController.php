<?php

namespace App\Http\Controllers;

use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class TahunAkademikController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function index()
    {
        $tahunAkademik = TahunAkademik::orderBy('tahun', 'desc')->get();
        return view('admin.tahun-akademik.index', compact('tahunAkademik'));
    }

    public function create()
    {
        return view('admin.tahun-akademik.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tahun' => 'required|string|max:9|unique:tahun_akademik,tahun',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required|in:aktif,tidak_aktif',
            'keterangan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Jika status aktif, nonaktifkan tahun akademik lain
        if ($request->status === 'aktif') {
            TahunAkademik::where('status', 'aktif')->update(['status' => 'tidak_aktif']);
        }

        TahunAkademik::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data tahun akademik berhasil ditambahkan'
        ]);
    }

    public function edit($id)
    {
        $tahunAkademik = TahunAkademik::findOrFail($id);
        
        // If it's an AJAX request, return JSON data
        if (request()->ajax()) {
            return response()->json([
                'id' => $tahunAkademik->id,
                'tahun' => $tahunAkademik->tahun,
                'tanggal_mulai' => $tahunAkademik->tanggal_mulai ? $tahunAkademik->tanggal_mulai->format('Y-m-d') : '',
                'tanggal_selesai' => $tahunAkademik->tanggal_selesai ? $tahunAkademik->tanggal_selesai->format('Y-m-d') : '',
                'status' => $tahunAkademik->status,
                'keterangan' => $tahunAkademik->keterangan
            ]);
        }
        
        // For regular requests, return the view
        return view('admin.tahun-akademik.edit', compact('tahunAkademik'));
    }

    public function update(Request $request, $id)
    {
        try {
            $tahunAkademik = TahunAkademik::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'tahun' => 'required|string|max:9|unique:tahun_akademik,tahun,' . $id,
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after:tanggal_mulai',
                'status' => 'required|in:aktif,tidak_aktif',
                'keterangan' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Jika status aktif, nonaktifkan tahun akademik lain
            if ($request->status === 'aktif') {
                TahunAkademik::where('status', 'aktif')
                             ->where('id', '!=', $id)
                             ->update(['status' => 'tidak_aktif']);
            }

            $tahunAkademik->update($request->only(['tahun', 'tanggal_mulai', 'tanggal_selesai', 'status', 'keterangan']));

            return response()->json([
                'success' => true,
                'message' => 'Data tahun akademik berhasil diupdate'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $tahunAkademik = TahunAkademik::findOrFail($id);
            $tahunAkademik->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data tahun akademik berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function generatePdf()
    {
        $tahunAkademik = TahunAkademik::orderBy('tahun', 'desc')->get();
        
        $pdf = Pdf::loadView('admin.tahun-akademik.pdf', compact('tahunAkademik'));
        $pdf->setPaper('A4', 'portrait');
        
        $filename = 'Data_Tahun_Akademik_' . date('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }
}
