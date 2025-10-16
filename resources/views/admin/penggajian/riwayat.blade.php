@extends('layouts.app')

@section('title', 'Riwayat Gaji')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Riwayat Gaji</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.penggajian.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('admin.penggajian.laporan') }}" class="btn btn-success">
                            <i class="fas fa-chart-bar"></i> Laporan
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="riwayatTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Guru</th>
                                    <th>Jabatan</th>
                                    <th>Periode</th>
                                    <th>Gaji Pokok</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penggajian as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->guru->nama_lengkap }}</td>
                                    <td>{{ $item->guru->jabatan }}</td>
                                    <td>{{ $item->formatted_periode }}</td>
                                    <td>{{ $item->formatted_gaji }}</td>
                                    <td>{{ $item->tanggal_bayar->format('d/m/Y') }}</td>
                                    <td>{{ $item->keterangan ?: '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.penggajian.cetak-slip', $item->id) }}" 
                                           class="btn btn-secondary btn-sm" title="Cetak Slip">
                                            <i class="fas fa-print"></i> Cetak Slip
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada riwayat gaji</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#riwayatTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        "order": [[ 5, "desc" ]]
    });
});
</script>
@endpush