@extends('layouts.app')

@section('title', 'Manajemen Pembayaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Tagihan Siswa</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tagihanModal">
                        <i class="fas fa-plus"></i> Tambah Tagihan
                    </button>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Nama Siswa</label>
                                <input type="text" name="nama_siswa" class="form-control" 
                                       value="{{ request('nama_siswa') }}" placeholder="Cari nama siswa...">
                            </div>
                            <div class="col-md-2">
                                <label>Kelas</label>
                                <select name="kelas_id" class="form-control">
                                    <option value="">Semua Kelas</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Bulan</label>
                                <select name="bulan" class="form-control">
                                    <option value="">Semua Bulan</option>
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                    <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Lunas</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Jenis Tagihan</label>
                                <select name="jenis_pembayaran" class="form-control">
                                    <option value="">Semua Jenis</option>
                                    @foreach($jenisTagihan as $jenis)
                                        <option value="{{ $jenis }}" {{ request('jenis_pembayaran') == $jenis ? 'selected' : '' }}>
                                            {{ $jenis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Jenis Tagihan</th>
                                    <th>Periode</th>
                                    <th>Jumlah Tagihan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tagihan as $index => $item)
                                    <tr>
                                        <td>{{ $tagihan->firstItem() + $index }}</td>
                                        <td>{{ $item->siswa->nama_lengkap }}</td>
                                        <td>{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                                        <td>{{ $item->jenis_pembayaran }}</td>
                                        <td>{{ $item->periode }}</td>
                                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                        <td>{!! $item->status_label !!}</td>
                                        <td>
                                            @if($item->status !== 'paid')
                                                <button class="btn btn-sm btn-success" 
                                                        onclick="inputPembayaran({{ $item->id }})">
                                                    <i class="fas fa-money-bill"></i> Input Pembayaran
                                                </button>
                                            @else
                                                <a href="{{ route('admin.pembayaran.cetak-kwitansi', $item->id) }}" 
                                                   class="btn btn-sm btn-info" target="_blank">
                                                    <i class="fas fa-print"></i> Cetak Kwitansi
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data tagihan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $tagihan->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Bill Modal -->
<div class="modal fade" id="tagihanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Tagihan Baru</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="tagihanForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Siswa <span class="text-danger">*</span></label>
                                <select name="siswa_id" class="form-control" required>
                                    <option value="">Pilih Siswa</option>
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama_lengkap }} - {{ $s->kelas->nama_kelas ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Pembayaran <span class="text-danger">*</span></label>
                                <select name="jenis_pembayaran" class="form-control" required>
                                    <option value="">Pilih Jenis</option>
                                    <option value="SPP">SPP</option>
                                    <option value="Uang Gedung">Uang Gedung</option>
                                    <option value="Uang Kegiatan">Uang Kegiatan</option>
                                    <option value="Uang Seragam">Uang Seragam</option>
                                    <option value="Uang Buku">Uang Buku</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jumlah Tagihan <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah" class="form-control" required 
                                       placeholder="Masukkan jumlah tagihan" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Jatuh Tempo</label>
                                <input type="date" name="tanggal_jatuh_tempo" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" 
                                  placeholder="Keterangan tambahan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Tagihan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input Pembayaran</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="paymentForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="tagihan_id" name="tagihan_id">
                    
                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-control" required>
                            <option value="">Pilih Metode</option>
                            <option value="cash">Tunai</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Bukti Pembayaran (Opsional)</label>
                        <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
                    </div>
                    
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Proses Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function inputPembayaran(tagihanId) {
    $('#tagihan_id').val(tagihanId);
    $('#paymentModal').modal('show');
}

// Handle payment form submission
$('#paymentForm').on('submit', function(e) {
    e.preventDefault();
    
    let formData = new FormData(this);
    
    $.ajax({
        url: '{{ route("admin.pembayaran.input-pembayaran") }}',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if(response.success) {
                alert('Pembayaran berhasil diproses!');
                $('#paymentModal').modal('hide');
                location.reload();
            }
        },
        error: function(xhr) {
            alert('Terjadi kesalahan: ' + xhr.responseJSON.message);
        }
    });
});

// Handle bill creation form submission
$('#tagihanForm').on('submit', function(e) {
    e.preventDefault();
    
    // Disable submit button to prevent double submission
    let submitBtn = $(this).find('button[type="submit"]');
    let originalText = submitBtn.text();
    submitBtn.prop('disabled', true).text('Menyimpan...');
    
    let formData = new FormData(this);
    
    $.ajax({
        url: '{{ route("admin.pembayaran.create-tagihan") }}',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if(response.success) {
                // Show success alert with SweetAlert2 or enhanced alert
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message || 'Tagihan berhasil ditambahkan!',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    $('#tagihanModal').modal('hide');
                    location.reload();
                });
                
                // Reset form
                $('#tagihanForm')[0].reset();
            }
        },
        error: function(xhr) {
            let errorMessage = 'Terjadi kesalahan!';
            if(xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            } else if(xhr.responseJSON && xhr.responseJSON.errors) {
                let errors = xhr.responseJSON.errors;
                errorMessage = 'Terjadi kesalahan:\n';
                Object.keys(errors).forEach(key => {
                    errorMessage += '- ' + errors[key][0] + '\n';
                });
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: errorMessage
            });
        },
        complete: function() {
            // Re-enable submit button
            submitBtn.prop('disabled', false).text(originalText);
        }
    });
});
</script>
@endpush