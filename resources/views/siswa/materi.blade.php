@extends('layouts.siswa')

@section('title', 'Materi Pembelajaran')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h4 class="mb-0">
                        <i class="fas fa-book me-2"></i>
                        Materi Pembelajaran
                    </h4>
                    <p class="text-muted mb-0">Kelas {{ $siswa->kelas->nama_kelas ?? 'Belum ditentukan' }}</p>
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

    @if($materi->count() > 0)
        <div class="row">
            @foreach($materi as $item)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <h6 class="card-title text-primary mb-1">{{ $item->judul_materi }}</h6>
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-book-open me-1"></i>
                                        {{ $item->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-user me-1"></i>
                                        {{ $item->guru->nama_lengkap ?? 'Guru' }}
                                    </p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">
                                        {{ $item->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>

                            @if($item->deskripsi)
                                <p class="card-text text-muted small mb-3">{{ Str::limit($item->deskripsi, 100) }}</p>
                            @endif

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted small">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $item->created_at->diffForHumans() }}
                                </div>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('siswa.materi.show', $item->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>
                                        Lihat
                                    </a>
                                    @if($item->file_path)
                                        <a href="{{ route('siswa.materi.download', $item->id) }}" 
                                           class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-download me-1"></i>
                                            Download
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $materi->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum Ada Materi</h5>
                        <p class="text-muted">Materi pembelajaran untuk kelas Anda belum tersedia.</p>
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

.btn-outline-success {
    border-color: #28a745;
    color: #28a745;
}

.btn-outline-success:hover {
    background-color: #28a745;
    border-color: #28a745;
    color: white;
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

.badge.bg-light {
    background-color: #f8f9fa !important;
    border: 1px solid #dee2e6;
}
</style>
@endsection