@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Penilaian</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.penilaian.update', $penilaian->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
                                    <select class="form-select @error('mata_pelajaran_id') is-invalid @enderror" 
                                            id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                        <option value="">-- Pilih Mata Pelajaran --</option>
                                        @foreach($mataPelajaran as $mp)
                                            <option value="{{ $mp->id }}" {{ $penilaian->mata_pelajaran_id == $mp->id ? 'selected' : '' }}>
                                                {{ $mp->nama_mapel }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('mata_pelajaran_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="siswa_id" class="form-label">Siswa</label>
                                    <select class="form-select @error('siswa_id') is-invalid @enderror" 
                                            id="siswa_id" name="siswa_id" required>
                                        @foreach($siswa as $s)
                                            <option value="{{ $s->id }}" {{ $penilaian->siswa_id == $s->id ? 'selected' : '' }}>
                                                {{ $s->nama_lengkap }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('siswa_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_penilaian" class="form-label">Kategori Penilaian</label>
                                    <select class="form-select @error('jenis_penilaian') is-invalid @enderror" 
                                            id="jenis_penilaian" name="jenis_penilaian" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategoriNilai as $kn)
                                            <option value="{{ $kn->kode_kategori }}" {{ $penilaian->jenis_penilaian == $kn->kode_kategori ? 'selected' : '' }}>
                                                {{ $kn->deskripsi }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('jenis_penilaian')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nilai" class="form-label">Nilai</label>
                                    <input type="number" class="form-control @error('nilai') is-invalid @enderror" 
                                           id="nilai" name="nilai" value="{{ old('nilai', $penilaian->nilai) }}" 
                                           min="0" max="100" step="0.01" required>
                                    @error('nilai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" name="catatan" rows="3">{{ old('catatan', $penilaian->catatan) }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.penilaian.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection