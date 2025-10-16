@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Penilaian</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <!-- Proses Input Nilai Form -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Proses Input Nilai</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.penilaian.store') }}" method="POST" id="penilaianForm">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
                                        <select class="form-select @error('mata_pelajaran_id') is-invalid @enderror" 
                                                id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                            <option value="">-- Mata Pelajaran --</option>
                                            @foreach($mataPelajaran as $mp)
                                                <option value="{{ $mp->id }}" {{ old('mata_pelajaran_id') == $mp->id ? 'selected' : '' }}>
                                                    {{ $mp->nama_mapel }} ({{ $mp->kode_mapel }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('mata_pelajaran_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <label for="kelas_id" class="form-label">Kelas</label>
                                        <select class="form-select" id="kelas_id" required>
                                            <option value="">-- Kelas --</option>
                                            @foreach($kelas as $k)
                                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <label for="jenis_penilaian" class="form-label">Kategori</label>
                                        <select class="form-select @error('jenis_penilaian') is-invalid @enderror" 
                                                id="jenis_penilaian" name="jenis_penilaian" required>
                                            <option value="">-- Kategori --</option>
                                            @foreach($kategoriNilai as $kn)
                                                <option value="{{ $kn->kode_kategori }}" {{ old('jenis_penilaian') == $kn->kode_kategori ? 'selected' : '' }}>
                                                    {{ $kn->deskripsi }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('jenis_penilaian')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-success d-block" id="tampilkanBtn">
                                            Tampilkan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Siswa List for Input -->
                    <div class="card mb-4" id="siswaCard" style="display: none;">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Input Nilai Siswa</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Siswa</th>
                                            <th>Nilai</th>
                                            <th>Catatan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="siswaTableBody">
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Data Penilaian Table -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Data Penilaian</h5>
                            <a href="{{ route('admin.penilaian.pdf') }}" class="btn btn-danger btn-sm" target="_blank">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Siswa</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Kategori</th>
                                            <th>Nilai</th>
                                            <th>Grade</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($penilaian as $index => $p)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $p->siswa->nama_lengkap }}</td>
                                                <td>{{ $p->mataPelajaran->nama_mapel ?? '-' }}</td>
                                                <td>{{ $p->jenis_penilaian }}</td>
                                                <td>{{ $p->nilai }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $p->grade == 'A' ? 'success' : ($p->grade == 'B' ? 'primary' : ($p->grade == 'C' ? 'warning' : 'danger')) }}">
                                                        {{ $p->grade }}
                                                    </span>
                                                </td>
                                                <td>{{ $p->tanggal_penilaian->format('d/m/Y') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.penilaian.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <form action="{{ route('admin.penilaian.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus nilai ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center">Tidak ada data penilaian</td>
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
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kelasSelect = document.getElementById('kelas_id');
    const tampilkanBtn = document.getElementById('tampilkanBtn');
    const siswaCard = document.getElementById('siswaCard');
    const siswaTableBody = document.getElementById('siswaTableBody');
    
    tampilkanBtn.addEventListener('click', function() {
        const kelasId = kelasSelect.value;
        const mataPelajaranId = document.getElementById('mata_pelajaran_id').value;
        const jenisPenilaian = document.getElementById('jenis_penilaian').value;
        
        if (!kelasId || !mataPelajaranId || !jenisPenilaian) {
            alert('Harap pilih semua field terlebih dahulu!');
            return;
        }
        
        // Fetch siswa by kelas
        fetch(`{{ route('admin.get-siswa-by-kelas') }}?kelas_id=${kelasId}`)
            .then(response => response.json())
            .then(data => {
                siswaTableBody.innerHTML = '';
                data.forEach((siswa, index) => {
                    const row = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${siswa.nama_lengkap}</td>
                            <td>
                                <input type="number" class="form-control" name="nilai_${siswa.id}" min="0" max="100" step="0.01">
                            </td>
                            <td>
                                <input type="text" class="form-control" name="catatan_${siswa.id}">
                            </td>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm" onclick="simpanNilai(${siswa.id})">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </td>
                        </tr>
                    `;
                    siswaTableBody.innerHTML += row;
                });
                siswaCard.style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil data siswa');
            });
    });
});

function simpanNilai(siswaId) {
    const nilai = document.querySelector(`input[name="nilai_${siswaId}"]`).value;
    const catatan = document.querySelector(`input[name="catatan_${siswaId}"]`).value;
    const mataPelajaranId = document.getElementById('mata_pelajaran_id').value;
    const jenisPenilaian = document.getElementById('jenis_penilaian').value;
    
    if (!nilai) {
        alert('Harap masukkan nilai!');
        return;
    }
    
    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.penilaian.store") }}';
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    form.innerHTML = `
        <input type="hidden" name="_token" value="${csrfToken}">
        <input type="hidden" name="siswa_id" value="${siswaId}">
        <input type="hidden" name="mata_pelajaran_id" value="${mataPelajaranId}">
        <input type="hidden" name="jenis_penilaian" value="${jenisPenilaian}">
        <input type="hidden" name="nilai" value="${nilai}">
        <input type="hidden" name="catatan" value="${catatan}">
    `;
    
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection