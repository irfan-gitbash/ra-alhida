<?php

namespace App\Http\Controllers;

use App\Models\KategoriNilai;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class KategoriNilaiController extends Controller
{
    public function index()
    {
        $kategoriNilai = KategoriNilai::all();
        return view('admin.kategori-nilai.index', compact('kategoriNilai'));
    }

    public function create()
    {
        return view('admin.kategori-nilai.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kategori' => 'required|unique:kategori_nilai,kode_kategori',
            'deskripsi' => 'required'
        ]);

        KategoriNilai::create($request->all());

        return redirect()->route('admin.kategori-nilai.index')
                        ->with('success', 'Kategori nilai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategoriNilai = KategoriNilai::findOrFail($id);
        return view('admin.kategori-nilai.edit', compact('kategoriNilai'));
    }

    public function update(Request $request, $id)
    {
        $kategoriNilai = KategoriNilai::findOrFail($id);
        
        $request->validate([
            'kode_kategori' => 'required|unique:kategori_nilai,kode_kategori,' . $id,
            'deskripsi' => 'required'
        ]);

        $kategoriNilai->update($request->all());

        return redirect()->route('admin.kategori-nilai.index')
                        ->with('success', 'Kategori nilai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategoriNilai = KategoriNilai::findOrFail($id);
        $kategoriNilai->delete();

        return redirect()->route('admin.kategori-nilai.index')
                        ->with('success', 'Kategori nilai berhasil dihapus.');
    }

    public function downloadPdf()
    {
        $kategoriNilai = KategoriNilai::orderBy('kode_kategori')->get();
        
        $pdf = Pdf::loadView('admin.kategori-nilai.pdf', compact('kategoriNilai'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('laporan-kategori-nilai-' . date('Y-m-d') . '.pdf');
    }
}