@extends('layouts.app')

@section('title', 'Dashboard - RA AL-HIDA')

@section('content')


<!-- Header Section -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pt-md-3 pb-2 mb-3 border-bottom">
    <h1 class="h3 h2-md mb-0">
        <i class="fas fa-tachometer-alt me-2"></i>
        <span class="d-none d-sm-inline">Dashboard</span>
        <span class="d-sm-none">Dashboard</span>
    </h1>
</div>

<!-- Real-time Status Indicator -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Dashboard Overview</h5>
    <div class="d-flex align-items-center">
        <span class="badge bg-success me-2" id="connection-status">
            <i class="fas fa-circle me-1"></i>Live
        </span>
        <small class="text-muted" id="last-updated">
            Last updated: {{ now()->format('H:i:s') }}
        </small>
    </div>
</div>

<!-- Stats Cards - Enhanced dengan data dari menu halaman -->
<div class="row g-2 g-md-3 g-lg-4 mb-4">
    <!-- Total Siswa Aktif Card -->
    <div class="col-6 col-md-6 col-xl-3">
        <div class="card stats-card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label small mb-1 text-white-50">
                            <span class="d-none d-sm-inline">TOTAL SISWA AKTIF</span>
                            <span class="d-sm-none">SISWA</span>
                        </div>
                        <div class="stats-value h2 mb-0 fw-bold">{{ $totalSiswa }}</div>
                        <div class="stats-detail small mt-1">
                            <i class="fas fa-male me-1"></i>{{ $totalSiswaLakiLaki }} L |
                            <i class="fas fa-female me-1"></i>{{ $totalSiswaPerempuan }} P
                        </div>
                        <div class="stats-icon mt-2">
                            <i class="fas fa-user-graduate" style="font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Guru Card -->
    <div class="col-6 col-md-6 col-xl-3">
        <div class="card stats-card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label small mb-1 text-white-50">
                            <span class="d-none d-sm-inline">TOTAL GURU</span>
                            <span class="d-sm-none">GURU</span>
                        </div>
                        <div class="stats-value h2 mb-0 fw-bold">{{ $totalGuru }}</div>
                        <div class="stats-detail small mt-1">
                            <i class="fas fa-users me-1"></i>Guru Aktif
                        </div>
                        <div class="stats-icon mt-2">
                            <i class="fas fa-chalkboard-teacher" style="font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pembayaran Bulan Ini Card -->
    <div class="col-6 col-md-6 col-xl-3">
        <div class="card stats-card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label small mb-1 text-white-50">
                            <span class="d-none d-lg-inline">PEMBAYARAN BULAN INI</span>
                            <span class="d-lg-none">PEMBAYARAN</span>
                        </div>
                        <div class="stats-value h5 mb-0 fw-bold">
                            <span class="d-none d-sm-inline">Rp {{ number_format($totalPembayaranBulanIni, 0, ',', '.') }}</span>
                            <span class="d-sm-none">{{ $totalPembayaranBulanIni >= 1000000 ? number_format($totalPembayaranBulanIni/1000000, 1) . 'M' : number_format($totalPembayaranBulanIni/1000, 0) . 'K' }}</span>
                        </div>
                        <div class="stats-icon mt-2">
                            <i class="fas fa-money-bill-wave" style="font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pembayaran Pending Card -->
    <div class="col-6 col-md-6 col-xl-3">
        <div class="card stats-card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stats-label small mb-1 text-white-50">
                            <span class="d-none d-sm-inline">PEMBAYARAN PENDING</span>
                            <span class="d-sm-none">PENDING</span>
                        </div>
                        <div class="stats-value h2 mb-0 fw-bold">{{ $pembayaranPending }}</div>
                        <div class="stats-detail small mt-1">
                            <i class="fas fa-exclamation-triangle me-1"></i>{{ $pembayaranOverdue }} Overdue
                        </div>
                        <div class="stats-icon mt-2">
                            <i class="fas fa-exclamation-triangle" style="font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Chart Section - Responsive Design sesuai gambar -->
<div class="row g-3 g-md-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-chart-line me-2 text-primary"></i>
                        <span class="d-none d-sm-inline">Statistik Pembayaran</span>
                        <span class="d-sm-none">Statistik</span>
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm btn-outline-primary" id="refresh-btn" onclick="loadPaymentData()" title="Refresh Data">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" id="auto-update-btn" onclick="toggleAutoUpdate()" title="Pause/Resume Auto Update">
                            <i class="fas fa-pause"></i>
                        </button>
                        <span class="badge bg-success" id="connection-status">
                            <i class="fas fa-circle me-1"></i>Live
                        </span>
                        <small class="text-muted" id="last-updated">
                            Last updated: {{ now()->format('H:i:s') }}
                        </small>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-primary" id="monthlyBtn" onclick="loadChart('monthly')">
                                <span class="d-none d-sm-inline">Bulanan</span>
                                <span class="d-sm-none">Bulan</span>
                            </button>
                            <button type="button" class="btn btn-outline-primary" id="yearlyBtn" onclick="loadChart('yearly')">
                                <span class="d-none d-sm-inline">Tahunan</span>
                                <span class="d-sm-none">Tahun</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="chart-wrapper position-relative">
                    <div class="chart-container-responsive" style="height: 400px; position: relative;">
                        <canvas id="paymentChart" style="width: 100%; height: 100%;"></canvas>
                        <div id="chartLoading" class="position-absolute top-50 start-50 translate-middle text-center" style="display: none;">
                            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                            <span class="small">Memuat data...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Students and Teachers Chart -->
