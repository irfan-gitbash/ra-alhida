<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TahunAkademikController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\Admin\MateriController;
use App\Http\Controllers\Admin\WaktuMengajarController;
use App\Http\Controllers\Admin\PenggajianController;
use App\Http\Controllers\Siswa\SiswaPortalController;

// Landing Page Routes
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/about', [LandingController::class, 'about'])->name('landing.about');
Route::get('/programs', [LandingController::class, 'programs'])->name('landing.programs');
Route::get('/contact', [LandingController::class, 'contact'])->name('landing.contact');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/signup', [AuthController::class, 'showSignupForm'])->name('signup');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes (Protected)
Route::middleware(['auth'])->group(function () {
    // Main dashboard route that redirects based on role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Role-specific dashboard routes
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/guru/dashboard', [DashboardController::class, 'guruDashboard'])->name('guru.dashboard');
    Route::get('/ortu/dashboard', [DashboardController::class, 'ortuDashboard'])->name('ortu.dashboard');
});

// Route untuk admin
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    Route::resource('guru-karyawan', AdminController::class, ['only' => ['index']]);

    // Route untuk Tahun Akademik
    Route::resource('tahun-akademik', TahunAkademikController::class);
    Route::get('tahun-akademik-pdf', [TahunAkademikController::class, 'generatePdf'])->name('tahun-akademik.pdf');

    // Routes untuk Guru
    Route::resource('guru', GuruController::class);
    Route::get('guru-print', [GuruController::class, 'print'])->name('guru.print');

    // Routes untuk Kelas
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::get('/kelas/{id}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
    Route::put('/kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');
    Route::get('kelas-print', [KelasController::class, 'print'])->name('kelas.print');

    // Mata Pelajaran resource route
    Route::resource('mata-pelajaran', MataPelajaranController::class);
    Route::get('mata-pelajaran-print', [MataPelajaranController::class, 'print'])->name('mata-pelajaran.print');

    // Waktu Mengajar routes
    Route::resource('waktu-mengajar', WaktuMengajarController::class);
    Route::get('waktu-mengajar-pdf', [WaktuMengajarController::class, 'generatePdf'])->name('waktu-mengajar.pdf');

    // Custom jadwal-pelajaran routes (must be before resource route)
    Route::get('jadwal-pelajaran/cetak', [JadwalPelajaranController::class, 'cetak'])->name('jadwal-pelajaran.cetak');
    Route::get('get-siswa-by-kelas-jadwal', [JadwalPelajaranController::class, 'getSiswaByKelas'])->name('jadwal-pelajaran.get-siswa-by-kelas');

    // Jadwal Pelajaran resource route
    Route::resource('jadwal-pelajaran', JadwalPelajaranController::class);

    // Routes untuk Materi
    Route::resource('materi', MateriController::class);
    Route::get('materi-print', [MateriController::class, 'print'])->name('materi.print');
    Route::get('get-siswa-by-kelas-materi', [MateriController::class, 'getSiswaByKelas'])->name('materi.get-siswa-by-kelas');

    // Routes untuk Penggajian
    Route::resource('penggajian', App\Http\Controllers\Admin\PenggajianController::class);
    Route::get('penggajian/{id}/cetak-slip', [App\Http\Controllers\Admin\PenggajianController::class, 'cetakSlip'])->name('penggajian.cetak-slip');
    Route::get('penggajian-riwayat', [App\Http\Controllers\Admin\PenggajianController::class, 'riwayat'])->name('penggajian.riwayat');
    Route::get('penggajian-laporan', [App\Http\Controllers\Admin\PenggajianController::class, 'laporan'])->name('penggajian.laporan');
    Route::get('get-guru-jabatan/{id}', [App\Http\Controllers\Admin\PenggajianController::class, 'getGuruJabatan'])->name('penggajian.get-guru-jabatan');

    // Route untuk siswa management (admin only)
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{id}', [SiswaController::class, 'show'])->name('siswa.show');
    Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    Route::get('/siswa-print/{id?}', [SiswaController::class, 'printPdf'])->name('siswa.print');

    // Routes untuk Kategori Nilai
    Route::get('/kategori-nilai', [App\Http\Controllers\KategoriNilaiController::class, 'index'])->name('kategori-nilai.index');
    Route::get('/kategori-nilai/create', [App\Http\Controllers\KategoriNilaiController::class, 'create'])->name('kategori-nilai.create');
    Route::post('/kategori-nilai', [App\Http\Controllers\KategoriNilaiController::class, 'store'])->name('kategori-nilai.store');
    Route::get('/kategori-nilai/{id}/edit', [App\Http\Controllers\KategoriNilaiController::class, 'edit'])->name('kategori-nilai.edit');
    Route::put('/kategori-nilai/{id}', [App\Http\Controllers\KategoriNilaiController::class, 'update'])->name('kategori-nilai.update');
    Route::delete('/kategori-nilai/{id}', [App\Http\Controllers\KategoriNilaiController::class, 'destroy'])->name('kategori-nilai.destroy');
    Route::get('/kategori-nilai/download-pdf', [App\Http\Controllers\KategoriNilaiController::class, 'downloadPdf'])->name('kategori-nilai.download-pdf');

    // Routes untuk Penilaian
    Route::get('/penilaian', [App\Http\Controllers\PenilaianController::class, 'index'])->name('penilaian.index');
    Route::post('/penilaian', [App\Http\Controllers\PenilaianController::class, 'store'])->name('penilaian.store');
    Route::get('/penilaian/{id}/edit', [App\Http\Controllers\PenilaianController::class, 'edit'])->name('penilaian.edit');
    Route::put('/penilaian/{id}', [App\Http\Controllers\PenilaianController::class, 'update'])->name('penilaian.update');
    Route::delete('/penilaian/{id}', [App\Http\Controllers\PenilaianController::class, 'destroy'])->name('penilaian.destroy');
    Route::get('/penilaian-pdf', [App\Http\Controllers\PenilaianController::class, 'generatePdf'])->name('penilaian.pdf');
    Route::get('/get-siswa-by-kelas', [App\Http\Controllers\PenilaianController::class, 'getSiswaByKelas'])->name('get-siswa-by-kelas');

    // Payment routes
    Route::prefix('pembayaran')->name('pembayaran.')->group(function () {
        Route::get('/', [PembayaranController::class, 'index'])->name('index');
        Route::post('/create-tagihan', [PembayaranController::class, 'createTagihan'])->name('create-tagihan');
        Route::post('/input-pembayaran', [PembayaranController::class, 'inputPembayaran'])->name('input-pembayaran');
        Route::get('/cetak-kwitansi/{id}', [PembayaranController::class, 'cetakKwitansi'])->name('cetak-kwitansi');
    });
});

