@extends('layouts.app')

@section('title', 'Data Materi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Data Materi Pembelajaran</h3>
                    <div>
                        <a href="{{ route('admin.materi.print') }}" class="btn btn-secondary btn-sm me-2" target="_blank">
                            <i class="fas fa-print"></i> Cetak
                        </a>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahMateriModal">
                            <i class="fas fa-plus"></i> Tambah Materi
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="materiTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Materi</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Guru</th>
                                    <th>Kelas</th>
                                    <th>File</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($materi as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $item->judul_materi }}</strong>
                                        @if($item->deskripsi)
                                            <br><small class="text-muted">{{ Str::limit($item->deskripsi, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                                    <td>{{ $item->guru->nama_lengkap ?? '-' }}</td>
                                    <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            @if($item->file_pdf)
                                                <a href="{{ $item->file_pdf_url }}" target="_blank" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-file-pdf"></i> PDF
                                                </a>
                                            @endif
                                            @if($item->gambar)
                                                <a href="{{ $item->gambar_url }}" target="_blank" class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-image"></i> Gambar
                                                </a>
                                            @endif
                                            @if($item->youtube_url)
                                                <a href="{{ $item->youtube_url }}" target="_blank" class="btn btn-outline-danger btn-sm">
                                                    <i class="fab fa-youtube"></i> YouTube
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $item->tanggal_dibuat->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $item->status == 'aktif' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-info btn-sm" onclick="showMateri({{ $item->id }})">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-warning btn-sm" onclick="editMateri({{ $item->id }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteMateri({{ $item->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Materi -->
<div class="modal fade" id="tambahMateriModal" tabindex="-1" aria-labelledby="tambahMateriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahMateriModalLabel">Tambah Materi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tambahMateriForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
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
                                    @foreach(\App\Models\MataPelajaran::orderBy('nama_mapel')->get() as $mapel)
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
                                    @foreach(\App\Models\Guru::where('status', 'aktif')->orderBy('nama_lengkap')->get() as $guru)
                                        <option value="{{ $guru->id }}">{{ $guru->nama_lengkap }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select" id="kelas_id" name="kelas_id" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach(\App\Models\Kelas::where('status', 'aktif')->orderBy('nama_kelas')->get() as $kelas)
                                        <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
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
                        <div id="siswa_list" class="border p-3" style="max-height: 200px; overflow-y: auto;">
                            <!-- Siswa akan dimuat via JavaScript -->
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Materi -->
<div class="modal fade" id="editMateriModal" tabindex="-1" aria-labelledby="editMateriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editMateriModalLabel">Edit Materi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editMateriForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_materi_id" name="materi_id">
                <div class="modal-body">
                    <!-- Form fields sama seperti tambah, akan diisi via JavaScript -->
                    <div id="edit_form_content">
                        <!-- Content akan dimuat via AJAX -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Materi -->
<div class="modal fade" id="detailMateriModal" tabindex="-1" aria-labelledby="detailMateriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailMateriModalLabel">Detail Materi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="detail_content">
                    <!-- Content akan dimuat via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#materiTable').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        }
    });

    // Load siswa when kelas changes
    $('#kelas_id').change(function() {
        loadSiswa($(this).val());
    });

    // Select all siswa checkbox
    $('#select_all_siswa').change(function() {
        $('.siswa-checkbox').prop('checked', $(this).is(':checked'));
    });

    // Load initial siswa list
    loadSiswa();

    // Form submit handler
    $('#tambahMateriForm').submit(function(e) {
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
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        location.reload();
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
            }
        });
    });
});

function loadSiswa(kelasId = null) {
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
        }
    });
}

function showMateri(id) {
    $.ajax({
        url: `/admin/materi/${id}`,
        type: 'GET',
        success: function(response) {
            $('#detail_content').html(response);
            $('#detailMateriModal').modal('show');
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal memuat detail materi'
            });
        }
    });
}

function editMateri(id) {
    $.ajax({
        url: `/admin/materi/${id}/edit`,
        type: 'GET',
        success: function(response) {
            $('#edit_form_content').html(response);
            $('#edit_materi_id').val(id);
            $('#editMateriModal').modal('show');
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal memuat form edit'
            });
        }
    });
}

function deleteMateri(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data materi akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/materi/${id}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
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
                            location.reload();
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: xhr.responseJSON.message || 'Gagal menghapus materi'
                    });
                }
            });
        }
    });
}
</script>
@endpush