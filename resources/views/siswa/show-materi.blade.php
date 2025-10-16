@extends('layouts.siswa')

@section('title', 'Detail Materi Pembelajaran')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">
                                <i class="fas fa-book me-2"></i>
                                {{ $materi->judul_materi }}
                            </h4>
                            <p class="text-muted mb-0">{{ $materi->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}</p>
                        </div>
                        <a href="{{ route('siswa.materi') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Informasi Materi -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-primary mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        Informasi Materi
                    </h5>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Mata Pelajaran:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $materi->mataPelajaran->nama_mapel ?? 'Tidak tersedia' }}
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Guru Pengajar:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $materi->guru->nama_lengkap ?? 'Tidak tersedia' }}
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Tanggal Dibuat:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $materi->tanggal_dibuat->format('d F Y') }}
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Status:</strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-{{ $materi->status == 'aktif' ? 'success' : 'secondary' }}">
                                {{ ucfirst($materi->status) }}
                            </span>
                        </div>
                    </div>

                    @if($materi->deskripsi)
                        <hr>
                        <h6 class="text-primary mb-2">
                            <i class="fas fa-align-left me-2"></i>
                            Deskripsi Materi
                        </h6>
                        <p class="text-muted">{{ $materi->deskripsi }}</p>
                    @endif
                </div>
            </div>

            <!-- Video YouTube (jika ada) -->
            @if($materi->youtube_embed_url)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h5 class="card-title text-primary mb-3">
                            <i class="fab fa-youtube me-2"></i>
                            Video Pembelajaran
                        </h5>
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $materi->youtube_embed_url }}" 
                                    title="Video Pembelajaran" 
                                    allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Gambar (jika ada) -->
            @if($materi->gambar)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h5 class="card-title text-primary mb-3">
                            <i class="fas fa-image me-2"></i>
                            Gambar Materi
                        </h5>
                        <img src="{{ $materi->gambar_url }}" 
                             alt="Gambar Materi" 
                             class="img-fluid rounded">
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- File Download -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title text-primary mb-3">
                        <i class="fas fa-download me-2"></i>
                        File Materi
                    </h5>
                    
                    @if($materi->file_pdf)
                        <div class="d-grid">
                            <a href="{{ route('siswa.materi.download', $materi->id) }}" 
                               class="btn btn-success">
                                <i class="fas fa-file-pdf me-2"></i>
                                Download PDF
                            </a>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle me-1"></i>
                            Klik untuk mengunduh file materi dalam format PDF
                        </small>
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-file-slash fa-2x mb-2"></i>
                            <p class="mb-0">Tidak ada file yang tersedia</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Materi Lainnya -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-primary mb-3">
                        <i class="fas fa-list me-2"></i>
                        Materi Lainnya
                    </h5>
                    
                    @php
                        $materiLain = App\Models\Materi::where('kelas_id', $siswa->kelas_id)
                                        ->where('id', '!=', $materi->id)
                                        ->with(['mataPelajaran'])
                                        ->orderBy('created_at', 'desc')
                                        ->limit(5)
                                        ->get();
                    @endphp
                    
                    @if($materiLain->count() > 0)
                        @foreach($materiLain as $item)
                            <div class="border-bottom pb-2 mb-2">
                                <a href="{{ route('siswa.materi.show', $item->id) }}" 
                                   class="text-decoration-none">
                                    <h6 class="mb-1 text-primary">{{ Str::limit($item->judul_materi, 40) }}</h6>
                                </a>
                                <small class="text-muted">
                                    {{ $item->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }} • 
                                    {{ $item->created_at->format('d M Y') }}
                                </small>
                            </div>
                        @endforeach
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('siswa.materi') }}" class="btn btn-outline-primary btn-sm">
                                Lihat Semua Materi
                            </a>
                        </div>
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-book fa-2x mb-2"></i>
                            <p class="mb-0">Belum ada materi lainnya</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.text-primary {
    color: #667eea !important;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}

.btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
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

.btn-outline-secondary {
    border-color: #6c757d;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
}
</style>
@endsection