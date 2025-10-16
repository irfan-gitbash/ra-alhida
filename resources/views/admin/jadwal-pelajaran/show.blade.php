@extends('layouts.app')

@section('title', 'Detail Jadwal Pelajaran')

@push('meta')
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
@endpush

@section('content')
<div class="container-fluid px-2 px-md-3">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <!-- Header Card - Enhanced Responsive -->
                <div class="card-header bg-primary text-white">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <h3 class="card-title mb-2 mb-md-0 h5 h-md-4">
                            <i class="fas fa-eye me-2"></i>
                            <span class="d-none d-sm-inline">Detail </span>Jadwal Pelajaran
                        </h3>
                        <div class="card-tools d-flex flex-column flex-sm-row gap-2 w-100 w-sm-auto">
                            <a href="{{ route('admin.jadwal-pelajaran.index') }}" class="btn btn-light btn-sm flex-fill flex-sm-grow-0">
                                <i class="fas fa-arrow-left me-1"></i> 
                                <span class="d-inline d-sm-none d-md-inline">Kembali</span>
                            </a>
                            <a href="{{ route('admin.jadwal-pelajaran.edit', $jadwalPelajaran->id) }}" class="btn btn-warning btn-sm flex-fill flex-sm-grow-0">
                                <i class="fas fa-edit me-1"></i> 
                                <span class="d-inline d-sm-none d-md-inline">Edit</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body p-2 p-md-3">
                    <div class="row g-3 g-lg-4">
                        <!-- Informasi Jadwal - Enhanced Responsive -->
                        <div class="col-12 col-xl-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-header bg-transparent border-0 pb-2">
                                    <h6 class="mb-0 text-primary fw-bold">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Informasi Jadwal
                                    </h6>
                                </div>
                                <div class="card-body pt-0">
                                    <!-- Mobile: Stacked Layout, Desktop: Table Layout -->
                                    <div class="d-block d-lg-none">
                                        <!-- Mobile Stacked Layout -->
                                        <div class="row g-2">
                                            <div class="col-12">
                                                <div class="border-bottom pb-2 mb-2">
                                                    <div class="row align-items-center">
                                                        <div class="col-4 col-sm-3">
                                                            <small class="text-muted fw-medium">Guru:</small>
                                                        </div>
                                                        <div class="col-8 col-sm-9">
                                                            <span class="fw-medium">{{ $jadwalPelajaran->guru->nama_lengkap }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="border-bottom pb-2 mb-2">
                                                    <div class="row align-items-center">
                                                        <div class="col-4 col-sm-3">
                                                            <small class="text-muted fw-medium">Kelas:</small>
                                                        </div>
                                                        <div class="col-8 col-sm-9">
                                                            <span class="fw-medium">{{ $jadwalPelajaran->kelas->nama_kelas }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="border-bottom pb-2 mb-2">
                                                    <div class="row align-items-center">
                                                        <div class="col-4 col-sm-3">
                                                            <small class="text-muted fw-medium">Mapel:</small>
                                                        </div>
                                                        <div class="col-8 col-sm-9">
                                                            <span class="fw-medium">{{ $jadwalPelajaran->mataPelajaran->nama_mapel }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="border-bottom pb-2 mb-2">
                                                    <div class="row align-items-center">
                                                        <div class="col-4 col-sm-3">
                                                            <small class="text-muted fw-medium">Waktu:</small>
                                                        </div>
                                                        <div class="col-8 col-sm-9">
                                                            <span class="fw-medium">Jam {{ $jadwalPelajaran->waktuMengajar->jam_ke }}</span>
                                                            <br><small class="text-muted">({{ $jadwalPelajaran->waktuMengajar->waktu }})</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="border-bottom pb-2 mb-2">
                                                    <div class="row align-items-center">
                                                        <div class="col-4 col-sm-3">
                                                            <small class="text-muted fw-medium">Hari:</small>
                                                        </div>
                                                        <div class="col-8 col-sm-9">
                                                            <span class="fw-medium">{{ $jadwalPelajaran->hari_indonesia }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="border-bottom pb-2 mb-2">
                                                    <div class="row align-items-center">
                                                        <div class="col-4 col-sm-3">
                                                            <small class="text-muted fw-medium">Tanggal:</small>
                                                        </div>
                                                        <div class="col-8 col-sm-9">
                                                            <span class="fw-medium">{{ $jadwalPelajaran->tanggal->format('d F Y') }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="border-bottom pb-2 mb-2">
                                                    <div class="row align-items-center">
                                                        <div class="col-4 col-sm-3">
                                                            <small class="text-muted fw-medium">Status:</small>
                                                        </div>
                                                        <div class="col-8 col-sm-9">
                                                            <span class="badge bg-{{ $jadwalPelajaran->status == 'aktif' ? 'success' : 'secondary' }}">
                                                                {{ ucfirst($jadwalPelajaran->status) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if($jadwalPelajaran->keterangan)
                                            <div class="col-12">
                                                <div class="pb-2">
                                                    <div class="row">
                                                        <div class="col-4 col-sm-3">
                                                            <small class="text-muted fw-medium">Keterangan:</small>
                                                        </div>
                                                        <div class="col-8 col-sm-9">
                                                            <span class="fw-medium">{{ $jadwalPelajaran->keterangan }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Desktop Table Layout -->
                                    <div class="d-none d-lg-block">
                                        <div class="table-responsive">
                                            <table class="table table-borderless table-sm">
                                                <tr>
                                                    <td width="35%" class="text-muted fw-medium">Nama Guru:</td>
                                                    <td class="fw-medium">{{ $jadwalPelajaran->guru->nama_lengkap }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-medium">Nama Kelas:</td>
                                                    <td class="fw-medium">{{ $jadwalPelajaran->kelas->nama_kelas }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-medium">Mata Pelajaran:</td>
                                                    <td class="fw-medium">{{ $jadwalPelajaran->mataPelajaran->nama_mapel }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-medium">Waktu Pelajaran:</td>
                                                    <td class="fw-medium">Jam {{ $jadwalPelajaran->waktuMengajar->jam_ke }} <small class="text-muted">({{ $jadwalPelajaran->waktuMengajar->waktu }})</small></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-medium">Hari:</td>
                                                    <td class="fw-medium">{{ $jadwalPelajaran->hari_indonesia }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-medium">Tanggal:</td>
                                                    <td class="fw-medium">{{ $jadwalPelajaran->tanggal->format('d F Y') }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-medium">Bulan:</td>
                                                    <td class="fw-medium">{{ $jadwalPelajaran->bulan_indonesia }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-medium">Tahun:</td>
                                                    <td class="fw-medium">{{ $jadwalPelajaran->tahun }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-medium">Status:</td>
                                                    <td>
                                                        <span class="badge bg-{{ $jadwalPelajaran->status == 'aktif' ? 'success' : 'secondary' }}">
                                                            {{ ucfirst($jadwalPelajaran->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                @if($jadwalPelajaran->keterangan)
                                                <tr>
                                                    <td class="text-muted fw-medium">Keterangan:</td>
                                                    <td class="fw-medium">{{ $jadwalPelajaran->keterangan }}</td>
                                                </tr>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Daftar Siswa - Enhanced Responsive -->
                        <div class="col-12 col-xl-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-header bg-transparent border-0 pb-2">
                                    <h6 class="mb-0 text-primary fw-bold">
                                        <i class="fas fa-users me-2"></i>
                                        Daftar Siswa Kelas {{ $jadwalPelajaran->kelas->nama_kelas }}
                                    </h6>
                                </div>
                                <div class="card-body pt-0">
                                    @if($siswa->count() > 0)
                                        <!-- Mobile: Single Column, Tablet: 2 Columns, Desktop: Depends on screen size -->
                                        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-1 row-cols-xl-2 g-2">
                                            @foreach($siswa as $index => $s)
                                            <div class="col">
                                                <div class="card border-0 bg-white shadow-sm h-100 student-card">
                                                    <div class="card-body p-2 p-sm-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0 me-2">
                                                                <div class="student-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                                                    {{ $index + 1 }}
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1 min-width-0">
                                                                <div class="student-name fw-medium text-truncate" title="{{ $s->nama_lengkap }}">
                                                                    {{ $s->nama_lengkap }}
                                                                </div>
                                                                <div class="d-flex align-items-center mt-1">
                                                                    @if($s->jenis_kelamin)
                                                                        <span class="badge bg-{{ $s->jenis_kelamin == 'L' ? 'info' : 'pink' }} badge-sm me-2">
                                                                            {{ $s->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                                                        </span>
                                                                    @endif
                                                                    <small class="text-muted">Siswa</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        
                                        <!-- Summary Card -->
                                        <div class="mt-3">
                                            <div class="card border-0 bg-primary text-white">
                                                <div class="card-body p-3 text-center">
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        <i class="fas fa-users me-2 fs-5"></i>
                                                        <div>
                                                            <div class="fw-bold">{{ $siswa->count() }}</div>
                                                            <small>Total Siswa</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-info border-0 text-center">
                                            <i class="fas fa-info-circle fs-4 mb-2 d-block"></i>
                                            <strong>Belum ada siswa</strong>
                                            <br><small>Belum ada siswa yang terdaftar di kelas ini.</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Card - Enhanced Responsive -->
                <div class="card-footer bg-light border-0">
                    <div class="row g-2 g-md-3">
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar text-muted me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Dibuat</small>
                                    <small class="fw-medium">{{ $jadwalPelajaran->created_at->format('d M Y, H:i') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center justify-content-md-end">
                                <i class="fas fa-edit text-muted me-2"></i>
                                <div class="text-md-end">
                                    <small class="text-muted d-block">Diperbarui</small>
                                    <small class="fw-medium">{{ $jadwalPelajaran->updated_at->format('d M Y, H:i') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Enhanced Responsive Styles */
    
    /* Base styles */
    .badge-sm {
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
    }
    
    .bg-pink {
        background-color: #e91e63 !important;
    }
    
    .student-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .student-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important;
    }
    
    .min-width-0 {
        min-width: 0;
    }
    
    /* Mobile First - Extra Small devices (portrait phones, less than 576px) */
    @media (max-width: 575.98px) {
        .container-fluid {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        
        .card {
            margin-bottom: 1rem;
        }
        
        .card-header .card-title {
            font-size: 1rem;
            line-height: 1.3;
        }
        
        .card-tools .btn {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
        }
        
        .table td {
            padding: 0.4rem 0.2rem;
            font-size: 0.85rem;
        }
        
        .student-name {
            font-size: 0.9rem;
        }
        
        .badge {
            font-size: 0.65rem;
        }
    }
    
    /* Small devices (landscape phones, 576px and up) */
    @media (min-width: 576px) and (max-width: 767.98px) {
        .card-header .card-title {
            font-size: 1.1rem;
        }
        
        .card-tools .btn {
            font-size: 0.85rem;
        }
    }
    
    /* Medium devices (tablets, 768px and up) */
    @media (min-width: 768px) and (max-width: 991.98px) {
        .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }
    
    /* Large devices (desktops, 992px and up) */
    @media (min-width: 992px) {
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .student-card {
            border: 1px solid rgba(0,0,0,0.05);
        }
    }
    
    /* Extra large devices (large desktops, 1200px and up) */
    @media (min-width: 1200px) {
        .container-fluid {
            max-width: 1400px;
            margin: 0 auto;
        }
    }
    
    /* Text utilities */
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Ensure proper text wrapping */
    .student-name {
        word-break: break-word;
        overflow-wrap: anywhere;
        hyphens: auto;
    }
    
    /* Improve touch targets on mobile */
    @media (max-width: 767.98px) {
        .btn {
            min-height: 44px;
            min-width: 44px;
        }
        
        .card-body {
            padding: 1rem;
        }
    }
    
    /* Print styles */
    @media print {
        .card-tools,
        .btn {
            display: none !important;
        }
        
        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
        }
        
        .bg-primary,
        .bg-light {
            background-color: #fff !important;
            color: #000 !important;
        }
    }
    
    /* Dark mode support (if implemented) */
    @media (prefers-color-scheme: dark) {
        .bg-light {
            background-color: #2d3748 !important;
            color: #e2e8f0 !important;
        }
        
        .card {
            background-color: #1a202c !important;
            color: #e2e8f0 !important;
        }
    }
    
    /* Accessibility improvements */
    .student-card:focus-within {
        outline: 2px solid #007bff;
        outline-offset: 2px;
    }
    
    /* Loading states (if needed) */
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }
    
    /* Animation for smooth transitions */
    .card,
    .btn,
    .badge {
        transition: all 0.2s ease-in-out;
    }
</style>
@endpush
@endsection