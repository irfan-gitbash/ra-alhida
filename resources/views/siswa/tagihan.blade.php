@extends('layouts.siswa')

@section('title', 'Tagihan')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h4 class="mb-0">
                        <i class="fas fa-money-bill me-2"></i>
                        Tagihan Pembayaran
                    </h4>
                    <p class="text-muted mb-0">Daftar tagihan untuk {{ $siswa->nama_lengkap }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($tagihan->count() > 0)
        <div class="row">
            @foreach($tagihan as $item)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <h6 class="card-title mb-1">{{ $item->jenis_pembayaran }}</h6>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-calendar me-1"></i>
                                        Periode: {{ $item->periode }}
                                    </p>
                                </div>
                                <div class="text-end">
                                    <span class="badge {{ $item->status == 'paid' ? 'bg-success' : ($item->status == 'overdue' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ $item->status_label }}
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Jumlah:</span>
                                    <span class="fw-bold text-primary">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Jatuh Tempo:</span>
                                    <span class="fw-bold {{ $item->status == 'overdue' ? 'text-danger' : '' }}">
                                        {{ $item->tanggal_jatuh_tempo->format('d M Y') }}
                                    </span>
                                </div>
                            </div>

                            @if($item->tanggal_pembayaran)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Dibayar:</span>
                                        <span class="fw-bold text-success">
                                            {{ $item->tanggal_pembayaran->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            @endif

                            @if($item->keterangan)
                                <div class="mb-3">
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-info-circle me-1"></i>
                                        {{ $item->keterangan }}
                                    </p>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted small">
                                    @if($item->metode_pembayaran)
                                        <i class="fas fa-credit-card me-1"></i>
                                        {{ ucfirst($item->metode_pembayaran) }}
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('siswa.tagihan.detail', $item->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>
                                        Detail
                                    </a>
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
                    {{ $tagihan->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-money-bill fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum Ada Tagihan</h5>
                        <p class="text-muted">Tidak ada tagihan pembayaran untuk Anda saat ini.</p>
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

.badge.bg-warning {
    background-color: #ffc107 !important;
    color: #212529 !important;
}
</style>
@endsection