<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Karyawan;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Penilaian;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        switch ($user->role->name) {
            case 'admin':
                return $this->adminDashboard();
            case 'guru':
                return $this->guruDashboard();
            case 'ortu':
                return $this->ortuDashboard();
            case 'siswa':
                return $this->siswaDashboard();
            default:
                return redirect()->route('login')->with('error', 'Role tidak valid.');
        }
    }

    public function adminDashboard()
    {
        // Data Siswa (berdasarkan menu Data Siswa)
        $totalSiswa = Siswa::where('status', 'aktif')->count();
        $totalSiswaLakiLaki = Siswa::where('status', 'aktif')->where('jenis_kelamin', 'L')->count();
        $totalSiswaPerempuan = Siswa::where('status', 'aktif')->where('jenis_kelamin', 'P')->count();
        
        // Data Guru (berdasarkan menu Data Guru) - tanpa breakdown gender karena kolom tidak ada
        $totalGuru = Guru::where('status', 'aktif')->count();
        
        // Pembayaran (berdasarkan menu Pembayaran - Daftar Tagihan Siswa)
        $totalPembayaranBulanIni = Tagihan::where('status', 'paid')
                                        ->whereMonth('tanggal_pembayaran', now()->month)
                                        ->whereYear('tanggal_pembayaran', now()->year)
                                        ->sum('jumlah');
        
        $pembayaranPending = Tagihan::where('status', 'pending')->count();
        
        $pembayaranOverdue = Tagihan::where('status', 'pending')
                                    ->where('tanggal_jatuh_tempo', '<', now())
                                    ->count();

        // Resume Nilai (berdasarkan menu Resume Nilai - Penilaian)
        $totalPenilaian = Penilaian::count();
        $rataRataNilai = Penilaian::avg('nilai');
        $nilaiTertinggi = Penilaian::max('nilai');
        $nilaiTerendah = Penilaian::min('nilai');
        
        // Distribusi Grade untuk Resume Nilai
        $distribusiGrade = Penilaian::select('grade', DB::raw('count(*) as total'))
                                   ->groupBy('grade')
                                   ->orderBy('grade')
                                   ->get();

        // Data untuk Grafik Siswa dan Guru per Kelas
        $dataSiswaGuruPerKelas = DB::table('kelas')
            ->leftJoin('siswa', 'kelas.id', '=', 'siswa.kelas_id')
            ->leftJoin('guru', 'kelas.wali_kelas_id', '=', 'guru.id')
            ->select(
                'kelas.nama_kelas',
                DB::raw('COUNT(DISTINCT siswa.id) as jumlah_siswa'),
                DB::raw('COUNT(DISTINCT guru.id) as jumlah_guru')
            )
            ->where('kelas.status', 'aktif')
            ->groupBy('kelas.id', 'kelas.nama_kelas')
            ->orderBy('kelas.nama_kelas')
            ->get();

        return view('dashboard.admin', compact(
            'totalSiswa', 'totalSiswaLakiLaki', 'totalSiswaPerempuan',
            'totalGuru',
            'totalPembayaranBulanIni', 'pembayaranPending', 'pembayaranOverdue',
            'totalPenilaian', 'rataRataNilai', 'nilaiTertinggi', 'nilaiTerendah',
            'distribusiGrade', 'dataSiswaGuruPerKelas'
        ));
    }

    /**
     * API endpoint untuk data Siswa dan Guru per Kelas
     */
    public function studentTeacherStatistics(Request $request)
    {
        try {
            $type = $request->get('type', 'current'); // current atau all
            
            $query = DB::table('kelas')
                ->leftJoin('siswa', function($join) {
                    $join->on('kelas.id', '=', 'siswa.kelas_id')
                         ->where('siswa.status', 'aktif');
                })
                ->leftJoin('guru', 'kelas.wali_kelas_id', '=', 'guru.id')
                ->select(
                    'kelas.nama_kelas',
                    DB::raw('COUNT(DISTINCT siswa.id) as jumlah_siswa'),
                    DB::raw('COUNT(DISTINCT CASE WHEN guru.status = "aktif" THEN guru.id END) as jumlah_guru')
                )
                ->where('kelas.status', 'aktif')
                ->groupBy('kelas.id', 'kelas.nama_kelas')
                ->orderBy('kelas.nama_kelas');

            if ($type === 'current') {
                // Filter untuk semester/tahun ajaran saat ini jika diperlukan
                // $query->where('kelas.tahun_ajaran_id', $currentTahunAjaran);
            }

            $data = $query->get();

            $labels = $data->pluck('nama_kelas')->toArray();
            $siswaData = $data->pluck('jumlah_siswa')->map(function($item) {
                return (int) $item;
            })->toArray();
            $guruData = $data->pluck('jumlah_guru')->map(function($item) {
                return (int) $item;
            })->toArray();

            return response()->json([
                'success' => true,
                'labels' => $labels,
                'siswa' => $siswaData,
                'guru' => $guruData,
                'type' => $type
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching student-teacher statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API endpoint untuk Resume Nilai
     */
    public function assessmentStatistics(Request $request)
    {
        try {
            // Distribusi Grade
            $gradeDistribution = Penilaian::select('grade', DB::raw('count(*) as total'))
                                         ->whereNotNull('grade')
                                         ->groupBy('grade')
                                         ->orderBy('grade')
                                         ->get();

            $labels = $gradeDistribution->pluck('grade')->toArray();
            $data = $gradeDistribution->pluck('total')->map(function($item) {
                return (int) $item;
            })->toArray();

            // Statistik tambahan
            $totalPenilaian = Penilaian::count();
            $rataRataNilai = Penilaian::avg('nilai');
            $nilaiTertinggi = Penilaian::max('nilai');
            $nilaiTerendah = Penilaian::min('nilai');

            return response()->json([
                'success' => true,
                'labels' => $labels,
                'data' => $data,
                'statistics' => [
                    'total_penilaian' => $totalPenilaian,
                    'rata_rata' => round($rataRataNilai, 2),
                    'nilai_tertinggi' => $nilaiTertinggi,
                    'nilai_terendah' => $nilaiTerendah
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching assessment statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get real-time payment summary data for API
     */
    public function paymentSummary()
    {
        try {
            // Calculate total pembayaran bulan ini (paid payments for current month/year)
            $totalPembayaranBulanIni = Tagihan::where('status', 'paid')
                ->whereMonth('tanggal_pembayaran', now()->month)
                ->whereYear('tanggal_pembayaran', now()->year)
                ->sum('jumlah');

            // Calculate pembayaran pending (pending payments)
            $pembayaranPending = Tagihan::where('status', 'pending')->count();

            // Calculate pembayaran overdue (pending payments past due date)
            $pembayaranOverdue = Tagihan::where('status', 'pending')
                ->where('tanggal_jatuh_tempo', '<', now())
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_bulan_ini' => $totalPembayaranBulanIni,
                    'pembayaran_pending' => $pembayaranPending,
                    'pembayaran_overdue' => $pembayaranOverdue,
                    'last_updated' => now()->format('Y-m-d H:i:s')
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching payment summary: ' . $e->getMessage()
            ], 500);
        }
    }

    public function guruDashboard()
    {
        $guru = Auth::user()->guru;

        // Check if guru exists
        if (!$guru) {
            return redirect()->route('login')->with('error', 'Data guru tidak ditemukan. Silakan hubungi administrator.');
        }

        $jadwalHariIni = $guru->jadwalPembelajaran()
                             ->whereRaw('DAYOFWEEK(NOW()) = CASE
                                 WHEN hari = "senin" THEN 2
                                 WHEN hari = "selasa" THEN 3
                                 WHEN hari = "rabu" THEN 4
                                 WHEN hari = "kamis" THEN 5
                                 WHEN hari = "jumat" THEN 6
                                 WHEN hari = "sabtu" THEN 7
                                 END')
                             ->with(['kelas', 'mataPelajaran'])
                             ->get();

        return view('dashboard.guru', compact('guru', 'jadwalHariIni'));
    }

    public function ortuDashboard()
    {
        $siswa = Auth::user()->siswa;
        $pembayaranTerbaru = $siswa->pembayaran()
                                  ->orderBy('tanggal_pembayaran', 'desc')
                                  ->limit(5)
                                  ->get();
        $nilaiTerbaru = $siswa->penilaian()
                             ->with(['mataPelajaran', 'guru'])
                             ->orderBy('tanggal_penilaian', 'desc')
                             ->limit(5)
                             ->get();

        return view('dashboard.ortu', compact('siswa', 'pembayaranTerbaru', 'nilaiTerbaru'));
    }

    /**
     * API endpoint untuk statistik pembayaran realtime
     */
    public function paymentStatistics(Request $request)
    {
        try {
            $year = $request->get('year', now()->year);
            $type = $request->get('type', 'monthly'); // monthly atau yearly
            
            if ($type === 'yearly') {
                // Data pembayaran per tahun (5 tahun terakhir)
                $yearlyData = Tagihan::select(
                    DB::raw('YEAR(tanggal_pembayaran) as year'),
                    DB::raw('SUM(jumlah) as total')
                )
                ->where('status', 'paid')
                ->whereNotNull('tanggal_pembayaran')
                ->whereYear('tanggal_pembayaran', '>=', now()->year - 4)
                ->groupBy(DB::raw('YEAR(tanggal_pembayaran)'))
                ->orderBy('year')
                ->get();
                
                $labels = [];
                $data = [];
                
                for ($i = 4; $i >= 0; $i--) {
                    $targetYear = now()->year - $i;
                    $labels[] = $targetYear;
                    
                    $yearData = $yearlyData->firstWhere('year', $targetYear);
                    $data[] = $yearData ? (float) $yearData->total : 0;
                }
                
                return response()->json([
                    'success' => true,
                    'labels' => $labels,
                    'data' => $data,
                    'type' => 'yearly',
                    'title' => 'Statistik Pembayaran per Tahun'
                ]);
            } else {
                // Data pembayaran per bulan dalam tahun tertentu
                $monthlyData = Tagihan::select(
                    DB::raw('MONTH(tanggal_pembayaran) as month'),
                    DB::raw('SUM(jumlah) as total')
                )
                ->where('status', 'paid')
                ->whereNotNull('tanggal_pembayaran')
                ->whereYear('tanggal_pembayaran', $year)
                ->groupBy(DB::raw('MONTH(tanggal_pembayaran)'))
                ->orderBy('month')
                ->get();
                
                $monthNames = [
                    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                    5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug',
                    9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'
                ];
                
                $labels = [];
                $data = [];
                
                for ($month = 1; $month <= 12; $month++) {
                    $labels[] = $monthNames[$month];
                    
                    $monthData = $monthlyData->firstWhere('month', $month);
                    $data[] = $monthData ? (float) $monthData->total : 0;
                }
                
                return response()->json([
                    'success' => true,
                    'labels' => $labels,
                    'data' => $data,
                    'type' => 'monthly',
                    'year' => $year,
                    'title' => "Statistik Pembayaran Tahun {$year}"
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API endpoint untuk ringkasan statistik dashboard
     */
    public function dashboardSummary()
    {
        try {
            $currentYear = now()->year;
            $currentMonth = now()->month;
            
            // Total pembayaran bulan ini
            $totalBulanIni = Tagihan::where('status', 'paid')
                ->whereMonth('tanggal_pembayaran', $currentMonth)
                ->whereYear('tanggal_pembayaran', $currentYear)
                ->sum('jumlah');
            
            // Total pembayaran tahun ini
            $totalTahunIni = Tagihan::where('status', 'paid')
                ->whereYear('tanggal_pembayaran', $currentYear)
                ->sum('jumlah');
            
            // Pembayaran pending
            $pembayaranPending = Tagihan::where('status', 'pending')->count();
            
            // Pembayaran overdue
            $pembayaranOverdue = Tagihan::where('status', 'overdue')
                ->orWhere(function($query) {
                    $query->where('status', 'pending')
                          ->where('tanggal_jatuh_tempo', '<', now());
                })
                ->count();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'total_bulan_ini' => (float) $totalBulanIni,
                    'total_tahun_ini' => (float) $totalTahunIni,
                    'pembayaran_pending' => $pembayaranPending,
                    'pembayaran_overdue' => $pembayaranOverdue
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function siswaDashboard()
    {
        return redirect()->route('siswa.dashboard');
    }
}
