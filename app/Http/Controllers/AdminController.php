<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guru;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function index()
    {
        // Redirect to dashboard or return admin index view
        return redirect()->route('admin.dashboard');

    }

    public function dashboard()
    {
        // Ambil data statistik untuk dashboard admin
        $totalSiswa = \App\Models\Siswa::where('status', 'aktif')->count();
        $totalGuru = \App\Models\Guru::count();
        $totalPembayaranBulanIni = \App\Models\Pembayaran::whereMonth('tanggal_pembayaran', now()->month)
                                            ->whereYear('tanggal_pembayaran', now()->year)
                                            ->sum('jumlah');
        $pembayaranPending = \App\Models\Pembayaran::where('status', 'pending')->count();

        return view('dashboard.admin', compact('totalSiswa', 'totalGuru', 'totalPembayaranBulanIni', 'pembayaranPending'));
    }
}

