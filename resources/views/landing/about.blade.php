@extends('layouts.landing')

@section('title', 'Tentang Kami - TK RA AL-HIDA')

@section('content')
<!-- Hero Section -->
<section class="py-5 mt-5" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-dark mb-4">Tentang RA AL-HIDA</h1>
                <p class="lead text-muted mb-4">
                    Taman Kanak-kanak Raudhatul Athfal AL-HIDA adalah lembaga pendidikan Islam yang berkomitmen
                    untuk memberikan pendidikan terbaik bagi anak-anak usia dini dengan menggabungkan
                    kurikulum nasional dan nilai-nilai Islam.
                </p>
                <div class="d-flex gap-3">
                    <div class="text-center">
                        <h3 class="text-primary fw-bold mb-1">15+</h3>
                        <small class="text-muted">Tahun Pengalaman</small>
                    </div>
                    <div class="text-center">
                        <h3 class="text-primary fw-bold mb-1">150+</h3>
                        <small class="text-muted">Siswa Aktif</small>
                    </div>
                    <div class="text-center">
                        <h3 class="text-primary fw-bold mb-1">25+</h3>
                        <small class="text-muted">Tenaga Pendidik</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1497486751825-1233686d5d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                         alt="Gedung TK RA AL-HIDA" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="feature-card h-100">
                    <div class="feature-icon mx-auto mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="text-center mb-4">Visi Kami</h3>
                    <p class="text-center text-muted">
                        Program dan kegiatan sekolah harus merujuk pada Visi yang telah ditetapkan
                        berdasarkan analisis konteks RA AL HIDA Tahun pelajaran 2025 - 2026. Visi bukan
                        hanya sekadar tulisan tanpa dipahami maknanya. Untuk menginternalisasi visi pada
                        setiap warga sekolah, maka visi perlu disosialisasikan secara berkala. Tanpa
                        pemahaman terhadap visi, maka kegiatan yang dijalankan menjadi tidak terarah.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="feature-card h-100">
                    <div class="feature-icon mx-auto mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="text-center mb-4">Misi Kami</h3>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Menumbuhkan kecerdasan anak suai dini</li>
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Melatih kemandirian dan kepercayaan diri peserta didik </li>
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Membantu mengembangkan sikap beragama dan pemahaman beragama sejak dini </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                     alt="Sejarah TK RA AL-HIDA" class="img-fluid rounded-3 shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">Sejarah Singkat</h2>
                <p class="text-muted mb-4">
                   Tujuan Sistem Pendidikan Nasional sebagaimana dalam Undang-Undang Nomor 20
                    Tahun 2003 tentang Sistem Pendidikan Nasional adalah untuk mengembangkan potensi
                    pelajar agar menjadi manusia yang beriman dan bertakwa kepada Tuhan Yang Maha Esa,
                    berakhlak mulia, sehat, berilmu, cakap, kreatif, mandiri, dan menjadi warga negara yang
                    demokratis serta bertanggung jawab. Dimana ada sistem pendidikan, disitu terdapat
                    kurikulum sebagai sebuah rancangan pendidikan mempunyai kedudukan yang sangat
                    strategis dalam seluruh aspek kegiatan pendidikan
                </p>
                <p class="text-muted mb-4">
                    Dengan dukungan tenaga pendidik yang profesional dan berpengalaman,
                    TK RA AL-HIDA terus berinovasi dalam metode pembelajaran untuk menghasilkan
                    lulusan yang siap melanjutkan ke jenjang pendidikan selanjutnya.
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 bg-white rounded shadow-sm">
                            <h4 class="text-primary mb-1">1992</h4>
                            <small class="text-muted">Tahun Berdiri</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-white rounded shadow-sm">
                            <h4 class="text-primary mb-1">B</h4>
                            <small class="text-muted">Akreditasi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Keunggulan TK RA AL-HIDA</h2>
            <p class="text-muted fs-5 mx-auto" style="max-width: 600px;">
                Berbagai keunggulan yang menjadikan TK RA AL-HIDA pilihan terbaik untuk pendidikan anak Anda
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h4 class="mb-3">Tenaga Pendidik Profesional</h4>
                    <p class="text-muted">
                        Guru-guru berpengalaman dan berkualifikasi S1 PAUD/PGRA yang memahami
                        perkembangan anak usia dini dengan baik.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-building"></i>
                    </div>
                    <h4 class="mb-3">Fasilitas Lengkap</h4>
                    <p class="text-muted">
                        Ruang kelas ber-AC, playground, perpustakaan, ruang seni, dan fasilitas
                        penunjang pembelajaran lainnya yang modern dan aman.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h4 class="mb-3">Kurikulum Terintegrasi</h4>
                    <p class="text-muted">
                        Menggabungkan kurikulum nasional dengan kurikulum Islam untuk
                        mengembangkan aspek kognitif, afektif, dan psikomotorik anak.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4 class="mb-3">Pendidikan Karakter</h4>
                    <p class="text-muted">
                        Menanamkan nilai-nilai akhlak mulia, kejujuran, tanggung jawab,
                        dan kemandirian sejak dini melalui pembiasaan sehari-hari.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="mb-3">Kelas Kecil</h4>
                    <p class="text-muted">
                        Rasio guru dan siswa 1:10 untuk memastikan setiap anak mendapat
                        perhatian dan bimbingan yang optimal dalam proses pembelajaran.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4 class="mb-3">Lingkungan Aman</h4>
                    <p class="text-muted">
                        Keamanan 24 jam, CCTV di setiap ruangan, dan protokol kesehatan
                        yang ketat untuk menjamin keselamatan dan kesehatan anak.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tim Pengajar Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Tim Pengajar Kami</h2>
            <p class="text-muted fs-5 mx-auto" style="max-width: 600px;">
                Tenaga pendidik profesional yang berdedikasi untuk memberikan yang terbaik bagi anak-anak
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <h5 class="mb-2">Wantini, S. Pd.I</h5>
                    <p class="text-primary mb-2">Kepala Sekolah</p>
                    <p class="text-muted small">S1</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <h5 class="mb-2">Ruri Nurmalia</h5>
                    <p class="text-primary mb-2">Operator</p>
                    <p class="text-muted small">S1</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <h5 class="mb-2">Isti Yuliana, S.Pd</h5>
                    <p class="text-primary mb-2">Guru Kelas RA</p>
                    <p class="text-muted small">S1</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <h5 class="mb-2">Siti Luthfiah, S.Pd</h5>
                    <p class="text-primary mb-2">Guru Kelas RA</p>
                    <p class="text-muted small">S1</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Prestasi Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Prestasi & Penghargaan</h2>
            <p class="text-muted fs-5 mx-auto" style="max-width: 600px;">
                Berbagai prestasi yang telah diraih sebagai bukti kualitas pendidikan kami
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background: linear-gradient(135deg, #fbbf24, #f59e0b);">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h5 class="mb-2">Juara 1 Lomba Mewarnai</h5>
                    <p class="text-muted small">Tingkat Kecamatan 2023</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h5 class="mb-2">Sekolah Sehat Terbaik</h5>
                    <p class="text-muted small">Dinas Kesehatan 2023</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                        <i class="fas fa-star"></i>
                    </div>
                    <h5 class="mb-2">Akreditasi A</h5>
                    <p class="text-muted small">Badan Akreditasi Nasional 2022</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
    <div class="container text-center text-white">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="mb-4">Bergabunglah dengan Keluarga Besar TK RA AL-HIDA</h2>
                <p class="mb-4 fs-5">
                    Berikan pendidikan terbaik untuk anak Anda bersama kami.
                    Hubungi kami untuk informasi lebih lanjut atau kunjungi langsung sekolah kami.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('landing.contact') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-phone me-2"></i>Hubungi Kami
                    </a>
                    <a href="{{ route('landing.programs') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-info-circle me-2"></i>Lihat Program
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
