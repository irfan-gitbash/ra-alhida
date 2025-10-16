@extends('layouts.app')

@section('title', 'Edit Tahun Akademik - RA AL-HIDA')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-edit"></i> Edit Tahun Akademik</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.tahun-akademik.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-edit"></i> Form Edit Tahun Akademik</h5>
    </div>
    <div class="card-body">
        <form id="editForm" action="{{ route('admin.tahun-akademik.update', $tahunAkademik->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('tahun') is-invalid @enderror"
                               id="tahun" name="tahun" value="{{ old('tahun', $tahunAkademik->tahun) }}"
                               placeholder="Contoh: 2024/2025" required>
                        @error('tahun')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="">Pilih Status</option>
                            <option value="aktif" {{ old('status', $tahunAkademik->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="tidak_aktif" {{ old('status', $tahunAkademik->status) == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror"
                               id="tanggal_mulai" name="tanggal_mulai"
                               value="{{ old('tanggal_mulai', $tahunAkademik->tanggal_mulai ? $tahunAkademik->tanggal_mulai->format('Y-m-d') : '') }}" required>
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror"
                               id="tanggal_selesai" name="tanggal_selesai"
                               value="{{ old('tanggal_selesai', $tahunAkademik->tanggal_selesai ? $tahunAkademik->tanggal_selesai->format('Y-m-d') : '') }}" required>
                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror"
                          id="keterangan" name="keterangan" rows="3"
                          placeholder="Keterangan tambahan (opsional)">{{ old('keterangan', $tahunAkademik->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="{{ route('admin.tahun-akademik.index') }}" class="btn btn-secondary me-md-2">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Data
                </button>
            </div>
        </form>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger mt-3">
    <h6><i class="fas fa-exclamation-triangle"></i> Terdapat kesalahan:</h6>
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Validasi tanggal selesai harus setelah tanggal mulai
    $('#tanggal_mulai, #tanggal_selesai').on('change', function() {
        var tanggalMulai = $('#tanggal_mulai').val();
        var tanggalSelesai = $('#tanggal_selesai').val();

        if (tanggalMulai && tanggalSelesai) {
            if (new Date(tanggalSelesai) <= new Date(tanggalMulai)) {
                alert('Tanggal selesai harus setelah tanggal mulai!');
                $('#tanggal_selesai').val('');
            }
        }
    });
});
</script>
@endpush
