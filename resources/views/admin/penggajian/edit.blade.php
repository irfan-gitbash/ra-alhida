@extends('layouts.app')

@section('title', 'Edit Penggajian')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Data Penggajian</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.penggajian.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form id="penggajianForm">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="guru_id">Nama Guru <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="guru_id" name="guru_id" required>
                                        <option value="">Pilih Guru</option>
                                        @foreach($gurus as $guru)
                                            <option value="{{ $guru->id }}" data-jabatan="{{ $guru->jabatan }}"
                                                {{ $guru->id == $penggajian->guru_id ? 'selected' : '' }}>
                                                {{ $guru->nama_lengkap }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback" id="guru_id_error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jabatan">Jabatan</label>
                                    <input type="text" class="form-control" id="jabatan" name="jabatan" 
                                           value="{{ $penggajian->guru->jabatan }}" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gaji_pokok">Gaji Pokok <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" class="form-control" id="gaji_pokok" name="gaji_pokok" 
                                               min="0" step="1000" value="{{ $penggajian->gaji_pokok }}" required>
                                    </div>
                                    <div class="invalid-feedback" id="gaji_pokok_error"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="periode_bulan">Periode Bulan <span class="text-danger">*</span></label>
                                    <select class="form-control" id="periode_bulan" name="periode_bulan" required>
                                        <option value="">Pilih Bulan</option>
                                        @for($i = 1; $i <= 12; $i++)
                                            @php
                                                $bulan = [
                                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                                ];
                                            @endphp
                                            <option value="{{ $i }}" {{ $i == $penggajian->periode_bulan ? 'selected' : '' }}>
                                                {{ $bulan[$i] }}
                                            </option>
                                        @endfor
                                    </select>
                                    <div class="invalid-feedback" id="periode_bulan_error"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="periode_tahun">Periode Tahun <span class="text-danger">*</span></label>
                                    <select class="form-control" id="periode_tahun" name="periode_tahun" required>
                                        <option value="">Pilih Tahun</option>
                                        @for($year = date('Y') - 2; $year <= date('Y') + 1; $year++)
                                            <option value="{{ $year }}" {{ $year == $penggajian->periode_tahun ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endfor
                                    </select>
                                    <div class="invalid-feedback" id="periode_tahun_error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="">Pilih Status</option>
                                        <option value="pending" {{ $penggajian->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="dibayar" {{ $penggajian->status == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                    </select>
                                    <div class="invalid-feedback" id="status_error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="keterangan">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3" 
                                              placeholder="Keterangan tambahan (opsional)">{{ $penggajian->keterangan }}</textarea>
                                    <div class="invalid-feedback" id="keterangan_error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="{{ route('admin.penggajian.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4',
        placeholder: 'Pilih Guru'
    });
});

// Auto fill jabatan ketika guru dipilih
$('#guru_id').change(function() {
    const selectedOption = $(this).find('option:selected');
    const jabatan = selectedOption.data('jabatan');
    $('#jabatan').val(jabatan || '');
});

// Format input gaji
$('#gaji_pokok').on('input', function() {
    let value = $(this).val().replace(/[^0-9]/g, '');
    $(this).val(value);
});

// Submit form
$('#penggajianForm').submit(function(e) {
    e.preventDefault();
    
    // Reset error states
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').text('');
    
    const submitBtn = $('#submitBtn');
    const originalText = submitBtn.html();
    
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Mengupdate...');
    
    $.ajax({
        url: '{{ route("admin.penggajian.update", $penggajian->id) }}',
        type: 'PUT',
        data: $(this).serialize(),
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '{{ route("admin.penggajian.index") }}';
                });
            }
        },
        error: function(xhr) {
            submitBtn.prop('disabled', false).html(originalText);
            
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                
                $.each(errors, function(field, messages) {
                    $(`#${field}`).addClass('is-invalid');
                    $(`#${field}_error`).text(messages[0]);
                });
                
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    text: xhr.responseJSON.message
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: xhr.responseJSON?.message || 'Terjadi kesalahan saat mengupdate data'
                });
            }
        }
    });
});
</script>
@endpush