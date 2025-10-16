@extends('layouts.app')

@section('title', 'Tahun Akademik - RA AL-HIDA')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-calendar-alt"></i> Tahun Akademik</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('admin.tahun-akademik.pdf') }}" class="btn btn-danger" target="_blank">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> Tambah Data Tahun Akademik
        </button>
    </div>
</div>

<!-- Data Tahun Akademik -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-table"></i> Data Tahun Akademik</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="tahunAkademikTable">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tahunAkademik as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->tahun }}</td>
                        <td>
                            @if($item->status === 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editData({{ $item->id }})">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteData({{ $item->id }})">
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

<!-- Modal Tambah Data -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Tahun Akademik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun Akademik</label>
                        <input type="text" class="form-control" id="tahun" name="tahun" placeholder="2023/2024" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Pilih Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="tidak_aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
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

<!-- Modal Edit Data -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Data Tahun Akademik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm">
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_tahun" class="form-label">Tahun Akademik</label>
                        <input type="text" class="form-control" id="edit_tahun" name="tahun" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="edit_tanggal_mulai" name="tanggal_mulai" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="edit_tanggal_selesai" name="tanggal_selesai" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status</label>
                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="aktif">Aktif</option>
                            <option value="tidak_aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="3"></textarea>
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
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Handle form tambah data
    $('#addForm').on('submit', function(e) {
        e.preventDefault();

        // Disable submit button
        $(this).find('button[type="submit"]').prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: '{{ route("admin.tahun-akademik.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#addModal').modal('hide');

                    // Reset form
                    $('#addForm')[0].reset();

                    // Tampilkan alert sukses
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data tahun akademik berhasil ditambahkan!',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    for (let field in errors) {
                        errorMessage += errors[field][0] + '\n';
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error Validasi',
                        text: errorMessage
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan saat menyimpan data: ' + (xhr.responseJSON?.message || 'Unknown error')
                    });
                }
            },
            complete: function() {
                // Re-enable submit button
                $('#addForm').find('button[type="submit"]').prop('disabled', false).text('Simpan');
            }
        });
    });

    // Handle form edit
    $('#editForm').on('submit', function(e) {
        e.preventDefault();

        let id = $('#edit_id').val();
        $(this).find('button[type="submit"]').prop('disabled', true).text('Mengupdate...');

        $.ajax({
            url: `/admin/tahun-akademik/${id}`,
            method: 'PUT',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#editModal').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data berhasil diupdate!',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    for (let field in errors) {
                        errorMessage += errors[field][0] + '\n';
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error Validasi',
                        text: errorMessage
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan saat mengupdate data'
                    });
                }
            },
            complete: function() {
                $('#editForm').find('button[type="submit"]').prop('disabled', false).text('Update');
            }
        });
    });
});

// Handle edit data
function editData(id) {
    $.get(`/admin/tahun-akademik/${id}/edit`, function(data) {
        $('#edit_id').val(data.id);
        $('#edit_tahun').val(data.tahun);
        $('#edit_tanggal_mulai').val(data.tanggal_mulai);
        $('#edit_tanggal_selesai').val(data.tanggal_selesai);
        $('#edit_status').val(data.status);
        $('#edit_keterangan').val(data.keterangan);
        $('#editModal').modal('show');
    }).fail(function() {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Gagal mengambil data untuk diedit'
        });
    });
}

// Handle delete data
function deleteData(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/tahun-akademik/${id}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Data berhasil dihapus.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Gagal menghapus data: ' + (xhr.responseJSON?.message || 'Unknown error')
                    });
                }
            });
        }
    });
}

// Handle print table
function printTable() {
    // Create a new window for printing
    var printWindow = window.open('', '_blank');

    // Get the table content
    var tableContent = document.getElementById('tahunAkademikTable').outerHTML;

    // Create the print content
    var printContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Data Tahun Akademik - RA AL-HIDA</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                }
                .header {
                    text-align: center;
                    margin-bottom: 30px;
                }
                .header h1 {
                    margin: 0;
                    font-size: 24px;
                    color: #333;
                }
                .header h2 {
                    margin: 5px 0;
                    font-size: 18px;
                    color: #666;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                }
                th, td {
                    border: 1px solid #ddd;
                    padding: 8px;
                    text-align: left;
                }
                th {
                    background-color: #f2f2f2;
                    font-weight: bold;
                }
                .badge {
                    padding: 4px 8px;
                    border-radius: 4px;
                    font-size: 12px;
                }
                .bg-success {
                    background-color: #28a745;
                    color: white;
                }
                .bg-secondary {
                    background-color: #6c757d;
                    color: white;
                }
                .footer {
                    margin-top: 30px;
                    text-align: right;
                    font-size: 12px;
                    color: #666;
                }
                @media print {
                    body { margin: 0; }
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>RA AL-HIDA</h1>
                <h2>Data Tahun Akademik</h2>
            </div>
            ${tableContent.replace(/<th>Aksi<\/th>/g, '').replace(/<td>[\s\S]*?<\/td>(?=\s*<\/tr>)/g, '')}
            <div class="footer">
                <p>Dicetak pada: ${new Date().toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                })}</p>
            </div>
        </body>
        </html>
    `;

    // Write content to print window
    printWindow.document.write(printContent);
    printWindow.document.close();

    // Wait for content to load then print
    printWindow.onload = function() {
        printWindow.print();
        printWindow.close();
    };
}

// Handle print table
function printTable() {
    // Create a new window for printing
    var printWindow = window.open('', '_blank');

    // Clone the table and remove action column
    var originalTable = document.getElementById('tahunAkademikTable');
    var clonedTable = originalTable.cloneNode(true);

    // Remove the action column header (4th column - index 3)
    var headerRow = clonedTable.querySelector('thead tr');
    if (headerRow.children[3]) {
        headerRow.removeChild(headerRow.children[3]);
    }

    // Remove action column from all body rows
    var bodyRows = clonedTable.querySelectorAll('tbody tr');
    bodyRows.forEach(function(row) {
        if (row.children[3]) {
            row.removeChild(row.children[3]);
        }
    });

    // Create the print content
    var printContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Data Tahun Akademik - RA AL-HIDA</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                }
                .header {
                    text-align: center;
                    margin-bottom: 30px;
                }
                .header h1 {
                    margin: 0;
                    font-size: 24px;
                    color: #333;
                }
                .header h2 {
                    margin: 5px 0;
                    font-size: 18px;
                    color: #666;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                }
                th, td {
                    border: 1px solid #ddd;
                    padding: 8px;
                    text-align: left;
                }
                th {
                    background-color: #f2f2f2;
                    font-weight: bold;
                }
                .badge {
                    padding: 4px 8px;
                    border-radius: 4px;
                    font-size: 12px;
                }
                .bg-success {
                    background-color: #28a745;
                    color: white;
                }
                .bg-secondary {
                    background-color: #6c757d;
                    color: white;
                }
                .footer {
                    margin-top: 30px;
                    text-align: right;
                    font-size: 12px;
                    color: #666;
                }
                @media print {
                    body { margin: 0; }
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>RA AL-HIDA</h1>
                <h2>Data Tahun Akademik</h2>
            </div>
            ${clonedTable.outerHTML}
            <div class="footer">
                <p>Dicetak pada: ${new Date().toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                })}</p>
            </div>
        </body>
        </html>
    `;

    // Write content to print window
    printWindow.document.write(printContent);
    printWindow.document.close();

    // Wait for content to load then print
    printWindow.onload = function() {
        printWindow.print();
        printWindow.close();
    };
}
</script>
@endpush
