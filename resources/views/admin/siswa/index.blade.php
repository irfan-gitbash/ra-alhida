@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="container-fluid">
    <!-- Alert Messages Container - Enhanced -->
    <div id="alertContainer" class="mb-3"></div>

    <!-- Success Alert Template (Hidden) -->
    <div id="successAlertTemplate" class="d-none">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <span class="alert-message"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <!-- Error Alert Template (Hidden) -->
    <div id="errorAlertTemplate" class="d-none">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <span class="alert-message"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <!-- Warning Alert Template (Hidden) -->
    <div id="warningAlertTemplate" class="d-none">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <span class="alert-message"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <!-- Info Alert Template (Hidden) -->
    <div id="infoAlertTemplate" class="d-none">
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <span class="alert-message"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <h3 class="card-title mb-2 mb-md-0">Data Siswa</h3>
                    <div class="d-flex flex-column flex-md-row gap-2">
                        <button type="button" class="btn btn-success" onclick="printAllPdf()">
                            <i class="fas fa-file-pdf"></i> Cetak PDF
                        </button>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
                            <i class="fas fa-plus"></i> Tambah Siswa
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="searchInput" placeholder="Cari nama siswa...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="filterKelas">
                                <option value="">Semua Kelas</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="filterStatus">
                                <option value="">Semua Status</option>
                                <option value="aktif">Aktif</option>
                                <option value="non_aktif">Non Aktif</option>
                            </select>
                        </div>
                    </div>

                    <!-- Responsive Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="tableSiswa">
                            <thead class="table-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>NISN</th>
                                    <th>NIK</th>
                                    <th>Tempat, Tgl Lahir</th>
                                    <th>Umur</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Kelas</th>
                                    <th>No. Telepon</th>
                                    <th>Nama Ayah</th>
                                    <th>Nama Ibu</th>
                                    <th>Nama Wali</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswa as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nama_lengkap }}</td>
                                    <td>{{ $item->nisn ?? '-' }}</td>
                                    <td>{{ $item->nik ?? '-' }}</td>
                                    <td>{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir ? $item->tanggal_lahir->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $item->umur }} th {{ $item->bulan ?? 0 }} bln</td>
                                    <td>{{ $item->jenis_kelamin_text }}</td>
                                    <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                                    <td>{{ $item->no_telepon ?? '-' }}</td>
                                    <td>{{ $item->nama_ayah_kandung ?? '-' }}</td>
                                    <td>{{ $item->nama_ibu_kandung ?? '-' }}</td>
                                    <td>{{ $item->nama_wali ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $item->status == 'aktif' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-warning" onclick="editSiswa({{ $item->id }})" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <!-- Perbaikan tombol delete -->
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="deleteSiswa({{ $item->id }}, '{{ $item->nama_lengkap }}')"
                                                title="Hapus">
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

<!-- Modal Tambah Siswa -->
<div class="modal fade" id="modalTambahSiswa" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTambahSiswa">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <!-- Data Pribadi -->
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2 mb-3">Data Pribadi</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_lengkap" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NISN <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nisn" maxlength="20" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NIK <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nik" maxlength="20" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="tempat_lahir" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="tanggal_lahir" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Umur</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="input-group">
                                            <input type="number" class="form-control" name="umur_tahun" min="0" max="100" placeholder="0">
                                            <span class="input-group-text">th</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="input-group">
                                            <input type="number" class="form-control" name="umur_bulan" min="0" max="11" placeholder="0">
                                            <span class="input-group-text">bln</span>
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted">Akan dihitung otomatis dari tanggal lahir jika dikosongkan</small>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <!-- Data Akademik -->
                        <div class="col-12 mt-3">
                            <h6 class="text-primary border-bottom pb-2 mb-3">Data Akademik</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select" name="kelas_id" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach($kelas as $kls)
                                        <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" id="editStatus" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="non_aktif">Non Aktif</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <!-- Data Kontak -->
                        <div class="col-12 mt-3">
                            <h6 class="text-primary border-bottom pb-2 mb-3">Data Kontak & Keluarga</h6>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Alamat <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat" rows="3" required></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="no_telepon" maxlength="15" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Ayah Kandung <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_ayah_kandung" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Ibu Kandung <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_ibu_kandung" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Wali</label>
                                <input type="text" class="form-control" name="nama_wali">
                                <small class="text-muted">Kosongkan jika tidak ada wali</small>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <!-- Data Login section - HAPUS SELURUH SECTION INI -->
                        <!-- HAPUS DARI BARIS INI:
                        <div class="col-12 mt-3">
                            <h6 class="text-primary border-bottom pb-2 mb-3">Data Login</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="username" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        SAMPAI BARIS INI -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanSiswa">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Siswa -->
<div class="modal fade" id="modalEditSiswa" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditSiswa">
                @csrf
                @method('PUT')
                <input type="hidden" name="siswa_id" id="editSiswaId">
                <div class="modal-body">
                    <div class="row">
                        <!-- Data Pribadi -->
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2 mb-3">Data Pribadi</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_lengkap" id="editNamaLengkap" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NISN <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nisn" id="editNisn" maxlength="20" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NIK <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nik" id="editNik" maxlength="20" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="tempat_lahir" id="editTempatLahir" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="tanggal_lahir" id="editTanggalLahir" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Umur</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="input-group">
                                            <input type="number" class="form-control" name="umur_tahun" id="editUmurTahun" min="0" max="100" placeholder="0">
                                            <span class="input-group-text">th</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="input-group">
                                            <input type="number" class="form-control" name="umur_bulan" id="editUmurBulan" min="0" max="11" placeholder="0">
                                            <span class="input-group-text">bln</span>
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted">Akan dihitung otomatis dari tanggal lahir jika dikosongkan</small>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" name="jenis_kelamin" id="editJenisKelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <!-- Data Akademik -->
                        <div class="col-12 mt-3">
                            <h6 class="text-primary border-bottom pb-2 mb-3">Data Akademik</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select" name="kelas_id" id="editKelasId" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach($kelas as $kls)
                                        <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" id="editStatus" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="non_aktif">Non Aktif</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <!-- Data Kontak & Keluarga -->
                        <div class="col-12 mt-3">
                            <h6 class="text-primary border-bottom pb-2 mb-3">Data Kontak & Keluarga</h6>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Alamat <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat" id="editAlamat" rows="3" required></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="no_telepon" id="editNoTelepon" maxlength="15" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Ayah Kandung <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_ayah_kandung" id="editNamaAyah" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Ibu Kandung <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_ibu_kandung" id="editNamaIbu" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Wali</label>
                                <input type="text" class="form-control" name="nama_wali" id="editNamaWali">
                                <small class="text-muted">Kosongkan jika tidak ada wali</small>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnUpdateSiswa">
                        <i class="fas fa-save"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



@endsection

@push('scripts')
<script>
// Enhanced Alert System
function showAlert(type, message, duration = 5000) {
    // Clear existing alerts
    $('#alertContainer').empty();

    let iconClass, alertClass;
    switch(type) {
        case 'success':
            iconClass = 'fas fa-check-circle';
            alertClass = 'alert-success';
            break;
        case 'danger':
        case 'error':
            iconClass = 'fas fa-exclamation-circle';
            alertClass = 'alert-danger';
            break;
        case 'warning':
            iconClass = 'fas fa-exclamation-triangle';
            alertClass = 'alert-warning';
            break;
        case 'info':
            iconClass = 'fas fa-info-circle';
            alertClass = 'alert-info';
            break;
        default:
            iconClass = 'fas fa-info-circle';
            alertClass = 'alert-info';
    }

    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="${iconClass} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;

    $('#alertContainer').html(alertHtml);

    // Scroll to top to show alert
    $('html, body').animate({ scrollTop: 0 }, 300);

    // Auto hide after specified duration
    if (duration > 0) {
        setTimeout(() => {
            $('.alert').fadeOut(500, function() {
                $(this).remove();
            });
        }, duration);
    }
}

// Enhanced success alert with sound (optional)
function showSuccessAlert(message) {
    showAlert('success', message);
}

// Enhanced error alert
function showErrorAlert(message) {
    showAlert('danger', message, 7000);
}

// Enhanced warning alert
function showWarningAlert(message) {
    showAlert('warning', message);
}

// Enhanced info alert
function showInfoAlert(message) {
    showAlert('info', message);
}

// GLOBAL FUNCTIONS - Harus berada di luar $(document).ready()
function editSiswa(id) {
    // Clear previous validation errors
    if (typeof clearValidationErrors === 'function') {
        clearValidationErrors();
    }

    // Show loading
    Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Fetch siswa data
    $.ajax({
        url: `/admin/siswa/${id}/edit`,
        type: 'GET',
        success: function(response) {
            Swal.close();

            // Populate form fields - Data Pribadi
            $('#editSiswaId').val(response.id);
            $('#editNamaLengkap').val(response.nama_lengkap);
            $('#editNisn').val(response.nisn);
            $('#editNik').val(response.nik);
            $('#editTempatLahir').val(response.tempat_lahir);
            $('#editTanggalLahir').val(response.tanggal_lahir);
            $('#editJenisKelamin').val(response.jenis_kelamin);

            // Umur - jika ada data umur, tampilkan, jika tidak akan dihitung otomatis
            if (response.umur) {
                $('#editUmurTahun').val(Math.floor(response.umur));
                $('#editUmurBulan').val(response.bulan || 0); // Gunakan nilai bulan dari database
            } else {
                $('#editUmurTahun').val('');
                $('#editUmurBulan').val('');
            }

            // Data Akademik
            $('#editKelasId').val(response.kelas_id);
            $('#editMataPelajaranId').val(response.mata_pelajaran_id);
            $('#editStatus').val(response.status || 'aktif');

            // Data Kontak & Keluarga
            $('#editAlamat').val(response.alamat);
            $('#editNoTelepon').val(response.no_telepon);
            $('#editNamaAyah').val(response.nama_ayah_kandung);
            $('#editNamaIbu').val(response.nama_ibu_kandung);
            $('#editNamaWali').val(response.nama_wali);

            // Show modal
            $('#modalEditSiswa').modal('show');
        },
        error: function(xhr) {
            Swal.close();
            console.error('Error:', xhr);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Gagal mengambil data siswa. Silakan coba lagi.',
                confirmButtonColor: '#d33'
            });
        }
    });
}