<div class="row g-3 g-md-4 mb-4">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-chart-bar me-2 text-success"></i>
                        <span class="d-none d-sm-inline">Grafik Siswa dan Guru</span>
                        <span class="d-sm-none">Siswa & Guru</span>
                    </h5>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-success" id="currentSemesterBtn" onclick="loadStudentTeacherChart('current')">
                            <span class="d-none d-sm-inline">Semester Ini</span>
                            <span class="d-sm-none">Sekarang</span>
                        </button>
                        <button type="button" class="btn btn-outline-success" id="allSemesterBtn" onclick="loadStudentTeacherChart('all')">
                            <span class="d-none d-sm-inline">Semua Semester</span>
                            <span class="d-sm-none">Semua</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="chart-wrapper position-relative">
                    <div class="chart-container-responsive" style="height: 350px; position: relative;">
                        <canvas id="studentTeacherChart" style="width: 100%; height: 100%;"></canvas>
                        <div id="studentTeacherLoading" class="position-absolute top-50 start-50 translate-middle text-center" style="display: none;">
                            <div class="spinner-border spinner-border-sm text-success me-2" role="status"></div>
                            <span class="small">Memuat data...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assessment Chart -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-chart-pie me-2 text-warning"></i>
                        <span class="d-none d-sm-inline">Resume Nilai</span>
                        <span class="d-sm-none">Nilai</span>
                    </h5>
                </div>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="chart-wrapper position-relative">
                    <div class="chart-container-responsive" style="height: 350px; position: relative;">
                        <canvas id="assessmentChart" style="width: 100%; height: 100%;"></canvas>
                        <div id="assessmentLoading" class="position-absolute top-50 start-50 translate-middle text-center" style="display: none;">
                            <div class="spinner-border spinner-border-sm text-warning me-2" role="status"></div>
                            <span class="small">Memuat data...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-3 p-md-4">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-clock me-2 text-info"></i>
                    <span class="d-none d-sm-inline">Aktivitas Terbaru</span>
                    <span class="d-sm-none">Aktivitas</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 px-3 px-md-4 py-3">
                                    <span class="d-none d-md-inline">Waktu</span>
                                    <span class="d-md-none">Time</span>
                                </th>
                                <th class="border-0 px-3 px-md-4 py-3">Aktivitas</th>
                                <th class="border-0 px-3 px-md-4 py-3 d-none d-sm-table-cell">User</th>
                                <th class="border-0 px-3 px-md-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="px-3 px-md-4 py-3">
                                    <small class="text-muted">{{ now()->format('H:i') }}</small>
                                </td>
                                <td class="px-3 px-md-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-sign-in-alt text-success me-2"></i>
                                        <span class="small">
                                            <span class="d-none d-md-inline">Login ke sistem</span>
                                            <span class="d-md-none">Login</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-3 px-md-4 py-3 d-none d-sm-table-cell">
                                    <small class="text-muted">{{ Auth::user()->name }}</small>
                                </td>
                                <td class="px-3 px-md-4 py-3">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                        <i class="fas fa-check-circle me-1"></i>
                                        <span class="d-none d-sm-inline">Berhasil</span>
                                        <span class="d-sm-none">OK</span>
                                    </span>
                                </td>
                            </tr>
                            <!-- Additional activity rows can be added here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@push('styles')
<style>
/* Base Responsive Styles sesuai gambar */
.stats-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-radius: 12px !important;
    overflow: hidden;
}

.stats-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
}

.icon-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

/* Chart container responsive */
.chart-container-responsive {
    position: relative;
    width: 100%;
    height: 400px;
    min-height: 300px;
}

.chart-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
}

/* Clean White Header */
.chart-header-clean {
    background: #ffffff !important;
    background-color: #ffffff !important;
    border-bottom: 1px solid #e9ecef !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
}

.chart-loading {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 10;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 8px;
    padding: 1rem;
}

/* Legacy Chart Container for Compatibility */
.chart-container {
    position: relative;
    height: 350px;
    width: 100%;
}

/* Card Header Clean White Style */
.card-header {
    background: #ffffff !important;
    background-color: #ffffff !important;
    background-image: none !important;
    border-bottom: 1px solid #f0f0f0 !important;
}

/* Specific styling for chart card header */
.card .card-header {
    background: #ffffff !important;
    background-color: #ffffff !important;
    background-image: none !important;
    color: #333333 !important;
}

/* Mobile Responsive Styles */
@media (max-width: 576px) {
    .h3 {
        font-size: 1.5rem;
    }

    .stats-card .card-body {
        padding: 1rem !important;
    }

    .stats-value.h2 {
        font-size: 1.5rem !important;
    }

    .stats-value.h5 {
        font-size: 1rem !important;
    }

    .stats-value.h5-sm {
        font-size: 1.1rem !important;
    }

    .stats-label {
        font-size: 0.7rem !important;
    }

    .icon-circle {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }

    .stats-icon i {
        font-size: 18px !important;
    }

    .chart-container-responsive {
        height: 300px !important;
        min-height: 250px !important;
    }

    .card-header h5 {
        font-size: 1rem !important;
    }

    .card-body {
        padding: 0.5rem !important;
    }

    .chart-header-clean {
        padding: 0.75rem !important;
        background: #ffffff !important;
    }

    .btn-group-sm .btn {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }

    .table td, .table th {
        padding: 0.5rem !important;
        font-size: 0.85rem;
    }

    .badge {
        font-size: 0.7rem;
    }
}

/* Small Mobile (up to 480px) */
@media (max-width: 480px) {
    .stats-value {
        font-size: 1rem !important;
    }

    .btn-group {
        width: 100%;
    }

    .btn-group .btn {
        flex: 1;
    }

    #yearSelect {
        width: 100% !important;
        margin-top: 0.5rem;
    }
}

/* Tablet Responsive Styles */
@media (min-width: 577px) and (max-width: 768px) {
    .chart-container-responsive {
        height: 350px;
        min-height: 300px;
    }

    .stats-icon i {
        font-size: 20px;
    }
}

/* Desktop Responsive Styles */
@media (min-width: 769px) {
    .chart-container-responsive {
        height: 400px;
        min-height: 350px;
    }

    .stats-icon i {
        font-size: 24px;
    }
}

/* Large Desktop Responsive Styles */
@media (min-width: 1200px) {
    .chart-container-responsive {
        height: 450px;
        min-height: 400px;
    }

    .icon-circle {
        width: 52px;
        height: 52px;
        font-size: 22px;
    }
}

/* Chart Canvas Responsive */
.chart-container-responsive canvas {
    width: 100% !important;
    height: 100% !important;
    max-width: 100%;
    display: block;
}

