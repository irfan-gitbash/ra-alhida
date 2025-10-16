@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="container-fluid px-3 px-md-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm welcome-card">
                <div class="card-body p-3 p-md-4">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-8 mb-3 mb-md-0">
                            <h4 class="mb-2 welcome-title">Selamat Datang, {{ $siswa->nama_lengkap }}!</h4>
                            <div class="student-info">
                                <span class="info-item">
                                    <i class="fas fa-graduation-cap me-2"></i>
                                    Kelas {{ $kelas->nama_kelas ?? 'Belum ditentukan' }}
                                </span>
                                <span class="info-divider d-none d-sm-inline">|</span>
                                <span class="info-item d-block d-sm-inline mt-1 mt-sm-0">
                                    NISN: {{ $siswa->nisn }}
                                </span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 text-start text-md-end">
                            <div class="date-info">
                                <i class="fas fa-calendar me-2"></i>
                                {{ date('d F Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm stats-card h-100">
                <div class="card-body text-center p-3">
                    <div class="icon-circle bg-primary text-white mb-3">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h5 class="card-title mb-1">{{ $tagihan_pending }}</h5>
                    <p class="card-text text-muted small">Tagihan Pending</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm stats-card h-100">
                <div class="card-body text-center p-3">
                    <div class="icon-circle bg-danger text-white mb-3">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h5 class="card-title mb-1">{{ $tagihan_overdue }}</h5>
                    <p class="card-text text-muted small">Tagihan Overdue</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm stats-card h-100">
                <div class="card-body text-center p-3">
                    <div class="icon-circle bg-success text-white mb-3">
                        <i class="fas fa-rupiah-sign"></i>
                    </div>
                    <h6 class="card-title mb-1 amount-text">Rp {{ number_format($total_tagihan, 0, ',', '.') }}</h6>
                    <p class="card-text text-muted small">Total Tagihan</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm stats-card h-100">
                <div class="card-body text-center p-3">
                    <div class="icon-circle bg-info text-white mb-3">
                        <i class="fas fa-book"></i>
                    </div>
                    <h5 class="card-title mb-1">{{ $materi_terbaru->count() }}</h5>
                    <p class="card-text text-muted small">Materi Tersedia</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-md-4">
        <!-- Jadwal Hari Ini -->
        <div class="col-12 col-lg-6 mb-4 mb-lg-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 section-title">
                            <i class="fas fa-clock me-2"></i>
                            Jadwal Hari Ini
                        </h6>
                        <small class="text-muted">
                            {{ $hari_ini_formatted ?? ucfirst($hari_ini ?? date('l')) }}, {{ date('d M Y') }}
                        </small>
                    </div>
                </div>
                <div class="card-body p-3 p-md-4">
                    @if($jadwal_hari_ini->count() > 0)
                        <div class="schedule-list">
                            @foreach($jadwal_hari_ini as $jadwal)
                                <div class="schedule-item d-flex justify-content-between align-items-start mb-3 p-3 rounded">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 schedule-subject">{{ $jadwal->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}</h6>
                                        <small class="text-muted schedule-teacher">
                                            <i class="fas fa-user-tie me-1"></i>
                                            {{ $jadwal->guru->nama_lengkap ?? 'Guru' }}
                                        </small>
                                        @if($jadwal->waktuMengajar)
                                            <div class="mt-1">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>
                                                    Jam ke-{{ $jadwal->waktuMengajar->jam_ke }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-end ms-2">
                                        <span class="badge bg-primary schedule-time">
                                            {{ $jadwal->waktuMengajar->waktu ?? 'Waktu belum ditentukan' }}
                                        </span>
                                        @if($jadwal->status)
                                            <div class="mt-1">
                                                <span class="badge bg-{{ $jadwal->status == 'aktif' ? 'success' : 'secondary' }} badge-sm">
                                                    {{ ucfirst($jadwal->status) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-3 text-center">
                            <a href="{{ route('siswa.jadwal') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-calendar me-1"></i>
                                Lihat Jadwal Lengkap
                            </a>
                        </div>
                    @else
                        <div class="text-center text-muted py-4 empty-state">
                            <i class="fas fa-calendar-times fa-3x mb-3 opacity-50"></i>
                            <h6 class="mb-1">Tidak ada jadwal hari ini</h6>
                            <p class="small mb-2">Hari {{ $hari_ini_formatted ?? 'ini' }} tidak ada pelajaran terjadwal</p>
                            <a href="{{ route('siswa.jadwal') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-calendar me-1"></i>
                                Lihat Jadwal Minggu Ini
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Materi Terbaru -->
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 p-3 p-md-4 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 section-title">
                        <i class="fas fa-book-open me-2"></i>
                        Materi Terbaru
                    </h6>
                    <a href="{{ route('siswa.materi') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-arrow-right me-1 d-none d-sm-inline"></i>
                        <span class="d-none d-sm-inline">Lihat Semua</span>
                        <span class="d-sm-none">Semua</span>
                    </a>
                </div>
                <div class="card-body p-3 p-md-4">
                    @if($materi_terbaru->count() > 0)
                        <div class="material-list">
                            @foreach($materi_terbaru as $materi)
                                <div class="material-item d-flex justify-content-between align-items-start mb-3 p-3 rounded">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 material-title">{{ $materi->judul_materi }}</h6>
                                        <small class="text-muted material-info">
                                            <i class="fas fa-book me-1"></i>
                                            {{ $materi->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}
                                            <span class="d-block d-sm-inline">
                                                <span class="d-none d-sm-inline mx-1">|</span>
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $materi->tanggal_dibuat->format('d M Y') }}
                                            </span>
                                        </small>
                                    </div>
                                    <div class="ms-2">
                                        @if($materi->file_pdf)
                                            <a href="{{ route('siswa.materi.download', $materi->id) }}" 
                                               class="btn btn-sm btn-outline-success" title="Download Materi">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-4 empty-state">
                            <i class="fas fa-book fa-3x mb-3 opacity-50"></i>
                            <h6 class="mb-1">Belum ada materi tersedia</h6>
                            <p class="small mb-0">Materi akan muncul di sini ketika guru mengunggahnya</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced responsive styles */
.welcome-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px !important;
}

.welcome-title {
    font-weight: 600;
    font-size: 1.5rem;
}

.student-info .info-item {
    color: rgba(255, 255, 255, 0.9);
}

.info-divider {
    margin: 0 8px;
    color: rgba(255, 255, 255, 0.7);
}

.date-info {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
}

.stats-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-radius: 12px !important;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-size: 20px;
    transition: transform 0.2s ease;
}

.stats-card:hover .icon-circle {
    transform: scale(1.1);
}

.amount-text {
    font-size: 0.9rem;
    font-weight: 600;
}

.section-title {
    font-weight: 600;
    color: #495057;
}

.schedule-item, .material-item {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    transition: all 0.2s ease;
}

.schedule-item:hover, .material-item:hover {
    background-color: #e9ecef;
    border-color: #dee2e6;
}

.schedule-subject, .material-title {
    font-weight: 600;
    color: #495057;
    font-size: 0.95rem;
}

.schedule-teacher, .material-info {
    font-size: 0.8rem;
}

.schedule-time {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.empty-state {
    padding: 2rem 1rem;
}

/* Mobile optimizations */
@media (max-width: 576px) {
    .welcome-title {
        font-size: 1.25rem;
    }
    
    .icon-circle {
        width: 45px;
        height: 45px;
        font-size: 18px;
    }
    
    .stats-card .card-title {
        font-size: 1.1rem;
    }
    
    .amount-text {
        font-size: 0.8rem;
    }
    
    .schedule-item, .material-item {
        padding: 0.75rem !important;
    }
    
    .schedule-subject, .material-title {
        font-size: 0.9rem;
    }
    
    .empty-state {
        padding: 1.5rem 0.5rem;
    }
    
    .empty-state i {
        font-size: 2rem !important;
    }
}

@media (max-width: 768px) {
    .container-fluid {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
}

/* Tablet optimizations */
@media (min-width: 768px) and (max-width: 991px) {
    .stats-card .card-body {
        padding: 1.25rem !important;
    }
    
    .icon-circle {
        width: 55px;
        height: 55px;
        font-size: 22px;
    }
}
</style>
@endsection