<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="edit_judul_materi" class="form-label">Judul Materi <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_judul_materi" name="judul_materi" value="{{ $materi->judul_materi }}" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="edit_mata_pelajaran_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
            <select class="form-select" id="edit_mata_pelajaran_id" name="mata_pelajaran_id" required>
                <option value="">Pilih Mata Pelajaran</option>
                @foreach($mataPelajaran as $mapel)
                    <option value="{{ $mapel->id }}" {{ $materi->mata_pelajaran_id == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->nama_mapel }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="edit_guru_id" class="form-label">Nama Guru <span class="text-danger">*</span></label>
            <select class="form-select" id="edit_guru_id" name="guru_id" required>
                <option value="">Pilih Guru</option>
                @foreach($guru as $g)
                    <option value="{{ $g->id }}" {{ $materi->guru_id == $g->id ? 'selected' : '' }}>
                        {{ $g->nama_lengkap }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="edit_kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
            <select class="form-select" id="edit_kelas_id" name="kelas_id" required>
                <option value="">Pilih Kelas</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ $materi->kelas_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="edit_deskripsi" class="form-label">Deskripsi</label>
    <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3">{{ $materi->deskripsi }}</textarea>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="edit_file_pdf" class="form-label">File PDF</label>
            @if($materi->file_pdf)
                <div class="mb-2">
                    <small class="text-muted">File saat ini: </small>
                    <a href="{{ $materi->file_pdf_url }}" target="_blank" class="text-primary">{{ $materi->file_pdf }}</a>
                </div>
            @endif
            <input type="file" class="form-control" id="edit_file_pdf" name="file_pdf" accept=".pdf">
            <small class="text-muted">Maksimal 10MB. Kosongkan jika tidak ingin mengubah.</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="edit_gambar" class="form-label">Gambar</label>
            @if($materi->gambar)
                <div class="mb-2">
                    <small class="text-muted">File saat ini: </small>
                    <a href="{{ $materi->gambar_url }}" target="_blank" class="text-primary">{{ $materi->gambar }}</a>
                </div>
            @endif
            <input type="file" class="form-control" id="edit_gambar" name="gambar" accept="image/*">
            <small class="text-muted">Maksimal 5MB. Kosongkan jika tidak ingin mengubah.</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="edit_youtube_url" class="form-label">URL YouTube</label>
            <input type="url" class="form-control" id="edit_youtube_url" name="youtube_url" value="{{ $materi->youtube_url }}" placeholder="https://www.youtube.com/watch?v=...">
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Pilih Siswa</label>
    <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="edit_select_all_siswa">
        <label class="form-check-label" for="edit_select_all_siswa">
            <strong>Pilih Semua Siswa</strong>
        </label>
    </div>
    <div id="edit_siswa_list" class="border p-3" style="max-height: 200px; overflow-y: auto;">
        @foreach($siswa as $s)
        <div class="form-check">
            <input class="form-check-input edit-siswa-checkbox" type="checkbox" value="{{ $s->id }}" id="edit_siswa_{{ $s->id }}"
                {{ $materi->siswa->contains($s->id) ? 'checked' : '' }}>
            <label class="form-check-label" for="edit_siswa_{{ $s->id }}">
                {{ $s->nama_lengkap }} - {{ $s->kelas->nama_kelas ?? 'Tanpa Kelas' }}
            </label>
        </div>
        @endforeach
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="edit_tanggal_dibuat" class="form-label">Tanggal Dibuat <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="edit_tanggal_dibuat" name="tanggal_dibuat" value="{{ $materi->tanggal_dibuat->format('Y-m-d') }}" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
            <select class="form-select" id="edit_status" name="status" required>
                <option value="aktif" {{ $materi->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="non_aktif" {{ $materi->status == 'non_aktif' ? 'selected' : '' }}>Non Aktif</option>
            </select>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Select all siswa checkbox for edit form
    $('#edit_select_all_siswa').change(function() {
        $('.edit-siswa-checkbox').prop('checked', $(this).is(':checked'));
    });

    // Update select all checkbox state based on individual checkboxes
    $('.edit-siswa-checkbox').change(function() {
        const totalCheckboxes = $('.edit-siswa-checkbox').length;
        const checkedCheckboxes = $('.edit-siswa-checkbox:checked').length;
        $('#edit_select_all_siswa').prop('checked', totalCheckboxes === checkedCheckboxes);
    });

    // Set initial state of select all checkbox
    const totalCheckboxes = $('.edit-siswa-checkbox').length;
    const checkedCheckboxes = $('.edit-siswa-checkbox:checked').length;
    $('#edit_select_all_siswa').prop('checked', totalCheckboxes === checkedCheckboxes);

    // Handle edit form submission
    $('#editMateriForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let materiId = $('#edit_materi_id').val();
        
        // Collect selected siswa
        let siswaIds = [];
        $('.edit-siswa-checkbox:checked').each(function() {
            siswaIds.push($(this).val());
        });
        
        siswaIds.forEach(function(id) {
            formData.append('siswa_ids[]', id);
        });

        $.ajax({
            url: `/admin/materi/${materiId}`,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#editMateriModal').modal('hide');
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
</script>