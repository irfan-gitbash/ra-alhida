@extends('layouts.app')

@section('title', 'Tambah Penggajian')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tambah Data Penggajian</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.penggajian.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form id="penggajianForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="guru_id">Nama Guru <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="guru_id" name="guru_id" required>
                                        <option value="">Pilih Guru</option>
                                        @foreach($gurus as $guru)
                                            <option value="{{ $guru->id }}" data-jabatan="{{ $guru->jabatan }}">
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
                                    <input type="text" class="form-control" id="jabatan" name="jabatan" readonly>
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
                                               min="0" step="1000" required>
                                    </div>
                                    <div class="invalid-feedback" id="gaji_pokok_error"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="periode_bulan">Periode Bulan <span class="text-danger">*</span></label>
                                    <select class="form-control" id="periode_bulan" name="periode_bulan" required>
                                        <option value="">Pilih Bulan</option>
                                        <option value="1">Januari</option>
                                        <option value="2">Februari</option>
                                        <option value="3">Maret</option>
                                        <option value="4">April</option>
                                        <option value="5">Mei</option>
                                        <option value="6">Juni</option>
                                        <option value="7">Juli</option>
                                        <option value="8">Agustus</option>
                                        <option value="9">September</option>
                                        <option value="10">Oktober</option>
                                        <option value="11">November</option>
                                        <option value="12">Desember</option>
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
                                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>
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
                                        <option value="pending">Pending</option>
                                        <option value="dibayar">Dibayar</option>
                                    </select>
                                    <div class="invalid-feedback" id="status_error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="keterangan">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3" 
                                              placeholder="Keterangan tambahan (opsional)"></textarea>
                                    <div class="invalid-feedback" id="keterangan_error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save"></i> Simpan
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
    
    // Set periode bulan ke bulan saat ini
    $('#periode_bulan').val({{ date('n') }});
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
    
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
    
    $.ajax({
        url: '{{ route("admin.penggajian.store") }}',
        type: 'POST',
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
                    text: xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data'
                });
            }
        }
    });
});
</script>
@endpush