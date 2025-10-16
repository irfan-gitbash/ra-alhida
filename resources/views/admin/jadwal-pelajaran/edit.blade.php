@extends('layouts.app')

@section('title', 'Edit Jadwal Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i>
                        Edit Jadwal Pelajaran
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.jadwal-pelajaran.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <form id="jadwalForm" action="{{ route('admin.jadwal-pelajaran.update', $jadwalPelajaran->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="guru_id" class="form-label">Nama Guru <span class="text-danger">*</span></label>
                                    <select class="form-select" id="guru_id" name="guru_id" required>
                                        <option value="">Pilih Guru</option>
                                        @foreach($guru as $g)
                                        <option value="{{ $g->id }}" {{ old('guru_id', $jadwalPelajaran->guru_id) == $g->id ? 'selected' : '' }}>
                                            {{ $g->nama_lengkap }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('guru_id')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kelas_id" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                                    <select class="form-select" id="kelas_id" name="kelas_id" required>
                                        <option value="">Pilih Kelas</option>
                                        @foreach($kelas as $k)
                                        <option value="{{ $k->id }}" {{ old('kelas_id', $jadwalPelajaran->kelas_id) == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kelas }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('kelas_id')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                    <select class="form-select" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                        <option value="">Pilih Mata Pelajaran</option>
                                        @foreach($mataPelajaran as $mp)
                                        <option value="{{ $mp->id }}" {{ old('mata_pelajaran_id', $jadwalPelajaran->mata_pelajaran_id) == $mp->id ? 'selected' : '' }}>
                                            {{ $mp->nama_mapel }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('mata_pelajaran_id')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="waktu_mengajar_id" class="form-label">Waktu Pelajaran <span class="text-danger">*</span></label>
                                    <select class="form-select" id="waktu_mengajar_id" name="waktu_mengajar_id" required>
                                        <option value="">Pilih Waktu</option>
                                        @foreach($waktuMengajar as $wm)
                                        <option value="{{ $wm->id }}" {{ old('waktu_mengajar_id', $jadwalPelajaran->waktu_mengajar_id) == $wm->id ? 'selected' : '' }}>
                                            Jam {{ $wm->jam_ke }} ({{ $wm->waktu }})
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('waktu_mengajar_id')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hari" class="form-label">Hari <span class="text-danger">*</span></label>
                                    <select class="form-select" id="hari" name="hari" required>
                                        <option value="">Pilih Hari</option>
                                        <option value="senin" {{ old('hari', $jadwalPelajaran->hari) == 'senin' ? 'selected' : '' }}>Senin</option>
                                        <option value="selasa" {{ old('hari', $jadwalPelajaran->hari) == 'selasa' ? 'selected' : '' }}>Selasa</option>
                                        <option value="rabu" {{ old('hari', $jadwalPelajaran->hari) == 'rabu' ? 'selected' : '' }}>Rabu</option>
                                        <option value="kamis" {{ old('hari', $jadwalPelajaran->hari) == 'kamis' ? 'selected' : '' }}>Kamis</option>
                                        <option value="jumat" {{ old('hari', $jadwalPelajaran->hari) == 'jumat' ? 'selected' : '' }}>Jumat</option>
                                        <option value="sabtu" {{ old('hari', $jadwalPelajaran->hari) == 'sabtu' ? 'selected' : '' }}>Sabtu</option>
                                    </select>
                                    @error('hari')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal', $jadwalPelajaran->tanggal->format('Y-m-d')) }}" required>
                                    @error('tanggal')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="tahun" name="tahun" min="2020" max="2030" value="{{ old('tahun', $jadwalPelajaran->tahun) }}" required>
                                    @error('tahun')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="bulan" class="form-label">Bulan <span class="text-danger">*</span></label>
                                    <select class="form-select" id="bulan" name="bulan" required>
                                        <option value="">Pilih Bulan</option>
                                        <option value="1" {{ old('bulan', $jadwalPelajaran->bulan) == '1' ? 'selected' : '' }}>Januari</option>
                                        <option value="2" {{ old('bulan', $jadwalPelajaran->bulan) == '2' ? 'selected' : '' }}>Februari</option>
                                        <option value="3" {{ old('bulan', $jadwalPelajaran->bulan) == '3' ? 'selected' : '' }}>Maret</option>
                                        <option value="4" {{ old('bulan', $jadwalPelajaran->bulan) == '4' ? 'selected' : '' }}>April</option>
                                        <option value="5" {{ old('bulan', $jadwalPelajaran->bulan) == '5' ? 'selected' : '' }}>Mei</option>
                                        <option value="6" {{ old('bulan', $jadwalPelajaran->bulan) == '6' ? 'selected' : '' }}>Juni</option>
                                        <option value="7" {{ old('bulan', $jadwalPelajaran->bulan) == '7' ? 'selected' : '' }}>Juli</option>
                                        <option value="8" {{ old('bulan', $jadwalPelajaran->bulan) == '8' ? 'selected' : '' }}>Agustus</option>
                                        <option value="9" {{ old('bulan', $jadwalPelajaran->bulan) == '9' ? 'selected' : '' }}>September</option>
                                        <option value="10" {{ old('bulan', $jadwalPelajaran->bulan) == '10' ? 'selected' : '' }}>Oktober</option>
                                        <option value="11" {{ old('bulan', $jadwalPelajaran->bulan) == '11' ? 'selected' : '' }}>November</option>
                                        <option value="12" {{ old('bulan', $jadwalPelajaran->bulan) == '12' ? 'selected' : '' }}>Desember</option>
                                    </select>
                                    @error('bulan')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="aktif" {{ old('status', $jadwalPelajaran->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="non_aktif" {{ old('status', $jadwalPelajaran->status) == 'non_aktif' ? 'selected' : '' }}>Non Aktif</option>
                                    </select>
                                    @error('status')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $jadwalPelajaran->keterangan) }}</textarea>
                                    @error('keterangan')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Daftar Siswa berdasarkan Kelas -->
                        <div id="siswaContainer" style="{{ $jadwalPelajaran->kelas_id ? '' : 'display: none;' }}">
                            <hr>
                            <h6><i class="fas fa-users"></i> Daftar Siswa di Kelas Ini:</h6>
                            <div id="siswaList" class="row">
                                @if($jadwalPelajaran->kelas_id)
                                    @foreach($jadwalPelajaran->getSiswaByKelas() as $s)
                                    <div class="col-md-6 col-lg-4 mb-2">
                                        <div class="card card-body py-2">
                                            <small><i class="fas fa-user"></i> {{ $s->nama_lengkap }}</small>
                                        </div>
                                    </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="{{ route('admin.jadwal-pelajaran.index') }}" class="btn btn-secondary">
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
    // Handle kelas change to load siswa
    $('#kelas_id').on('change', function() {
        const kelasId = $(this).val();
        if (kelasId) {
            $.ajax({
                url: '{{ route("admin.jadwal-pelajaran.get-siswa-by-kelas") }}',
                method: 'GET',
                data: { kelas_id: kelasId },
                success: function(response) {
                    if (response.success) {
                        let siswaHtml = '';
                        response.data.forEach(siswa => {
                            siswaHtml += `
                                <div class="col-md-6 col-lg-4 mb-2">
                                    <div class="card card-body py-2">
                                        <small><i class="fas fa-user"></i> ${siswa.nama_lengkap}</small>
                                    </div>
                                </div>
                            `;
                        });
                        $('#siswaList').html(siswaHtml);
                        $('#siswaContainer').show();
                    }
                },
                error: function() {
                    $('#siswaContainer').hide();
                }
            });
        } else {
            $('#siswaContainer').hide();
        }
    });

    // Auto set bulan berdasarkan tanggal
    $('#tanggal').on('change', function() {
        const tanggal = new Date($(this).val());
        if (tanggal) {
            const bulan = tanggal.getMonth() + 1;
            const tahun = tanggal.getFullYear();
            $('#bulan').val(bulan);
            $('#tahun').val(tahun);
        }
    });

    // Handle form submission
    $('#jadwalForm').on('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Mengupdate...');
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '{{ route("admin.jadwal-pelajaran.index") }}';
                    });
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = xhr.responseJSON.message || 'Terjadi kesalahan';
                
                if (errors) {
                    errorMessage += ':\n';
                    Object.keys(errors).forEach(key => {
                        errorMessage += '- ' + errors[key][0] + '\n';
                    });
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: errorMessage
                });
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
});
</script>
@endpush