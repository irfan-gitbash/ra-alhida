<div class="row">
    <div class="col-md-6">
        <table class="table table-borderless">
            <tr>
                <td><strong>Judul Materi:</strong></td>
                <td>{{ $materi->judul_materi }}</td>
            </tr>
            <tr>
                <td><strong>Mata Pelajaran:</strong></td>
                <td>{{ $materi->mataPelajaran->nama_mapel ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Guru:</strong></td>
                <td>{{ $materi->guru->nama_lengkap ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Kelas:</strong></td>
                <td>{{ $materi->kelas->nama_kelas ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Dibuat:</strong></td>
                <td>{{ $materi->tanggal_dibuat->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td>
                    <span class="badge bg-{{ $materi->status == 'aktif' ? 'success' : 'secondary' }}">
                        {{ ucfirst($materi->status) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>
    <div class="col-md-6">
        <h6><strong>File Materi:</strong></h6>
        <div class="d-flex flex-column gap-2">
            @if($materi->file_pdf)
                <a href="{{ $materi->file_pdf_url }}" target="_blank" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-file-pdf"></i> Lihat PDF
                </a>
            @endif
            @if($materi->gambar)
                <a href="{{ $materi->gambar_url }}" target="_blank" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-image"></i> Lihat Gambar
                </a>
            @endif
            @if($materi->youtube_url)
                <a href="{{ $materi->youtube_url }}" target="_blank" class="btn btn-outline-danger btn-sm">
                    <i class="fab fa-youtube"></i> Lihat Video YouTube
                </a>
            @endif
        </div>
    </div>
</div>

@if($materi->deskripsi)
<div class="row mt-3">
    <div class="col-12">
        <h6><strong>Deskripsi:</strong></h6>
        <p>{{ $materi->deskripsi }}</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const siswaRows = document.querySelectorAll('.siswa-row');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            siswaRows.forEach(row => {
                if (filter === 'all') {
                    row.style.display = '';
                } else {
                    const status = row.getAttribute('data-status');
                    if (status === filter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    });
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endif

@if($materi->youtube_url && $materi->youtube_embed_url)
<div class="row mt-3">
    <div class="col-12">
        <h6><strong>Video YouTube:</strong></h6>
        <div class="ratio ratio-16x9">
            <iframe src="{{ $materi->youtube_embed_url }}" allowfullscreen></iframe>
        </div>
    </div>
</div>
@endif

@if($materi->siswa->count() > 0)
@php
    $totalSiswa = $materi->siswa->count();
    $sudahBaca = $materi->siswa->where('pivot.status_baca', 'sudah_baca')->count();
    $belumBaca = $totalSiswa - $sudahBaca;
    $persentaseBaca = $totalSiswa > 0 ? round(($sudahBaca / $totalSiswa) * 100, 1) : 0;
@endphp

<div class="row mt-3">
    <div class="col-12">
        <h6><strong>Statistik Pembacaan Materi:</strong></h6>
        <div class="row mb-3">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h4>{{ $totalSiswa }}</h4>
                        <small>Total Siswa</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h4>{{ $sudahBaca }}</h4>
                        <small>Sudah Baca</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h4>{{ $belumBaca }}</h4>
                        <small>Belum Baca</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h4>{{ $persentaseBaca }}%</h4>
                        <small>Persentase Baca</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6><strong>Daftar Siswa yang Ditugaskan ({{ $materi->siswa->count() }} siswa):</strong></h6>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-primary btn-sm filter-btn active" data-filter="all">
                    Semua ({{ $materi->siswa->count() }})
                </button>
                <button type="button" class="btn btn-outline-success btn-sm filter-btn" data-filter="sudah_baca">
                    Sudah Baca ({{ $materi->siswa->where('pivot.status_baca', 'sudah_baca')->count() }})
                </button>
                <button type="button" class="btn btn-outline-warning btn-sm filter-btn" data-filter="belum_baca">
                    Belum Baca ({{ $materi->siswa->where('pivot.status_baca', 'belum_baca')->count() }})
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Status Baca</th>
                        <th>Tanggal Baca</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materi->siswa as $index => $siswa)
                    <tr data-status="{{ $siswa->pivot->status_baca }}" class="siswa-row">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->nama_lengkap }}</td>
                        <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>
                            @if($siswa->pivot->status_baca == 'sudah_baca')
                                <span class="badge bg-success" title="Sudah membaca materi pada {{ $siswa->pivot->tanggal_baca ? \Carbon\Carbon::parse($siswa->pivot->tanggal_baca)->format('d/m/Y H:i') : '-' }}">
                                    <i class="fas fa-check-circle"></i> Sudah Baca
                                </span>
                            @else
                                <span class="badge bg-warning" title="Belum membaca materi">
                                    <i class="fas fa-clock"></i> Belum Baca
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($siswa->pivot->tanggal_baca)
                                <span class="text-success">
                                    <i class="fas fa-calendar-check"></i> 
                                    {{ \Carbon\Carbon::parse($siswa->pivot->tanggal_baca)->format('d/m/Y H:i') }}
                                    <small class="text-muted d-block">
                                        ({{ \Carbon\Carbon::parse($siswa->pivot->tanggal_baca)->diffForHumans() }})
                                    </small>
                                </span>
                            @else
                                <span class="text-muted">
                                    <i class="fas fa-minus-circle"></i> Belum dibaca
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif