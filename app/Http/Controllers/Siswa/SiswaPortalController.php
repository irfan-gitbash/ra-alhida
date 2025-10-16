<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Siswa;
use App\Models\Materi;
use App\Models\Tagihan;
use App\Models\Penilaian;
use App\Models\JadwalPelajaran;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaPortalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();

            Log::info('SiswaPortalController Middleware Check', [
                'user_id'   => $user->id,
                'user_role' => $user->role->name ?? 'No role',
                'route'     => $request->route()->getName()
            ]);

            // Check if user has role relationship
            if (!$user->role) {
                Log::warning('User has no role assigned', [
                    'user_id' => $user->id
                ]);
                return redirect()->route('login')->with('error', 'Role tidak ditemukan. Silakan hubungi administrator.');
            }

            if ($user->role->name !== 'siswa') {
                Log::warning('Access denied - not a student', [
                    'user_id'   => $user->id,
                    'user_role' => $user->role->name ?? 'No role'
                ]);
                return redirect()->route('login')->with('error', 'Akses ditolak. Anda bukan siswa.');
            }

            return $next($request);
        });
    }

    /* ================================
     * Dashboard Siswa
     * ================================ */
    public function dashboard()
    {
        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();

            Log::info('Student Dashboard Access Attempt', [
                'user_id'           => $user->id,
                'user_name'         => $user->name,
                'user_role'         => $user->role->name ?? 'No role',
                'siswa_id'          => $user->siswa_id ?? 'No siswa_id',
                'has_siswa_relation'=> $user->siswa ? 'Yes' : 'No'
            ]);

            $siswa = $user->siswa;

            // Jika relasi siswa belum ada, fallback cari by nama
            if (!$siswa) {
                Log::warning('Student data not found for user', ['user_id' => $user->id]);

                $siswaByName = Siswa::where('nama_lengkap', $user->name)->first();
                if ($siswaByName) {
                    Log::info('Found siswa by name, updating relationship', [
                        'user_id'  => $user->id,
                        'siswa_id' => $siswaByName->id
                    ]);

                    $user->update(['siswa_id' => $siswaByName->id]);
                    $siswaByName->update(['user_id' => $user->id]);
                    $siswa = $siswaByName;
                } else {
                    return redirect()->route('login')
                        ->with('error', 'Data siswa tidak ditemukan. Silakan hubungi administrator.');
                }
            }

            // Mapping nama hari ke Bahasa Indonesia
            $dayMap = [
                'monday'    => 'senin',
                'tuesday'   => 'selasa',
                'wednesday' => 'rabu',
                'thursday'  => 'kamis',
                'friday'    => 'jumat',
                'saturday'  => 'sabtu',
                'sunday'    => 'minggu'
            ];
            
            $currentDay = strtolower(date('l'));
            $hariIni = $dayMap[$currentDay] ?? 'senin';
            
            Log::info('Dashboard Schedule Debug', [
                'current_day_english' => $currentDay,
                'current_day_indonesian' => $hariIni,
                'siswa_kelas_id' => $siswa->kelas_id,
                'date_today' => date('Y-m-d'),
                'day_number' => date('N') // 1=Monday, 7=Sunday
            ]);

            // Query jadwal hari ini dengan debugging
            $jadwalQuery = JadwalPelajaran::where('kelas_id', $siswa->kelas_id)
                                        ->where('hari', $hariIni)
                                        ->where('status', 'aktif')
                                        ->with(['waktuMengajar', 'mataPelajaran', 'guru'])
                                        ->orderBy('waktu_mengajar_id');
            
            $jadwalHariIni = $jadwalQuery->get();
            
            Log::info('Schedule Query Result', [
                'query_sql' => $jadwalQuery->toSql(),
                'query_bindings' => $jadwalQuery->getBindings(),
                'schedule_count' => $jadwalHariIni->count(),
                'schedules' => $jadwalHariIni->map(function($jadwal) {
                    return [
                        'id' => $jadwal->id,
                        'mata_pelajaran' => $jadwal->mataPelajaran->nama_mapel ?? 'N/A',
                        'guru' => $jadwal->guru->nama_lengkap ?? 'N/A',
                        'waktu' => $jadwal->waktuMengajar->waktu ?? 'N/A',
                        'status' => $jadwal->status
                    ];
                })
            ]);

            $data = [
                'siswa'           => $siswa,
                'kelas'           => $siswa->kelas,
                'tagihan_pending' => $siswa->tagihan()->where('status', 'pending')->count(),
                'tagihan_overdue' => $siswa->tagihan()->where('status', 'overdue')->count(),
                'total_tagihan'   => $siswa->tagihan()->sum('jumlah'),
                'materi_terbaru'  => Materi::where('kelas_id', $siswa->kelas_id)
                                        ->orderBy('created_at', 'desc')
                                        ->limit(5)
                                        ->get(),
                'jadwal_hari_ini' => $jadwalHariIni,
                'hari_ini'        => $hariIni,
                'hari_ini_formatted' => ucfirst($hariIni)
            ];

            return view('siswa.dashboard', $data);
        } catch (\Exception $e) {
            Log::error('Error in siswa dashboard', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString()
            ]);

            return redirect()->route('login')
                ->with('error', 'Terjadi kesalahan saat mengakses dashboard. Silakan coba lagi.');
        }
    }

    /* ================================
     * Profil Siswa
     * ================================ */
    public function profil()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Data siswa tidak ditemukan.');
        }

        return view('siswa.profil', compact('siswa'));
    }

    public function updateProfil(Request $request)
    {
        $siswa = Auth::user()->siswa;

        $request->validate([
            'alamat'     => 'required|string',
            'no_telepon' => 'required|string|max:15',
        ]);

        $siswa->update([
            'alamat'     => $request->alamat,
            'no_telepon' => $request->no_telepon,
        ]);

        return redirect()->route('siswa.profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /* ================================
     * Pembelajaran
     * ================================ */
    public function jadwal()
    {
        $siswa  = Auth::user()->siswa;
        $jadwal = JadwalPelajaran::where('kelas_id', $siswa->kelas_id)
                    ->with(['mataPelajaran', 'guru', 'waktuMengajar'])
                    ->orderBy('hari')
                    ->orderBy('waktu_mengajar_id')
                    ->get();

        return view('siswa.jadwal', compact('jadwal', 'siswa'));
    }

    public function materi()
    {
        $siswa  = Auth::user()->siswa;
        $materi = Materi::where('kelas_id', $siswa->kelas_id)
                    ->with(['mataPelajaran', 'guru'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

        return view('siswa.materi', compact('materi', 'siswa'));
    }

    public function showMateri($id)
    {
        $siswa  = Auth::user()->siswa;
        $materi = Materi::where('id', $id)
                    ->where('kelas_id', $siswa->kelas_id)
                    ->with(['mataPelajaran', 'guru'])
                    ->firstOrFail();

        // Update status baca menjadi sudah_baca ketika siswa melihat detail materi
        $materi->siswa()->updateExistingPivot($siswa->id, [
            'status_baca' => 'sudah_baca',
            'tanggal_baca' => now()
        ]);

        return view('siswa.show-materi', compact('materi', 'siswa'));
    }

    public function downloadMateri($id)
    {
        $siswa  = Auth::user()->siswa;
        $materi = Materi::where('id', $id)
                    ->where('kelas_id', $siswa->kelas_id)
                    ->firstOrFail();

        $filePath = storage_path('app/public/materi/pdf/' . $materi->file_pdf);

        if ($materi->file_pdf && file_exists($filePath)) {
            // Update status baca menjadi sudah_baca ketika siswa mendownload materi
            $materi->siswa()->updateExistingPivot($siswa->id, [
                'status_baca' => 'sudah_baca',
                'tanggal_baca' => now()
            ]);

            return response()->download($filePath, $materi->judul_materi . '.pdf');
        }

        return redirect()->back()->with('error', 'File tidak ditemukan.');
    }

    /* ================================
     * Tagihan
     * ================================ */
    public function tagihan()
    {
        $siswa   = Auth::user()->siswa;
        $tagihan = Tagihan::where('siswa_id', $siswa->id)
                        ->orderBy('tanggal_jatuh_tempo', 'desc')
                        ->paginate(10);

        return view('siswa.tagihan', compact('tagihan', 'siswa'));
    }

    public function detailTagihan($id)
    {
        $siswa   = Auth::user()->siswa;
        $tagihan = Tagihan::where('id', $id)
                        ->where('siswa_id', $siswa->id)
                        ->firstOrFail();

        return view('siswa.detail-tagihan', compact('tagihan', 'siswa'));
    }

    public function bayarTagihan(Request $request, $id)
    {
        $siswa = Auth::user()->siswa;
        $tagihan = Tagihan::where('id', $id)
                        ->where('siswa_id', $siswa->id)
                        ->firstOrFail();

        $validated = $request->validate([
            'metode_pembayaran' => 'required|in:cash,transfer,qris',
            'bukti_pembayaran'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan'        => 'nullable|string'
        ]);

        try {
            \DB::beginTransaction();

            $buktiPath = null;
            if ($request->hasFile('bukti_pembayaran')) {
                $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
            }

            $tagihan->update([
                'tanggal_pembayaran' => now(),
                'status'             => 'paid',
                'metode_pembayaran'  => $validated['metode_pembayaran'],
                'bukti_pembayaran'   => $buktiPath,
                'keterangan'         => $validated['keterangan'] ?? null,
            ]);

            \DB::commit();

            return redirect()->route('siswa.tagihan.detail', $tagihan->id)
                ->with('success', 'Pembayaran berhasil dikirim.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /* ================================
     * Penilaian
     * ================================ */
    public function penilaian()
    {
        $siswa     = Auth::user()->siswa;
        $penilaian = Penilaian::where('siswa_id', $siswa->id)
                        ->with(['mataPelajaran', 'kategoriNilai', 'guru'])
                        ->orderBy('tanggal_penilaian', 'desc')
                        ->paginate(10);

        return view('siswa.penilaian', compact('penilaian', 'siswa'));
    }

    public function cetakPenilaian()
    {
        $siswa     = Auth::user()->siswa;
        $penilaian = Penilaian::where('siswa_id', $siswa->id)
                        ->with(['mataPelajaran', 'guru'])
                        ->orderBy('tanggal_penilaian', 'desc')
                        ->get();

        $pdf = Pdf::loadView('siswa.cetak-penilaian', compact('penilaian', 'siswa'));

        return $pdf->download('penilaian-' . $siswa->nama_lengkap . '-' . date('Y-m-d') . '.pdf');
    }

    public function cetakPenilaianSemester(Request $request)
    {
        $siswa          = Auth::user()->siswa;
        $semester       = $request->get('semester', 1);
        $tahunAkademik  = $request->get('tahun_akademik', date('Y'));

        $penilaian = Penilaian::where('siswa_id', $siswa->id)
                        ->where('semester_id', $semester)
                        ->where('tahun_ajaran_id', $tahunAkademik)
                        ->with(['mataPelajaran', 'guru'])
                        ->orderBy('tanggal_penilaian', 'desc')
                        ->get();

        $pdf = Pdf::loadView('siswa.cetak-penilaian-semester', compact(
            'penilaian',
            'siswa',
            'semester',
            'tahunAkademik'
        ));

        return $pdf->download(
            'penilaian-semester-' . $semester . '-' . $siswa->nama_lengkap . '-' . $tahunAkademik . '.pdf'
        );
    }
}
