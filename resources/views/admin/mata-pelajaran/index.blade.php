@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Mata Pelajaran</h3>
                </div>
                <div class="card-body">


                    <!-- Tombol Tambah Data dan Cetak -->
                    <div class="d-flex justify-content-between mb-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="fas fa-plus"></i> Tambah Data Mapel
                        </button>
                        <a href="{{ route('admin.mata-pelajaran.print') }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-print"></i> Cetak PDF
                        </a>
                    </div>

                    <!-- Tabel Data -->
                    <div class="table-responsive">
                        <table id="dataTable" class="table table-bordered table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Mapel</th>
                                    <th>Nama Mapel</th>
                                    <th>Guru Pengampu</th>
                                    <th>KKM</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mataPelajaran as $index => $mapel)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $mapel->kode_mapel }}</td>
                                    <td>{{ $mapel->nama_mapel }}</td>
                                    <td>{{ $mapel->guru ? $mapel->guru->nama_lengkap : '-' }}</td>
                                    <td>{{ $mapel->kkm }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editData({{ $mapel->id }})">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteData({{ $mapel->id }}, '{{ $mapel->nama_mapel }}')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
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

<!-- Modal Tambah Data -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahLabel">Tambah Data Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambah">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode_mapel" class="form-label">Kode Mapel <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="nama_mapel" class="form-label">Nama Mapel <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="guru_pengampu" class="form-label">Guru Pengampu <span class="text-danger">*</span></label>
                        <select class="form-select" id="guru_pengampu" name="guru_pengampu" required>
                            <option value="">Pilih Guru Pengampu</option>
                            @foreach($guru as $g)
                            <option value="{{ $g->id }}">{{ $g->nama_lengkap }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="kkm" class="form-label">KKM <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="kkm" name="kkm" min="1" max="100" required>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpan">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Data -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditLabel">Edit Data Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit">
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_kode_mapel" class="form-label">Kode Mapel <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_kode_mapel" name="kode_mapel" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nama_mapel" class="form-label">Nama Mapel <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_mapel" name="nama_mapel" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_guru_pengampu" class="form-label">Guru Pengampu <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_guru_pengampu" name="guru_pengampu" required>
                            <option value="">Pilih Guru Pengampu</option>
                            @foreach($guru as $g)
                            <option value="{{ $g->id }}">{{ $g->nama_lengkap }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_kkm" class="form-label">KKM <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_kkm" name="kkm" min="1" max="100" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnUpdate">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#dataTable').DataTable({
        destroy: true,
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json'
        }
    });

    // Form Tambah Data
    $('#formTambah').on('submit', function(e) {
        e.preventDefault();

        // Disable button
        $('#btnSimpan').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

        // Clear previous errors
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        $.ajax({
            url: '{{ route("admin.mata-pelajaran.store") }}',
            type: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function(key) {
                        $(`#${key}`).addClass('is-invalid');
                        $(`#${key}`).siblings('.invalid-feedback').text(errors[key][0]);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat menyimpan data'
                    });
                }
            },
            complete: function() {
                $('#btnSimpan').prop('disabled', false).html('<i class="fas fa-save"></i> Simpan');
            }
        });
    });

    // Form Edit Data
    $('#formEdit').on('submit', function(e) {
        e.preventDefault();

        const id = $('#edit_id').val();
        $('#btnUpdate').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Mengupdate...');

        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        $.ajax({
            url: `{{ url('admin/mata-pelajaran') }}/${id}`,
            type: 'PUT',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function(key) {
                        $(`#edit_${key}`).addClass('is-invalid');
                        $(`#edit_${key}`).siblings('.invalid-feedback').text(errors[key][0]);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat mengupdate data'
                    });
                }
            },
            complete: function() {
                $('#btnUpdate').prop('disabled', false).html('<i class="fas fa-save"></i> Update');
            }
        });
    });
});

// Function Edit Data
function editData(id) {
    $.ajax({
        url: `{{ url('admin/mata-pelajaran') }}/${id}/edit`,
        type: 'GET',
        success: function(response) {
            if (response.success) {
                const data = response.data;
                $('#edit_id').val(data.id);
                $('#edit_kode_mapel').val(data.kode_mapel);
                $('#edit_nama_mapel').val(data.nama_mapel);
                $('#edit_guru_pengampu').val(data.guru_pengampu);
                $('#edit_kkm').val(data.kkm);
                $('#edit_keterangan').val(data.keterangan);
                $('#modalEdit').modal('show');
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Gagal mengambil data'
            });
        }
    });
}

// Function Delete Data
function deleteData(id, nama) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus mata pelajaran "${nama}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `{{ url('admin/mata-pelajaran') }}/${id}`,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat menghapus data'
                    });
                }
            });
        }
    });
}
</script>
@endpush