/* Legacy Chart Canvas */
.chart-container canvas {
    width: 100% !important;
    height: 100% !important;
    max-width: 100%;
    display: block;
    border-radius: 4px;
}

/* Landscape Mobile */
@media (max-height: 500px) and (orientation: landscape) {
    .chart-container-responsive {
        height: 250px !important;
        min-height: 200px !important;
    }

    .stats-card .card-body {
        padding: 0.75rem !important;
    }

    .chart-header-clean {
        padding: 0.5rem !important;
    }

    .stats-card .card-body {
        padding: 0.5rem !important;
    }
}

/* Touch optimization */
@media (hover: none) and (pointer: coarse) {
    .btn {
        min-height: 44px;
    }

    .chart-container-responsive {
        touch-action: pan-x pan-y;
    }

    .form-select {
        min-height: 44px;
    }
}

/* Chart Padding Responsive Utilities */
.chart-padding-xs {
    padding: 0.25rem !important;
}

.chart-padding-sm {
    padding: 0.5rem !important;
}

.chart-padding-md {
    padding: 0.75rem !important;
}

.chart-padding-lg {
    padding: 1rem !important;
}

/* Responsive Padding Classes */
@media (min-width: 576px) {
    .chart-padding-sm-sm {
        padding: 0.5rem !important;
    }

    .chart-padding-md-sm {
        padding: 0.75rem !important;
    }
}

@media (min-width: 768px) {
    .chart-padding-md-md {
        padding: 0.75rem !important;
    }

    .chart-padding-lg-md {
        padding: 1rem !important;
    }
}

@media (min-width: 992px) {
    .chart-padding-lg-lg {
        padding: 1.25rem !important;
    }
}

/* Responsive Text Classes */
@media (max-width: 576px) {
    .chart-text-md-sm {
        font-size: 0.8rem !important;
    }

    .chart-full-width-sm {
        width: 100% !important;
    }
}

