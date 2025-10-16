@extends('layouts.app')

@section('title', 'Tambah Materi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tambah Materi Baru</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.materi.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <form id="createMateriForm" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="judul_materi" class="form-label">Judul Materi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="judul_materi" name="judul_materi" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                    <select class="form-select" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                        <option value="">Pilih Mata Pelajaran</option>
                                        @foreach($mataPelajaran as $mapel)
                                            <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="guru_id" class="form-label">Nama Guru <span class="text-danger">*</span></label>
                                    <select class="form-select" id="guru_id" name="guru_id" required>
                                        <option value="">Pilih Guru</option>
                                        @foreach($guru as $g)
                                            <option value="{{ $g->id }}">{{ $g->nama_lengkap }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                                    <select class="form-select" id="kelas_id" name="kelas_id" required>
                                        <option value="">Pilih Kelas</option>
                                        @foreach($kelas as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="file_pdf" class="form-label">File PDF</label>
                                    <input type="file" class="form-control" id="file_pdf" name="file_pdf" accept=".pdf">
                                    <small class="text-muted">Maksimal 10MB</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="gambar" class="form-label">Gambar</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                    <small class="text-muted">Maksimal 5MB</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="youtube_url" class="form-label">URL YouTube</label>
                                    <input type="url" class="form-control" id="youtube_url" name="youtube_url" placeholder="https://www.youtube.com/watch?v=...">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Siswa</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="select_all_siswa">
                                <label class="form-check-label" for="select_all_siswa">
                                    <strong>Pilih Semua Siswa</strong>
                                </label>
                            </div>
                            <div id="siswa_list" class="border p-3" style="max-height: 300px; overflow-y: auto;">
                                @foreach($siswa as $s)
                                <div class="form-check">
                                    <input class="form-check-input siswa-checkbox" type="checkbox" value="{{ $s->id }}" id="siswa_{{ $s->id }}">
                                    <label class="form-check-label" for="siswa_{{ $s->id }}">
                                        {{ $s->nama_lengkap }} - {{ $s->kelas->nama_kelas ?? 'Tanpa Kelas' }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_dibuat" class="form-label">Tanggal Dibuat <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="tanggal_dibuat" name="tanggal_dibuat" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="non_aktif">Non Aktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('admin.materi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Load siswa when kelas changes
    $('#kelas_id').change(function() {
        loadSiswaByKelas($(this).val());
    });

    // Select all siswa checkbox
    $('#select_all_siswa').change(function() {
        $('.siswa-checkbox').prop('checked', $(this).is(':checked'));
    });

    // Form submit handler
    $('#createMateriForm').submit(function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        
        // Collect selected siswa
        let siswaIds = [];
        $('.siswa-checkbox:checked').each(function() {
            siswaIds.push($(this).val());
        });
        
        siswaIds.forEach(function(id) {
            formData.append('siswa_ids[]', id);
        });

        $.ajax({
            url: '{{ route("admin.materi.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $('button[type="submit"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = '{{ route("admin.materi.index") }}';
                    });
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = '';
                
                if (errors) {
                    Object.keys(errors).forEach(function(key) {
                        errorMessage += errors[key][0] + '\n';
                    });
                } else {
                    errorMessage = xhr.responseJSON.message || 'Terjadi kesalahan';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: errorMessage
                });
            },
            complete: function() {
                $('button[type="submit"]').prop('disabled', false).html('<i class="fas fa-save"></i> Simpan');
            }
        });
    });
});

function loadSiswaByKelas(kelasId) {
    if (!kelasId) return;
    
    $.ajax({
        url: '{{ route("admin.materi.get-siswa-by-kelas") }}',
        type: 'GET',
        data: { kelas_id: kelasId },
        success: function(siswa) {
            let html = '';
            siswa.forEach(function(item) {
                html += `
                    <div class="form-check">
                        <input class="form-check-input siswa-checkbox" type="checkbox" value="${item.id}" id="siswa_${item.id}">
                        <label class="form-check-label" for="siswa_${item.id}">
                            ${item.nama_lengkap}
                        </label>
                    </div>
                `;
            });
            $('#siswa_list').html(html);
            $('#select_all_siswa').prop('checked', false);
        }
    });
}
</script>
@endpush