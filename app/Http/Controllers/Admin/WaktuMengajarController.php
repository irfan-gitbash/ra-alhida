<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaktuMengajar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class WaktuMengajarController extends Controller
{
    public function index()
    {
        $waktuMengajar = WaktuMengajar::orderBy('jam_ke')->get();
        return view('admin.waktu-mengajar.index', compact('waktuMengajar'));
    }

    public function create()
    {
        return view('admin.waktu-mengajar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jam_ke' => 'required|integer|min:1',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
        ]);

        WaktuMengajar::create($request->all());

        return redirect()->route('admin.waktu-mengajar.index')
                        ->with('success', 'Data waktu mengajar berhasil ditambahkan.');
    }

    public function edit(WaktuMengajar $waktuMengajar)
    {
        return view('admin.waktu-mengajar.edit', compact('waktuMengajar'));
    }

    public function update(Request $request, WaktuMengajar $waktuMengajar)
    {
        $request->validate([
            'jam_ke' => 'required|integer|min:1',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
        ]);

        $waktuMengajar->update($request->all());

        return redirect()->route('admin.waktu-mengajar.index')
                        ->with('success', 'Data waktu mengajar berhasil diperbarui.');
    }

    public function destroy(WaktuMengajar $waktuMengajar)
    {
        $waktuMengajar->delete();

        return redirect()->route('admin.waktu-mengajar.index')
                        ->with('success', 'Data waktu mengajar berhasil dihapus.');
    }

    public function generatePdf()
    {
        $waktuMengajar = WaktuMengajar::orderBy('jam_ke')->get();
        
        $pdf = Pdf::loadView('admin.waktu-mengajar.pdf', compact('waktuMengajar'));
        $pdf->setPaper('A4', 'portrait');
        
        $filename = 'Data_Waktu_Mengajar_' . date('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }
}
