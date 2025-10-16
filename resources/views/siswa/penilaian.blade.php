@extends('layouts.siswa')

@section('title', 'Penilaian')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">
                                <i class="fas fa-chart-line me-2"></i>
                                Penilaian
                            </h4>
                            <p class="text-muted mb-0">Hasil penilaian untuk {{ $siswa->nama_lengkap }}</p>
                        </div>
                        <div>
                            <a href="{{ route('siswa.penilaian.cetak') }}" class="btn btn-outline-primary me-2">
                                <i class="fas fa-print me-2"></i>
                                Cetak Semua
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="fas fa-download me-2"></i>
                                    Cetak Semester
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('siswa.penilaian.cetak-semester', ['semester' => 1]) }}">Semester 1</a></li>
                                    <li><a class="dropdown-item" href="{{ route('siswa.penilaian.cetak-semester', ['semester' => 2]) }}">Semester 2</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($penilaian->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Jenis Penilaian</th>
                                        <th>Nilai</th>
                                        <th>Grade</th>
                                        <th>Guru</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($penilaian as $item)
                                        <tr>
                                            <td>
                                                <span class="fw-bold">{{ $item->tanggal_penilaian->format('d M Y') }}</span>
                                            </td>
                                            <td>
                                                <span class="text-primary fw-bold">{{ $item->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $item->jenis_penilaian }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold fs-5 
                                                    @if($item->nilai >= 80) text-success
                                                    @elseif($item->nilai >= 70) text-warning
                                                    @else text-danger
                                                    @endif">
                                                    {{ $item->nilai }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge 
                                                    @if($item->grade == 'A') bg-success
                                                    @elseif($item->grade == 'B') bg-primary
                                                    @elseif($item->grade == 'C') bg-warning
                                                    @else bg-danger
                                                    @endif">
                                                    {{ $item->grade }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $item->guru->nama_lengkap ?? 'Guru' }}</span>
                                            </td>
                                            <td>
                                                @if($item->catatan)
                                                    <span class="text-muted small">{{ Str::limit($item->catatan, 50) }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $penilaian->links() }}
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="icon-circle bg-success text-white mb-3">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h5 class="card-title">{{ $penilaian->where('nilai', '>=', 80)->count() }}</h5>
                        <p class="card-text text-muted">Nilai ≥ 80</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="icon-circle bg-primary text-white mb-3">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h5 class="card-title">{{ number_format($penilaian->avg('nilai'), 1) }}</h5>
                        <p class="card-text text-muted">Rata-rata</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="icon-circle bg-info text-white mb-3">
                            <i class="fas fa-arrow-up"></i>
                        </div>
                        <h5 class="card-title">{{ $penilaian->max('nilai') }}</h5>
                        <p class="card-text text-muted">Nilai Tertinggi</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="icon-circle bg-warning text-white mb-3">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                        <h5 class="card-title">{{ $penilaian->min('nilai') }}</h5>
                        <p class="card-text text-muted">Nilai Terendah</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum Ada Penilaian</h5>
                        <p class="text-muted">Hasil penilaian Anda belum tersedia.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.text-primary {
    color: #667eea !important;
}

.btn-outline-primary {
    border-color: #667eea;
    color: #667eea;
}

.btn-outline-primary:hover {
    background-color: #667eea;
    border-color: #667eea;
    color: white;
}

.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-size: 1.5rem;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.badge.bg-light {
    background-color: #f8f9fa !important;
    border: 1px solid #dee2e6;
}
</style>
@endsection