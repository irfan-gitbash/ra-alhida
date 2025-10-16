@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Kelas</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.kelas.print') }}" class="btn btn-success btn-sm me-2" target="_blank">
                            <i class="fas fa-print"></i> Cetak PDF
                        </a>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#kelasModal">
                            <i class="fas fa-plus"></i> Tambah Kelas
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="alert-container"></div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="kelasTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Kelas</th>
                                    <th>Nama Kelas</th>
                                    <th>Wali Kelas</th>
                                    <th>Jumlah Pelajaran</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kelas as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->kode_kelas }}</td>
                                        <td>{{ $item->nama_kelas }}</td>
                                        <td>{{ $item->waliKelas ? $item->waliKelas->nama_lengkap : '-' }}</td>
                                        <td>{{ $item->jumlah_pelajaran ?? 0 }}</td>
                                        <td>
                                            <span class="badge bg-{{ $item->status == 'aktif' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-warning btn-sm" title="Edit" onclick="editKelas({{ $item->id }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" title="Hapus" onclick="deleteKelas({{ $item->id }}, '{{ $item->nama_kelas }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data kelas</td>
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

<!-- Modal Tambah/Edit Kelas -->
<div class="modal fade" id="kelasModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kelasModalLabel">Tambah Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="kelasForm">
                @csrf
                <input type="hidden" id="kelas_id" name="kelas_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kode_kelas" class="form-label">Kode Kelas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kode_kelas" name="kode_kelas" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                                <select class="form-select" id="wali_kelas_id" name="wali_kelas_id">
                                    <option value="">Pilih Wali Kelas</option>
                                    @foreach($guru as $g)
                                        <option value="{{ $g->id }}">{{ $g->nama_lengkap }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="mata_pelajaran_ids" class="form-label">Mata Pelajaran</label>
                                <select class="form-select" id="mata_pelajaran_ids" name="mata_pelajaran_ids[]" multiple>
                                    @foreach($mataPelajaran as $mp)
                                        <option value="{{ $mp->id }}">{{ $mp->nama_mapel }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                                <small class="text-muted">Tahan Ctrl untuk memilih multiple</small>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Kelas -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <!-- Detail content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus kelas <strong id="deleteKelasName"></strong>?</p>
                <p class="text-danger"><small>Data yang sudah dihapus tidak dapat dikembalikan.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#kelasTable').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        }
    });

    // Form submission
    $('#kelasForm').on('submit', function(e) {
        e.preventDefault();

        const kelasId = $('#kelas_id').val();
        const url = kelasId ? `/admin/kelas/${kelasId}` : '/admin/kelas';
        const method = kelasId ? 'PUT' : 'POST';

        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        // Disable submit button
        $('#submitBtn').prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: url,
            method: method,
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#kelasModal').modal('hide');
                    showAlert('success', response.message);
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(key => {
                        $(`#${key}`).addClass('is-invalid');
                        $(`#${key}`).siblings('.invalid-feedback').text(errors[key][0]);
                    });
                } else {
                    showAlert('error', xhr.responseJSON?.message || 'Terjadi kesalahan');
                }
            },
            complete: function() {
                $('#submitBtn').prop('disabled', false).text('Simpan');
            }
        });
    });

    // Reset modal when closed
    $('#kelasModal').on('hidden.bs.modal', function() {
        $('#kelasForm')[0].reset();
        $('#kelas_id').val('');
        $('#kelasModalLabel').text('Tambah Kelas');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    });
});

// Show kelas detail
function showKelas(id) {
    $.ajax({
        url: `/admin/kelas/${id}`,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                const kelas = response.data;
                let siswaList = '';
                if (kelas.siswa && kelas.siswa.length > 0) {
                    siswaList = '<ul class="list-unstyled">';
                    kelas.siswa.forEach(siswa => {
                        siswaList += `<li>• ${siswa.nama_lengkap}</li>`;
                    });
                    siswaList += '</ul>';
                } else {
                    siswaList = '<p class="text-muted">Belum ada siswa</p>';
                }

                $('#detailContent').html(`
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr><td><strong>Kode Kelas:</strong></td><td>${kelas.kode_kelas}</td></tr>
                                <tr><td><strong>Nama Kelas:</strong></td><td>${kelas.nama_kelas}</td></tr>
                                <tr><td><strong>Wali Kelas:</strong></td><td>${kelas.wali_kelas ? kelas.wali_kelas.nama_lengkap : '-'}</td></tr>
                                <tr><td><strong>Status:</strong></td><td><span class="badge bg-${kelas.status === 'aktif' ? 'success' : 'secondary'}">${kelas.status}</span></td></tr>
                                <tr><td><strong>Keterangan:</strong></td><td>${kelas.keterangan || '-'}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6><strong>Daftar Siswa:</strong></h6>
                            ${siswaList}
                        </div>
                    </div>
                `);
                $('#detailModal').modal('show');
            }
        },
        error: function() {
            showAlert('error', 'Gagal memuat detail kelas');
        }
    });
}

// Edit kelas
function editKelas(id) {
    $.ajax({
        url: `/admin/kelas/${id}/edit`,
        method: 'GET',
        success: function(response) {
            $('#kelas_id').val(response.id);
            $('#kode_kelas').val(response.kode_kelas);
            $('#nama_kelas').val(response.nama_kelas);
            $('#wali_kelas_id').val(response.wali_kelas_id);
            $('#keterangan').val(response.keterangan);

            // Set selected mata pelajaran
            if (response.mata_pelajaran_ids) {
                $('#mata_pelajaran_ids').val(response.mata_pelajaran_ids);
            }

            $('#kelasModalLabel').text('Edit Kelas');
            $('#kelasModal').modal('show');
        },
        error: function() {
            showAlert('error', 'Gagal memuat data kelas');
        }
    });
}

// Delete kelas
function deleteKelas(id, nama) {
    $('#deleteKelasName').text(nama);
    $('#deleteModal').modal('show');

    $('#confirmDelete').off('click').on('click', function() {
        $.ajax({
            url: `/admin/kelas/${id}`,
            method: 'DELETE',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#deleteModal').modal('hide');
                    showAlert('success', response.message);
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                }
            },
            error: function(xhr) {
                showAlert('error', xhr.responseJSON?.message || 'Gagal menghapus kelas');
            }
        });
    });
}

// Show alert
function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('#alert-container').html(alertHtml);
}
</script>
@endpush