// Basic test route without middleware
Route::get('/siswa/basic-test', function() {
    return 'Basic siswa routing is working!';
})->name('siswa.basic.test');

// Routes untuk Siswa Portal
Route::middleware(['auth'])->prefix('siswa')->name('siswa.')->group(function () {
    // Test route for debugging
    Route::get('/test', function() {
        return 'Siswa routes are working! User: ' . Auth::user()->name . ' Role: ' . (Auth::user()->role->name ?? 'No role');
    })->name('test');

    // Debug route without controller middleware
    Route::get('/debug', function() {
        $user = Auth::user();
        return response()->json([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_role' => $user->role->name ?? 'No role',
            'siswa_id' => $user->siswa_id ?? 'No siswa_id',
            'has_siswa_relation' => $user->siswa ? 'Yes' : 'No',
            'route_working' => true
        ]);
    })->name('debug');

    Route::get('/dashboard', [SiswaPortalController::class, 'dashboard'])->name('dashboard');

    // Profil Siswa
    Route::get('/profil', [SiswaPortalController::class, 'profil'])->name('profil');
    Route::put('/profil', [SiswaPortalController::class, 'updateProfil'])->name('profil.update');

    // Pembelajaran
    Route::get('/jadwal', [SiswaPortalController::class, 'jadwal'])->name('jadwal');
    Route::get('/materi', [SiswaPortalController::class, 'materi'])->name('materi');
    Route::get('/materi/{id}', [SiswaPortalController::class, 'showMateri'])->name('materi.show');
    Route::get('/materi/download/{id}', [SiswaPortalController::class, 'downloadMateri'])->name('materi.download');

    // Tagihan
    Route::get('/tagihan', [SiswaPortalController::class, 'tagihan'])->name('tagihan');
    Route::get('/tagihan/{id}', [SiswaPortalController::class, 'detailTagihan'])->name('tagihan.detail');
    Route::post('/tagihan/{id}/bayar', [SiswaPortalController::class, 'bayarTagihan'])->name('tagihan.bayar');

    // Penilaian
    Route::get('/penilaian', [SiswaPortalController::class, 'penilaian'])->name('penilaian');
    Route::get('/penilaian/cetak', [SiswaPortalController::class, 'cetakPenilaian'])->name('penilaian.cetak');
    Route::get('/penilaian/cetak-semester', [SiswaPortalController::class, 'cetakPenilaianSemester'])->name('penilaian.cetak-semester');
});

// API Routes untuk Dashboard Statistics
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard/payment-statistics', [DashboardController::class, 'paymentStatistics'])->name('admin.dashboard.payment-statistics');
    Route::get('/admin/dashboard/summary', [DashboardController::class, 'dashboardSummary'])->name('admin.dashboard.summary');
    Route::get('/api/dashboard/payment-summary', [DashboardController::class, 'paymentSummary'])->name('api.dashboard.payment-summary');
    Route::get('/api/dashboard/payment-statistics', [DashboardController::class, 'paymentStatistics'])->name('api.dashboard.payment-statistics');
    Route::get('/api/dashboard/student-teacher-statistics', [DashboardController::class, 'studentTeacherStatistics'])->name('api.dashboard.student-teacher-statistics');
    Route::get('/api/dashboard/assessment-statistics', [DashboardController::class, 'assessmentStatistics'])->name('api.dashboard.assessment-statistics');
});