/* Tablet Portrait (577px to 768px) */
@media (min-width: 577px) and (max-width: 768px) {
    /* Full-Screen Chart Tablet */
    .chart-container-fullscreen {
        height: 65vh;
        min-height: 400px;
        max-height: 75vh;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    .chart-fullscreen-card {
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    /* Legacy Chart Container */
    .chart-container {
        height: 350px;
        min-height: 320px;
        max-height: 400px;
    }

    .icon-circle {
        width: 42px;
        height: 42px;
        font-size: 18px;
    }
}

/* Tablet Landscape / Small Desktop (769px to 992px) */
@media (min-width: 769px) and (max-width: 992px) {
    /* Full-Screen Chart Small Desktop */
    .chart-container-fullscreen {
        height: 70vh;
        min-height: 450px;
        max-height: 80vh;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    .chart-fullscreen-card {
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    /* Legacy Chart Container */
    .chart-container {
        height: 380px;
        min-height: 350px;
        max-height: 420px;
    }
}

/* Medium Desktop (993px to 1199px) */
@media (min-width: 993px) and (max-width: 1199px) {
    /* Full-Screen Chart Medium Desktop */
    .chart-container-fullscreen {
        height: 75vh;
        min-height: 500px;
        max-height: 85vh;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    .chart-fullscreen-card {
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    /* Legacy Chart Container */
    .chart-container {
        height: 400px;
        min-height: 380px;
        max-height: 450px;
    }
}

/* Large Screens (1200px+) */
@media (min-width: 1200px) {
    /* Full-Screen Chart Large Desktop */
    .chart-container-fullscreen {
        height: 80vh;
        min-height: 600px;
        max-height: 90vh;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    .chart-fullscreen-card {
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    /* Legacy Chart Container */
    .chart-container {
        height: 420px;
        min-height: 400px;
        max-height: 500px;
    }

    .icon-circle {
        width: 52px;
        height: 52px;
        font-size: 22px;
    }
}

/* Extra Large Screens (1400px+) */
@media (min-width: 1400px) {
    /* Full-Screen Chart Extra Large */
    .chart-container-fullscreen {
        height: 85vh;
        min-height: 700px;
        max-height: 95vh;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    .chart-fullscreen-card {
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    /* Legacy Chart Container */
    .chart-container {
        height: 450px;
        min-height: 420px;
        max-height: 550px;
    }
}

/* Landscape Mobile Orientation */
@media (max-height: 500px) and (orientation: landscape) {
    /* Full-Screen Chart Landscape */
    .chart-container-fullscreen {
        height: 80vh;
        min-height: 250px;
        max-height: 90vh;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    .chart-fullscreen-card {
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    .chart-header-clean {
        padding: 0.5rem !important;
    }

    /* Legacy Chart Container */
    .chart-container {
        height: 200px;
        min-height: 180px;
        max-height: 220px;
    }

    .stats-card .card-body {
        padding: 0.5rem !important;
    }
}

/* Chart Canvas Responsive */
.chart-container canvas {
    width: 100% !important;
    height: auto !important;
    max-width: 100%;
    display: block;
}

/* Chart Loading State */
.chart-container.loading {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
}

.chart-container.loading::before {
    content: 'Memuat grafik...';
    color: #6c757d;
    font-size: 14px;
}

/* Chart Error State */
.chart-container.error {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    color: #dc3545;
    font-size: 14px;
}

/* Control Buttons */
#refresh-btn, #auto-update-btn {
    border-radius: 0.375rem;
    transition: all 0.3s ease;
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

#refresh-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

#refresh-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

#auto-update-btn.btn-outline-success {
    border-color: #198754;
    color: #198754;
}

#auto-update-btn.btn-outline-success:hover {
    background-color: #198754;
    color: white;
}

/* Ensure proper aspect ratio */
@media (max-width: 576px) {
    .chart-container {
        aspect-ratio: 16/10;
    }
}

@media (min-width: 577px) and (max-width: 768px) {
    .chart-container {
        aspect-ratio: 16/9;
    }
}

@media (min-width: 769px) {
    .chart-container {
        aspect-ratio: 2/1;
    }
}

/* Mobile Sidebar Styles */
.user-info-mobile {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-bottom: 1px solid #e9ecef;
}

.user-avatar-mobile {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid rgba(255, 255, 255, 0.3);
    position: relative;
    flex-shrink: 0;
}

.avatar-img-mobile {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder-mobile {
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: bold;
    color: white;
}

.user-details-mobile {
    flex: 1;
    min-width: 0;
}

.user-name-mobile {
    font-size: 16px;
    color: white !important;
    margin-bottom: 4px;
    font-weight: 600;
    line-height: 1.2;
    word-wrap: break-word;
}

.user-role-mobile {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.9) !important;
    background: rgba(255, 255, 255, 0.15);
    padding: 3px 10px;
    border-radius: 12px;
    display: inline-block;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.mobile-nav-menu {
    padding: 0;
}

.mobile-nav-item {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: #333;
    text-decoration: none;
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.2s ease;
    position: relative;
}

.mobile-nav-item:hover {
    background-color: #f8f9fa;
    color: #667eea;
    text-decoration: none;
}

.mobile-nav-item.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-left: 4px solid #5a67d8;
}

.mobile-nav-item.active:hover {
    color: white;
}

.mobile-nav-item i {
    width: 20px;
    margin-right: 15px;
    font-size: 16px;
    text-align: center;
}

.mobile-nav-item span {
    flex: 1;
    font-weight: 500;
}

.mobile-nav-item.dropdown-toggle::after {
    content: none;
}

.mobile-nav-item .fa-chevron-down {
    font-size: 12px;
    transition: transform 0.2s ease;
}

.mobile-nav-item[aria-expanded="true"] .fa-chevron-down {
    transform: rotate(180deg);
}

.mobile-nav-submenu {
    background-color: #f8f9fa;
    border-left: 3px solid #667eea;
}

.mobile-nav-subitem {
    display: flex;
    align-items: center;
    padding: 12px 20px 12px 45px;
    color: #666;
    text-decoration: none;
    border-bottom: 1px solid #e9ecef;
    transition: all 0.2s ease;
    font-size: 14px;
}

.mobile-nav-subitem:hover {
    background-color: #e9ecef;
    color: #333;
    text-decoration: none;
}

.mobile-nav-subitem i {
    width: 16px;
    margin-right: 12px;
    font-size: 14px;
    text-align: center;
}

.mobile-nav-divider {
    height: 1px;
    background-color: #e9ecef;
    margin: 10px 0;
}

.mobile-nav-item.text-danger:hover {
    background-color: #f8d7da;
    color: #dc3545 !important;
}

/* Offcanvas customization */
.offcanvas-start {
    border-right: 1px solid #e9ecef;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
}

.offcanvas-header {
    padding: 20px;
}

.offcanvas-title {
    color: #333;
    font-size: 18px;
}

/* Smooth animations */
.mobile-nav-item,
.mobile-nav-subitem {
    transition: all 0.2s ease-in-out;
}

/* Active state for current page */
.mobile-nav-item.current-page {
    background-color: #e3f2fd;
    color: #1976d2;
    border-left: 4px solid #1976d2;
}

.mobile-nav-subitem.current-page {
    background-color: #e8f5e8;
    color: #2e7d32;
    font-weight: 600;
}

/* Mobile Responsive Improvements */
@media (max-width: 576px) {
    .offcanvas-start {
        width: 85% !important;
        max-width: 320px;
    }

    .user-info-mobile {
        padding: 15px !important;
    }

    .user-avatar-mobile {
        width: 45px;
        height: 45px;
    }

    .user-name-mobile {
        font-size: 15px;
    }

    .user-role-mobile {
        font-size: 11px;
        padding: 2px 8px;
    }

    .mobile-nav-item {
        padding: 12px 15px;
    }

    .mobile-nav-item i {
        width: 18px;
        margin-right: 12px;
        font-size: 15px;
    }

    .mobile-nav-subitem {
        padding: 10px 15px 10px 40px;
        font-size: 13px;
    }

    .mobile-nav-subitem i {
        width: 14px;
        margin-right: 10px;
        font-size: 13px;
    }
}

/* Very Small Mobile (up to 360px) */
@media (max-width: 360px) {
    .offcanvas-start {
        width: 90% !important;
    }

    .user-name-mobile {
        font-size: 14px;
    }

    .mobile-nav-item span {
        font-size: 14px;
    }

    .mobile-nav-subitem span {
        font-size: 12px;
    }
}

/* Landscape Mobile */
@media (max-height: 500px) and (orientation: landscape) {
    .user-info-mobile {
        padding: 10px 15px !important;
    }

    .user-avatar-mobile {
        width: 40px;
        height: 40px;
    }

    .mobile-nav-item {
        padding: 10px 15px;
    }

    .mobile-nav-subitem {
        padding: 8px 15px 8px 35px;
    }
}

/* Smooth scrolling for mobile sidebar */
.offcanvas-body {
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
}

/* Better touch targets */
.mobile-nav-item,
.mobile-nav-subitem {
    min-height: 44px;
    display: flex;
    align-items: center;
}

/* Loading state for mobile sidebar */
.mobile-sidebar-loading {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100px;
    color: #666;
}

/* Accessibility improvements */
.mobile-nav-item:focus,
.mobile-nav-subitem:focus {
    outline: 2px solid #667eea;
    outline-offset: -2px;
}

/* Dark mode support (if needed) */
@media (prefers-color-scheme: dark) {
    .mobile-nav-item {
        color: #e9ecef;
        border-bottom-color: #495057;
    }

    .mobile-nav-item:hover {
        background-color: #495057;
        color: #667eea;
    }

    .mobile-nav-submenu {
        background-color: #495057;
    }

    .mobile-nav-subitem {
        color: #ced4da;
        border-bottom-color: #6c757d;
    }

    .mobile-nav-subitem:hover {
        background-color: #6c757d;
        color: #e9ecef;
    }
}

/* High DPI Displays */
@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
    .icon-circle {
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
}

/* Utility Classes for Chart Responsiveness */
.chart-responsive-xs {
    height: 250px !important;
    min-height: 200px !important;
}

.chart-responsive-sm {
    height: 300px !important;
    min-height: 250px !important;
}

.chart-responsive-md {
    height: 400px !important;
    min-height: 350px !important;
}

.chart-responsive-lg {
    height: 500px !important;
    min-height: 450px !important;
}

.chart-responsive-xl {
    height: 600px !important;
    min-height: 550px !important;
}

/* Chart Text Responsive Utilities */
.chart-text-xs {
    font-size: 0.7rem !important;
}

.chart-text-sm {
    font-size: 0.8rem !important;
}

.chart-text-md {
    font-size: 0.9rem !important;
}

.chart-text-lg {
    font-size: 1rem !important;
}

/* Chart Padding Responsive Utilities */
.chart-padding-xs {
    padding: 0.25rem !important;
}

.chart-padding-sm {
    padding: 0.5rem !important;
}

.chart-padding-md {
    padding: 0.75rem !important;
}

.chart-padding-lg {
    padding: 1rem !important;
}

/* Chart Margin Responsive Utilities */
.chart-margin-auto {
    margin-left: auto !important;
    margin-right: auto !important;
}

.chart-full-width {
    width: 100% !important;
    max-width: 100% !important;
}

/* Chart Container Flex Utilities */
.chart-flex-column {
    display: flex !important;
    flex-direction: column !important;
}

.chart-flex-center {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

/* Chart Animation Utilities */
.chart-fade-in {
    animation: fadeIn 0.5s ease-in-out;
}

/* Real-time Update Animation */
.stats-card.updated {
    animation: cardUpdate 1s ease-in-out;
    transform: scale(1.02);
}

@keyframes cardUpdate {
    0% {
        transform: scale(1);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    50% {
        transform: scale(1.02);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.chart-slide-up {
    animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* Dark Mode Support (if needed) */
@media (prefers-color-scheme: dark) {
    .stats-card {
        background-color: #2d3748;
        color: #e2e8f0;
    }

    .chart-loading {
        background: rgba(45, 55, 72, 0.9);
        color: #e2e8f0;
    }

    .chart-container-fullscreen {
        background: #1a1a1a;
    }

    .chart-fullscreen-card {
        background: #1a1a1a;
        border-color: #333;
    }

    .chart-header-clean {
        background: #1a1a1a !important;
        border-bottom-color: #333 !important;
        color: #ffffff;
    }
}

/* Print Styles */
@media print {
    .btn, .offcanvas, .chart-loading {
        display: none !important;
    }

    .chart-container {
        height: 300px;
    }

    .card {
        box-shadow: none !important;
        border: 1px solid #dee2e6 !important;
    }
}

/* Accessibility Improvements */
@media (prefers-reduced-motion: reduce) {
    .stats-card {
        transition: none;
    }

    .stats-card:hover {
        transform: none;
    }
}

/* Status Indicator Styles */
#connection-status {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    transition: all 0.3s ease;
}

#connection-status i {
    font-size: 0.6rem;
}

#last-updated {
    font-size: 0.75rem;
    color: #6c757d;
}

/* Notification Styles */
#notification-container .alert {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    border: none;
    animation: slideInRight 0.3s ease-out;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Responsive adjustments for status */
@media (max-width: 768px) {
    #connection-status {
        font-size: 0.65rem;
        padding: 0.2rem 0.4rem;
    }

    #last-updated {
        font-size: 0.65rem;
    }

    #notification-container {
        right: 10px;
        left: 10px;
    }

    #notification-container .alert {
        min-width: auto;
    }
}

/* Focus Styles for Better Accessibility */
.btn:focus,
.form-select:focus {
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

/* Loading Animation */
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.chart-loading {
    animation: pulse 1.5s ease-in-out infinite;
}

/* Chart Header Responsive Improvements */
@media (max-width: 576px) {
    .chart-header-clean .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 0.75rem;
    }

    .chart-header-clean h5 {
        font-size: 1rem;
        margin-bottom: 0.5rem !important;
    }

    .chart-header-clean .btn-group-sm {
        width: 100%;
    }

    .chart-header-clean .form-select-sm {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }
}

/* Chart Button Controls Responsive */
@media (max-width: 480px) {
    .btn-group-sm .btn {
        font-size: 0.7rem;
        padding: 0.2rem 0.4rem;
        border-radius: 0.25rem;
    }

    .chart-header-clean .d-flex .gap-2 {
        gap: 0.5rem !important;
    }
}

/* Touch Optimization for Chart Interaction */
@media (hover: none) and (pointer: coarse) {
    .chart-container-fullscreen {
        touch-action: pan-x pan-y;
    }

    .btn {
        min-height: 44px; /* iOS recommended touch target */
    }

    .form-select {
        min-height: 44px;
    }
}

/* High DPI Display Optimization */
@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
    .chart-container canvas {
        image-rendering: -webkit-optimize-contrast;
        image-rendering: crisp-edges;
    }
}

/* Print Styles for Chart */
@media print {
    .chart-container-fullscreen {
        height: 400px !important;
        width: 100% !important;
        margin: 0 !important;
        page-break-inside: avoid;
    }

    .chart-fullscreen-card {
        width: 100% !important;
        margin: 0 !important;
        box-shadow: none !important;
    }

    .chart-header-clean {
        background: #ffffff !important;
        border-bottom: 1px solid #000 !important;
    }
}

/* Dark Mode Support (if implemented) */
@media (prefers-color-scheme: dark) {
    .chart-container-fullscreen {
        background: #1a1a1a;
    }

    .chart-fullscreen-card {
        background: #1a1a1a;
        border-color: #333;
    }

    .chart-header-clean {
        background: #1a1a1a !important;
        border-bottom-color: #333 !important;
        color: #ffffff;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let paymentChart;
let studentTeacherChart;
let assessmentChart;
let currentChartType = 'monthly';
let currentStudentTeacherType = 'current';

// Function to update connection status
function updateConnectionStatus(status) {
    const statusElement = $('#connection-status');
    const statusIcon = statusElement.find('i');

    statusElement.removeClass('bg-success bg-warning bg-danger');

    switch(status) {
        case 'connected':
            statusElement.addClass('bg-success');
            statusElement.html('<i class="fas fa-circle me-1"></i>Live');
            break;
        case 'loading':
            statusElement.addClass('bg-warning');
            statusElement.html('<i class="fas fa-spinner fa-spin me-1"></i>Updating...');
            break;
        case 'error':
            statusElement.addClass('bg-danger');
            statusElement.html('<i class="fas fa-exclamation-circle me-1"></i>Error');
            break;
    }
}

// Function to update last updated time
function updateLastUpdatedTime(timestamp) {
    if (timestamp) {
        const date = new Date(timestamp);
        const timeString = date.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        $('#last-updated').text('Last updated: ' + timeString);
    }
}

// Function to show notifications
function showNotification(message, type = 'info') {
    // Create notification container if it doesn't exist
    if ($('#notification-container').length === 0) {
        $('body').append('<div id="notification-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>');
    }

    const alertClass = type === 'warning' ? 'alert-warning' :
                      type === 'error' ? 'alert-danger' :
                      type === 'success' ? 'alert-success' : 'alert-info';

    const notification = $(`
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert" style="min-width: 300px; margin-bottom: 10px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);

    $('#notification-container').append(notification);

    // Auto remove after 5 seconds
    setTimeout(function() {
        notification.alert('close');
    }, 5000);
}

// Global variables for auto-update control
let autoUpdateInterval;
let isAutoUpdateEnabled = true;

// Initialize when document is ready
$(document).ready(function() {
    loadChart('monthly');
    loadStudentTeacherChart('current');
    loadAssessmentChart();

    // Load real-time payment data
    loadPaymentData();

    // Start auto refresh payment data every 30 seconds
    startAutoUpdate();

    // Responsive chart resize handler
    let resizeTimeout;
    $(window).on('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            if (paymentChart) {
                paymentChart.resize();
            }
            if (studentTeacherChart) {
                studentTeacherChart.resize();
            }
            if (assessmentChart) {
                assessmentChart.resize();
            }
        }, 250);
    });
});

// Function to load real-time payment data
function loadPaymentData() {
    // Add loading animation to refresh button
    const refreshBtn = $('#refresh-btn');
    const refreshIcon = refreshBtn.find('i');
    refreshBtn.prop('disabled', true);
    refreshIcon.addClass('fa-spin');

    $.ajax({
        url: '/api/dashboard/payment-summary',
        method: 'GET',
        success: function(response) {
            if (response.success) {
                updatePaymentCards(response.data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading payment data:', error);
        },
        complete: function() {
            // Remove loading animation from refresh button
            refreshBtn.prop('disabled', false);
            refreshIcon.removeClass('fa-spin');
        }
    });
}

// Function to update payment cards with new data
function updatePaymentCards(data) {
    // Update pembayaran bulan ini
    const totalBulanIni = data.total_bulan_ini || 0;
    const formattedTotal = new Intl.NumberFormat('id-ID').format(totalBulanIni);
    const shortTotal = totalBulanIni >= 1000000
        ? (totalBulanIni / 1000000).toFixed(1) + 'M'
        : Math.round(totalBulanIni / 1000) + 'K';

    // Find payment cards by their content
    $('.stats-card').each(function() {
        const label = $(this).find('.stats-label').text().trim();

        if (label === 'PEMBAYARAN BULAN INI') {
            // Check if there are responsive elements
            const responsiveElement = $(this).find('.stats-value .d-none.d-sm-inline');
            const mobileElement = $(this).find('.stats-value .d-sm-none');

            if (responsiveElement.length > 0) {
                responsiveElement.text('Rp ' + formattedTotal);
                mobileElement.text(shortTotal);
            } else {
                $(this).find('.stats-value').text('Rp ' + formattedTotal);
            }
        } else if (label === 'PEMBAYARAN PENDING') {
            $(this).find('.stats-value').text(data.pembayaran_pending || 0);
        } else if (label === 'PEMBAYARAN TERLAMBAT') {
            $(this).find('.stats-value').text(data.pembayaran_overdue || 0);
        }
    });

    // Add animation effect to updated cards only
    $('.stats-card').not('.opacity-50').addClass('updated');
    setTimeout(function() {
        $('.stats-card').removeClass('updated');
    }, 1000);
}

// Function to start auto-update
function startAutoUpdate() {
    if (autoUpdateInterval) {
        clearInterval(autoUpdateInterval);
    }
    autoUpdateInterval = setInterval(loadPaymentData, 30000); // 30 seconds
    isAutoUpdateEnabled = true;
    updateAutoUpdateButton();
}

// Function to stop auto-update
function stopAutoUpdate() {
    if (autoUpdateInterval) {
        clearInterval(autoUpdateInterval);
        autoUpdateInterval = null;
    }
    isAutoUpdateEnabled = false;
    updateAutoUpdateButton();
}

// Function to toggle auto-update
function toggleAutoUpdate() {
    if (isAutoUpdateEnabled) {
        stopAutoUpdate();
        showNotification('Auto-update paused', 'info');
    } else {
        startAutoUpdate();
        showNotification('Auto-update resumed', 'success');
    }
}

// Function to update auto-update button appearance
function updateAutoUpdateButton() {
    const btn = $('#auto-update-btn');
    const icon = btn.find('i');

    if (isAutoUpdateEnabled) {
        btn.removeClass('btn-outline-success').addClass('btn-outline-secondary');
        icon.removeClass('fa-play').addClass('fa-pause');
        btn.attr('title', 'Pause Auto Update');
    } else {
        btn.removeClass('btn-outline-secondary').addClass('btn-outline-success');
        icon.removeClass('fa-pause').addClass('fa-play');
        btn.attr('title', 'Resume Auto Update');
    }
}

    // Orientation change handler
    $(window).on('orientationchange', function() {
        setTimeout(function() {
            if (paymentChart) {
                paymentChart.resize();
            }
            if (studentTeacherChart) {
                studentTeacherChart.resize();
            }
            if (assessmentChart) {
                assessmentChart.resize();
            }
        }, 500);
    });

function loadChart(type) {
    currentChartType = type;

    // Update button states
    $('.btn-group button').removeClass('btn-primary').addClass('btn-outline-primary');
    if (type === 'monthly') {
        $('#monthlyBtn').removeClass('btn-outline-primary').addClass('btn-primary');
    } else {
        $('#yearlyBtn').removeClass('btn-outline-primary').addClass('btn-primary');
    }

    $('#chartLoading').show();

    // API call to get payment statistics
    $.ajax({
        url: '/api/dashboard/payment-statistics',
        method: 'GET',
        data: {
            type: type,
            year: new Date().getFullYear()
        },
        timeout: 10000,
        success: function(response) {
            if (response.success) {
                updateChart(response);
                $('#chartLoading').hide();
            } else {
                console.error('API returned error:', response.message);
                $('#chartLoading').hide();
                showNotification('Gagal memuat data statistik pembayaran', 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading payment statistics:', error);
            $('#chartLoading').hide();
            showNotification('Gagal memuat data statistik pembayaran', 'error');
        }
    });
}

function loadStudentTeacherChart(type) {
    currentStudentTeacherType = type;

    // Update button states
    $('.btn-group button[id*="Semester"]').removeClass('btn-success').addClass('btn-outline-success');
    if (type === 'current') {
        $('#currentSemesterBtn').removeClass('btn-outline-success').addClass('btn-success');
    } else {
        $('#allSemesterBtn').removeClass('btn-outline-success').addClass('btn-success');
    }

    $('#studentTeacherLoading').show();

    // API call to get student-teacher statistics
    $.ajax({
        url: '/api/dashboard/student-teacher-statistics',
        method: 'GET',
        data: { type: type },
        timeout: 10000,
        success: function(response) {
            if (response.success) {
                updateStudentTeacherChart(response);
                $('#studentTeacherLoading').hide();
            } else {
                console.error('API returned error:', response.message);
                $('#studentTeacherLoading').hide();
                showNotification('Gagal memuat data siswa dan guru', 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading student-teacher data:', error);
            $('#studentTeacherLoading').hide();
            showNotification('Gagal memuat data siswa dan guru', 'error');
        }
    });
}

function updateStudentTeacherChart(data) {
    const ctx = document.getElementById('studentTeacherChart').getContext('2d');

    // Destroy existing chart
    if (studentTeacherChart) {
        studentTeacherChart.destroy();
    }

    // Responsive settings
    const isMobile = window.innerWidth < 576;
    const isTablet = window.innerWidth >= 576 && window.innerWidth < 992;

    studentTeacherChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [
                {
                    label: 'Siswa',
                    data: data.siswa,
                    backgroundColor: '#3b82f6',
                    borderColor: '#1d4ed8',
                    borderWidth: 1,
                    borderRadius: 4,
                    borderSkipped: false,
                },
                {
                    label: 'Guru',
                    data: data.guru,
                    backgroundColor: '#10b981',
                    borderColor: '#059669',
                    borderWidth: 1,
                    borderRadius: 4,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            resizeDelay: 200,
            layout: {
                padding: {
                    top: isMobile ? 10 : 20,
                    right: isMobile ? 10 : 20,
                    bottom: isMobile ? 10 : 20,
                    left: isMobile ? 10 : 20
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            size: isMobile ? 10 : 12
                        },
                        usePointStyle: true,
                        padding: isMobile ? 15 : 20
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#3b82f6',
                    borderWidth: 1,
                    cornerRadius: 8,
                    titleFont: {
                        size: isMobile ? 12 : 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: isMobile ? 11 : 13
                    },
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            const value = context.raw;
                            const label = context.dataset.label;
                            return label + ': ' + value + ' orang';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: isMobile ? 10 : 12
                        },
                        maxRotation: isMobile ? 45 : 0,
                        minRotation: isMobile ? 45 : 0,
                        color: '#6b7280',
                        padding: isMobile ? 5 : 10
                    },
                    border: {
                        display: true,
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        lineWidth: 1
                    },
                    ticks: {
                        font: {
                            size: isMobile ? 10 : 12
                        },
                        color: '#6b7280',
                        padding: isMobile ? 5 : 10,
                        maxTicksLimit: isMobile ? 5 : 8,
                        stepSize: 1,
                        callback: function(value) {
                            return value + ' orang';
                        }
                    },
                    border: {
                        display: true,
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                }
            },
            animation: {
                duration: isMobile ? 1000 : 1500,
                easing: 'easeInOutQuart'
            }
        }
    });
}

function loadAssessmentChart() {
    $('#assessmentLoading').show();

    // API call to get assessment statistics
    $.ajax({
        url: '/api/dashboard/assessment-statistics',
        method: 'GET',
        timeout: 10000,
        success: function(response) {
            if (response.success) {
                updateAssessmentChart(response);
                $('#assessmentLoading').hide();
            } else {
                console.error('API returned error:', response.message);
                $('#assessmentLoading').hide();
                showNotification('Gagal memuat data penilaian', 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading assessment data:', error);
            $('#assessmentLoading').hide();
            showNotification('Gagal memuat data penilaian', 'error');
        }
    });
}

function updateAssessmentChart(data) {
    const ctx = document.getElementById('assessmentChart').getContext('2d');

    // Destroy existing chart
    if (assessmentChart) {
        assessmentChart.destroy();
    }

    // Responsive settings
    const isMobile = window.innerWidth < 576;

    // Color palette for grades
    const colors = [
        '#ef4444', // A - Red
        '#f97316', // B - Orange
        '#eab308', // C - Yellow
        '#22c55e', // D - Green
        '#3b82f6'  // E - Blue
    ];

    assessmentChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: data.labels,
            datasets: [{
                data: data.data,
                backgroundColor: colors.slice(0, data.labels.length),
                borderColor: '#ffffff',
                borderWidth: 2,
                hoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: isMobile ? 5 : 10,
                    right: isMobile ? 5 : 10,
                    bottom: isMobile ? 5 : 10,
                    left: isMobile ? 5 : 10
                }
            },
            plugins: {
                legend: {
                    position: isMobile ? 'bottom' : 'right',
                    labels: {
                        font: {
                            size: isMobile ? 9 : 11
                        },
                        padding: isMobile ? 8 : 12,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.raw / total) * 100).toFixed(1);
                            return `Grade ${context.label}: ${context.raw} (${percentage}%)`;
                        }
                    }
                }
            },
            animation: {
                duration: isMobile ? 1000 : 1500,
                easing: 'easeInOutQuart'
            }
        }
    });
}

function updateChart(data) {
    const ctx = document.getElementById('paymentChart').getContext('2d');

    // Destroy existing chart
    if (paymentChart) {
        paymentChart.destroy();
    }

    // Responsive settings
    const isMobile = window.innerWidth < 576;
    const isTablet = window.innerWidth >= 576 && window.innerWidth < 992;

    paymentChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Pembayaran (Rupiah)',
                data: data.data,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true,
                borderWidth: isMobile ? 2 : 3,
                pointRadius: isMobile ? 3 : 4,
                pointHoverRadius: isMobile ? 6 : 8,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            resizeDelay: 200,
            layout: {
                padding: {
                    top: isMobile ? 10 : 20,
                    right: isMobile ? 10 : 20,
                    bottom: isMobile ? 10 : 20,
                    left: isMobile ? 10 : 20
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: !isMobile,
                    position: 'top',
                    labels: {
                        font: {
                            size: isMobile ? 10 : 12
                        },
                        usePointStyle: true,
                        padding: isMobile ? 15 : 20
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#3b82f6',
                    borderWidth: 1,
                    cornerRadius: 8,
                    titleFont: {
                        size: isMobile ? 12 : 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: isMobile ? 11 : 13
                    },
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            const value = context.raw;
                            return 'Pembayaran: Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: !isMobile,
                        color: 'rgba(0, 0, 0, 0.05)',
                        lineWidth: 1
                    },
                    ticks: {
                        font: {
                            size: isMobile ? 10 : 12
                        },
                        maxRotation: isMobile ? 45 : 0,
                        minRotation: isMobile ? 45 : 0,
                        color: '#6b7280',
                        padding: isMobile ? 5 : 10,
                        maxTicksLimit: isMobile ? 6 : 12
                    },
                    border: {
                        display: true,
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        lineWidth: 1
                    },
                    ticks: {
                        font: {
                            size: isMobile ? 10 : 12
                        },
                        color: '#6b7280',
                        padding: isMobile ? 5 : 10,
                        maxTicksLimit: isMobile ? 5 : 8,
                        callback: function(value) {
                            return isMobile
                                ? 'Rp ' + (value / 1000) + 'K'
                                : 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    border: {
                        display: true,
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                }
            },
            elements: {
                point: {
                    hoverBackgroundColor: '#3b82f6',
                    hoverBorderColor: '#ffffff'
                }
            },
            animation: {
                duration: isMobile ? 1000 : 1500,
                easing: 'easeInOutQuart'
            }
        }
    });
}

// Function to load real-time payment data
function loadPaymentData() {
    // Update status to loading
    updateConnectionStatus('loading');

    $.ajax({
        url: '/api/dashboard/payment-summary',
        method: 'GET',
        timeout: 10000, // 10 second timeout
        success: function(response) {
            if (response.success) {
                updatePaymentCards(response.data);
                updateConnectionStatus('connected');
                updateLastUpdatedTime(response.data.last_updated);
            } else {
                updateConnectionStatus('error');
                console.error('API returned error:', response.message);
            }
        },
        error: function(xhr, status, error) {
            updateConnectionStatus('error');
            console.error('Error loading payment data:', error);

            // Show user-friendly error message
            if (status === 'timeout') {
                showNotification('Connection timeout. Please check your internet connection.', 'warning');
            } else {
                showNotification('Failed to update payment data. Retrying...', 'warning');
            }
        }
    });
}

// Enhanced resize handler
let resizeTimeout;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(function() {
        const newIsMobile = window.innerWidth < 576;

        // Update Payment Chart
        if (paymentChart) {
            // Update chart options for new screen size
            paymentChart.options.layout.padding = {
                top: newIsMobile ? 10 : 20,
                right: newIsMobile ? 10 : 20,
                bottom: newIsMobile ? 10 : 20,
                left: newIsMobile ? 10 : 20
            };

            paymentChart.options.plugins.legend.display = !newIsMobile;
            paymentChart.options.plugins.legend.labels.font.size = newIsMobile ? 10 : 12;

            // Update dataset styling
            paymentChart.data.datasets[0].borderWidth = newIsMobile ? 2 : 3;
            paymentChart.data.datasets[0].pointRadius = newIsMobile ? 3 : 4;
            paymentChart.data.datasets[0].pointHoverRadius = newIsMobile ? 6 : 8;

            // Update scales font sizes
            paymentChart.options.scales.x.ticks.font.size = newIsMobile ? 10 : 12;
            paymentChart.options.scales.y.ticks.font.size = newIsMobile ? 10 : 12;

            paymentChart.resize();
            paymentChart.update('none');
        }

        // Update Student Teacher Chart
        if (studentTeacherChart) {
            studentTeacherChart.options.layout.padding = {
                top: newIsMobile ? 10 : 20,
                right: newIsMobile ? 10 : 20,
                bottom: newIsMobile ? 10 : 20,
                left: newIsMobile ? 10 : 20
            };

            studentTeacherChart.options.plugins.legend.labels.font.size = newIsMobile ? 10 : 12;
            studentTeacherChart.options.scales.x.ticks.font.size = newIsMobile ? 10 : 12;
            studentTeacherChart.options.scales.y.ticks.font.size = newIsMobile ? 10 : 12;

            studentTeacherChart.resize();
            studentTeacherChart.update('none');
        }

        // Update Assessment Chart
        if (assessmentChart) {
            assessmentChart.options.layout.padding = {
                top: newIsMobile ? 5 : 10,
                right: newIsMobile ? 5 : 10,
                bottom: newIsMobile ? 5 : 10,
                left: newIsMobile ? 5 : 10
            };

            assessmentChart.options.plugins.legend.position = newIsMobile ? 'bottom' : 'right';
            assessmentChart.options.plugins.legend.labels.font.size = newIsMobile ? 9 : 11;
            assessmentChart.options.plugins.legend.labels.padding = newIsMobile ? 8 : 12;

            assessmentChart.resize();
            assessmentChart.update('none');
        }
    }, 250);
});
</script>
@endpush
