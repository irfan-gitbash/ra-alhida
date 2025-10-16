@extends('layouts.siswa')

@section('title', 'Detail Tagihan')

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
                                <i class="fas fa-file-invoice me-2"></i>
                                Detail Tagihan
                            </h4>
                            <p class="text-muted mb-0">{{ $tagihan->jenis_pembayaran }}</p>
                        </div>
                        <div>
                            <a href="{{ route('siswa.tagihan') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informasi Tagihan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Jenis Pembayaran</label>
                                <p class="fw-bold">{{ $tagihan->jenis_pembayaran }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Jumlah</label>
                                <p class="fw-bold text-primary fs-5">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Tanggal Jatuh Tempo</label>
                                <p class="fw-bold {{ $tagihan->status == 'overdue' ? 'text-danger' : '' }}">
                                    {{ $tagihan->tanggal_jatuh_tempo->format('d F Y') }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Status</label>
                                <p class="fw-bold">
                                    <span class="badge {{ $tagihan->status == 'paid' ? 'bg-success' : ($tagihan->status == 'overdue' ? 'bg-danger' : 'bg-warning') }} fs-6">
                                        {{ $tagihan->status_label }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        @if($tagihan->tanggal_pembayaran)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Tanggal Pembayaran</label>
                                <p class="fw-bold text-success">{{ $tagihan->tanggal_pembayaran->format('d F Y') }}</p>
                            </div>
                        </div>
                        @endif
                        @if($tagihan->metode_pembayaran)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Metode Pembayaran</label>
                                <p class="fw-bold">{{ ucfirst($tagihan->metode_pembayaran) }}</p>
                            </div>
                        </div>
                        @endif
                        @if($tagihan->keterangan)
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label text-muted">Keterangan</label>
                                <p class="fw-bold">{{ $tagihan->keterangan }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($tagihan->bukti_pembayaran)
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>
                        Bukti Pembayaran
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <img src="{{ asset('storage/' . $tagihan->bukti_pembayaran) }}" 
                             alt="Bukti Pembayaran" 
                             class="img-fluid rounded shadow-sm"
                             style="max-height: 400px;">
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0">
                        <i class="fas fa-user me-2"></i>
                        Data Siswa
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">Nama Lengkap</label>
                        <p class="fw-bold">{{ $siswa->nama_lengkap }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">NISN</label>
                        <p class="fw-bold">{{ $siswa->nisn }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Kelas</label>
                        <p class="fw-bold">{{ $siswa->kelas->nama_kelas ?? 'Belum ditentukan' }}</p>
                    </div>
                </div>
            </div>

            @if($tagihan->status != 'paid')
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>
                        Pembayaran Tagihan
                    </h6>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('siswa.tagihan.bayar', $tagihan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-control" required>
                                <option value="">Pilih Metode</option>
                                <option value="cash">Tunai</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>
                            <small class="text-muted">
                                - Tunai: Bayar ke kasir sekolah dan unggah foto bukti jika ada.<br>
                                - Transfer: Lakukan transfer ke rekening sekolah, kemudian unggah bukti transfer.<br>
                                - QRIS: Scan QRIS sekolah dan unggah tangkapan layar bukti transaksi.
                            </small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bukti Pembayaran (Opsional)</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Bayar via BCA a/n ...."></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i> Bayar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.text-primary {
    color: #667eea !important;
}

.badge.bg-warning {
    background-color: #ffc107 !important;
    color: #212529 !important;
}

.alert-info {
    background-color: #e7f3ff;
    border-color: #b3d7ff;
    color: #0c5460;
}
</style>
@endsection