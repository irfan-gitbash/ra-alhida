<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Tagihan::with(['siswa.kelas']);

        // Filter by student name
        if ($request->filled('nama_siswa')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->nama_siswa . '%');
            });
        }

        // Filter by class
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        // Filter by month
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_jatuh_tempo', $request->bulan);
        }

        // Filter by year
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_jatuh_tempo', $request->tahun);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'lunas') {
                $query->where('status', 'paid');
            } elseif ($request->status === 'belum') {
                $query->whereIn('status', ['pending', 'overdue']);
            }
        }

        // Filter by payment type
        if ($request->filled('jenis_pembayaran')) {
            $query->where('jenis_pembayaran', $request->jenis_pembayaran);
        }

        $tagihan = $query->orderBy('tanggal_jatuh_tempo', 'desc')
                        ->paginate(15)
                        ->withQueryString();

        $kelas = Kelas::aktif()->get();
        $siswa = Siswa::with('kelas')->orderBy('nama_lengkap')->get();
        $jenisTagihan = ['SPP', 'Kegiatan', 'Buku', 'Seragam'];

        return view('admin.pembayaran.index', compact('tagihan', 'kelas', 'siswa', 'jenisTagihan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tagihan_id' => 'required|exists:pembayaran,id',
            'metode_pembayaran' => 'required|string',
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $tagihan = Tagihan::findOrFail($request->tagihan_id);
            
            $updateData = [
                'status' => 'paid',
                'tanggal_pembayaran' => now(),
                'metode_pembayaran' => $request->metode_pembayaran,
                'keterangan' => $request->keterangan
            ];

            // Handle file upload
            if ($request->hasFile('bukti_pembayaran')) {
                $file = $request->file('bukti_pembayaran');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/bukti_pembayaran'), $filename);
                $updateData['bukti_pembayaran'] = $filename;
            }

            $tagihan->update($updateData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diproses'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function createTagihan(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_pembayaran' => 'required|string',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_jatuh_tempo' => 'nullable|date',
            'keterangan' => 'nullable|string'
        ]);
    
        try {
            DB::beginTransaction();
    
            $tagihan = Tagihan::create([
                'siswa_id' => $request->siswa_id,
                'jenis_pembayaran' => $request->jenis_pembayaran,
                'jumlah' => $request->jumlah,
                'tanggal_pembayaran' => null, // Null untuk tagihan baru
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo ?? now()->addDays(30),
                'status' => 'pending',
                'keterangan' => $request->keterangan
            ]);
    
            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'Tagihan berhasil ditambahkan',
                'data' => $tagihan
            ]);
    
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function inputPembayaran(Request $request)
    {
        $request->validate([
            'tagihan_id' => 'required|exists:pembayaran,id',
            'metode_pembayaran' => 'required|string',
            'bukti_pembayaran' => 'nullable|image|max:2048',
            'keterangan' => 'nullable|string'
        ]);
    
        try {
            DB::beginTransaction();
    
            $tagihan = Tagihan::findOrFail($request->tagihan_id);
            
            $buktiPath = null;
            if ($request->hasFile('bukti_pembayaran')) {
                $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
            }
    
            $tagihan->update([
                'tanggal_pembayaran' => now(),
                'status' => 'paid',
                'metode_pembayaran' => $request->metode_pembayaran,
                'bukti_pembayaran' => $buktiPath,
                'keterangan' => $request->keterangan
            ]);
    
            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diproses'
            ]);
    
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cetakKwitansi($id)
    {
        $tagihan = Tagihan::with(['siswa.kelas'])->findOrFail($id);
        
        if ($tagihan->status !== 'paid') {
            return redirect()->back()->with('error', 'Kwitansi hanya dapat dicetak untuk tagihan yang sudah lunas');
        }

        return view('admin.pembayaran.kwitansi', compact('tagihan'));
    }
}