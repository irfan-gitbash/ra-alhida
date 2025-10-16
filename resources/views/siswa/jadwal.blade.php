@extends('layouts.siswa')

@section('title', 'Jadwal Pelajaran')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar me-2"></i>
                        Jadwal Pelajaran
                    </h4>
                    <p class="text-muted mb-0">Kelas {{ $siswa->kelas->nama_kelas ?? 'Belum ditentukan' }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($jadwal->count() > 0)
        <div class="row">
            @php
                $hariUrutan = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
                $jadwalPerHari = $jadwal->groupBy('hari');
            @endphp

            @foreach($hariUrutan as $hari)
                @if(isset($jadwalPerHari[$hari]))
                    <div class="col-lg-6 col-xl-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-calendar-day me-2"></i>
                                    {{ ucfirst($hari) }}
                                </h6>
                            </div>
                            <div class="card-body p-0">
                                @foreach($jadwalPerHari[$hari]->sortBy('waktu_mengajar_id') as $item)
                                    <div class="p-3 border-bottom">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 text-primary">{{ $item->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}</h6>
                                                <p class="mb-1 text-muted small">
                                                    <i class="fas fa-user me-1"></i>
                                                    {{ $item->guru->nama_lengkap ?? 'Guru' }}
                                                </p>
                                                <p class="mb-0 text-muted small">
                                                    <i class="fas fa-clock me-1"></i>
                                                    {{ $item->waktuMengajar->waktu ?? 'Waktu belum ditentukan' }}
                                                </p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark">
                                                    Jam {{ $item->waktuMengajar->jam_ke ?? '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum Ada Jadwal</h5>
                        <p class="text-muted">Jadwal pelajaran untuk kelas Anda belum tersedia.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.card-header.bg-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.text-primary {
    color: #667eea !important;
}

.badge.bg-light {
    background-color: #f8f9fa !important;
    border: 1px solid #dee2e6;
}
</style>
@endsection