function deleteSiswa(id, nama) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: `Data siswa "${nama}" akan dihapus permanen!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Menghapus...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Send delete request
            $.ajax({
                url: `/admin/siswa/${id}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data siswa berhasil dihapus.',
                        confirmButtonColor: '#28a745'
                    }).then(() => {
                        // Reload page or refresh DataTable
                        location.reload();
                    });
                },
                error: function(xhr) {
                    console.error('Error:', xhr);
                    let errorMessage = 'Gagal menghapus data siswa.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: errorMessage,
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
}

// Function to print single PDF with alert
function printSinglePdf(id) {
    showInfoAlert('📄 Membuka file PDF...');
    window.open(`{{ url('admin/siswa/print') }}/${id}`, '_blank');

    // Clear info alert after a short delay
    setTimeout(() => {
        $('#alertContainer').empty();
    }, 2000);
}

// Function to print all PDF with alert
function printAllPdf() {
    showInfoAlert('📄 Membuka file PDF untuk semua data siswa...');
    window.open('{{ route("admin.siswa.print") }}', '_blank');

    // Clear info alert after a short delay
    setTimeout(() => {
        $('#alertContainer').empty();
    }, 2000);
}

// JavaScript untuk handling CRUD operations
$(document).ready(function() {
    // Initialize DataTable with responsive
    var table = $('#tableSiswa').DataTable({
        responsive: true,
        pageLength: 25,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        }
    });

    // Filter functionality
    // Search by student name
    $('#searchInput').on('keyup', function() {
        table.column(1).search(this.value).draw(); // Column 1 is "Nama Lengkap"
    });

    // Filter by class
    $('#filterKelas').on('change', function() {
        var selectedKelas = this.value;
        if (selectedKelas === '') {
            table.column(7).search('').draw(); // Column 7 is "Kelas"
        } else {
            // Get the class name from the selected option text
            var kelasName = $(this).find('option:selected').text();
            table.column(7).search(kelasName).draw();
        }
    });

    // Filter by status
    $('#filterStatus').on('change', function() {
        var selectedStatus = this.value;
        if (selectedStatus === '') {
            table.column(12).search('').draw(); // Column 12 is "Status"
        } else {
            // Convert to proper case for matching
            var statusText = selectedStatus === 'aktif' ? 'Aktif' : 'Non Aktif';
            table.column(12).search(statusText).draw();
        }
    });

    // Function untuk menampilkan validation errors
    function showValidationErrors(errors) {
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        // Show new errors
        $.each(errors, function(field, messages) {
            let input = $(`[name="${field}"]`);
            input.addClass('is-invalid');

            let errorHtml = '<div class="invalid-feedback">';
            $.each(messages, function(index, message) {
                errorHtml += message + '<br>';
            });
            errorHtml += '</div>';

            input.after(errorHtml);
        });
    }

    // Function untuk menampilkan validation errors pada form edit
    function showEditValidationErrors(errors) {
        // Clear previous errors
        $('#modalEditSiswa .is-invalid').removeClass('is-invalid');
        $('#modalEditSiswa .invalid-feedback').remove();

        // Show new errors
        $.each(errors, function(field, messages) {
            let input = $(`#modalEditSiswa [name="${field}"]`);
            input.addClass('is-invalid');

            let errorHtml = '<div class="invalid-feedback">';
            $.each(messages, function(index, message) {
                errorHtml += message + '<br>';
            });
            errorHtml += '</div>';

            input.after(errorHtml);
        });
    }

    // Function untuk clear validation errors - buat global
    window.clearValidationErrors = function() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
    };

    // Handle form submission untuk tambah siswa
    $('#formTambahSiswa').on('submit', function(e) {
        e.preventDefault();

        // Disable submit button to prevent double submission
        let submitBtn = $(this).find('button[type="submit"]');
        let originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Menyimpan...');

        let formData = new FormData(this);

        $.ajax({
            url: '{{ route("admin.siswa.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if(response.success) {
                    // Show success alert with SweetAlert2
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data siswa berhasil ditambahkan!',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        $('#modalTambahSiswa').modal('hide');
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Terjadi kesalahan saat menyimpan data.',
                        confirmButtonColor: '#d33'
                    });
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);

                if (xhr.status === 422) {
                    // Validation errors
                    let errors = xhr.responseJSON.errors;
                    showValidationErrors(errors);

                    Swal.fire({
                        icon: 'warning',
                        title: 'Validasi Error!',
                        text: 'Silakan periksa kembali data yang Anda masukkan.',
                        confirmButtonColor: '#ffc107'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan server. Silakan coba lagi.',
                        confirmButtonColor: '#d33'
                    });
                }
            },
            complete: function() {
                // Re-enable submit button
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Handle form submission untuk edit siswa
    $('#formEditSiswa').on('submit', function(e) {
        e.preventDefault();

        let submitBtn = $(this).find('button[type="submit"]');
        let originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Mengupdate...');

        let formData = new FormData(this);
        let siswaId = $('#editSiswaId').val();

        $.ajax({
            url: `/admin/siswa/${siswaId}`,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data siswa berhasil diupdate!',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        $('#modalEditSiswa').modal('hide');
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Terjadi kesalahan saat mengupdate data.',
                        confirmButtonColor: '#d33'
                    });
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    showEditValidationErrors(errors);

                    Swal.fire({
                        icon: 'warning',
                        title: 'Validasi Error!',
                        text: 'Silakan periksa kembali data yang Anda masukkan.',
                        confirmButtonColor: '#ffc107'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan server. Silakan coba lagi.',
                        confirmButtonColor: '#d33'
                    });
                }
            },
            complete: function() {
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Clear validation errors when modal is hidden
    $('#modalTambahSiswa').on('hidden.bs.modal', function() {
        clearValidationErrors();
    });

    $('#modalEditSiswa').on('hidden.bs.modal', function() {
        $('#modalEditSiswa .is-invalid').removeClass('is-invalid');
        $('#modalEditSiswa .invalid-feedback').remove();
    });

    // Auto-clear alerts when clicking outside or on close button
    $(document).on('click', '.alert .btn-close', function() {
        $(this).closest('.alert').fadeOut(300, function() {
            $(this).remove();
        });
    });

    // Function to calculate age from birth date
    function calculateAge(birthDate) {
        if (!birthDate) return { years: 0, months: 0 };

        const birth = new Date(birthDate);
        const today = new Date();

        let years = today.getFullYear() - birth.getFullYear();
        let months = today.getMonth() - birth.getMonth();

        if (months < 0) {
            years--;
            months += 12;
        }

        // Adjust if the day hasn't occurred yet this month
        if (today.getDate() < birth.getDate()) {
            months--;
            if (months < 0) {
                years--;
                months += 12;
            }
        }

        return { years: years, months: months };
    }

    // Auto-calculate age when birth date changes in add form
    $('input[name="tanggal_lahir"]').on('change', function() {
        const birthDate = $(this).val();
        if (birthDate) {
            const age = calculateAge(birthDate);
            $('input[name="umur_tahun"]').val(age.years);
            $('input[name="umur_bulan"]').val(age.months);
        }
    });

    // Auto-calculate age when birth date changes in edit form
    $('#editTanggalLahir').on('change', function() {
        const birthDate = $(this).val();
        if (birthDate) {
            const age = calculateAge(birthDate);
            $('#editUmurTahun').val(age.years);
            $('#editUmurBulan').val(age.months);
        }
    });
});
</script>
@endpush
