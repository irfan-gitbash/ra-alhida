@extends('layouts.landing')

@section('title', 'TK RA AL-HIDA - Kami Membantu Anak-Anak Anda Terhubung Lebih Baik')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1 class="hero-title">Kami Membantu Anak-Anak Anda Terhubung Lebih Baik</h1>
                    <p class="hero-subtitle">
                        TK RA AL-HIDA menghadirkan pendekatan pembelajaran yang inovatif dan menyenangkan,
                        membantu anak-anak mengembangkan potensi terbaik mereka melalui program pendidikan
                        yang berkualitas dan berakhlak mulia.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('landing.programs') }}" class="btn btn-primary">
                            <i class="fas fa-rocket me-2"></i>Daftar Sekarang
                        </a>
                        <a href="{{ route('landing.about') }}" class="btn btn-outline-primary">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image position-relative">
                    <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                         alt="Anak-anak TK RA AL-HIDA" class="img-fluid">

                    <!-- Floating Cards -->
                    <div class="floating-card card-1">
                        <div class="d-flex align-items-center mb-2">
                            <img src="https://images.unsplash.com/photo-1544717297-fa95b6ee9643?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80"
                                 alt="Student" class="rounded-circle me-2" width="40" height="40">
                            <div>
                                <h6 class="mb-0 fs-6">Lana Steiner</h6>
                                <small class="text-muted">Siswa Berprestasi</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Progress</span>
                            <span class="text-primary small fw-bold">95%</span>
                        </div>
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-primary" style="width: 95%"></div>
                        </div>
                    </div>

                    <div class="floating-card card-2">
                        <div class="d-flex align-items-center mb-2">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80"
                                 alt="Student" class="rounded-circle me-2" width="40" height="40">
                            <div>
                                <h6 class="mb-0 fs-6">Ahmad Fadhil</h6>
                                <small class="text-muted">Hafidz Cilik</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Hafalan</span>
                            <span class="text-success small fw-bold">Juz 30</span>
                        </div>
                    </div>

                    <div class="floating-card card-3">
                        <div class="text-center">
                            <div class="feature-icon mx-auto mb-2" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <h6 class="mb-1 fs-6">Juara 1</h6>
                            <small class="text-muted">Lomba Mewarnai</small>
                        </div>
                    </div>

                    <!-- Floating Badges -->
                    <div class="badge-floating" style="top: 10%; left: -20px;">
                        <i class="fas fa-star me-1"></i>Best Education
                    </div>

                    <div class="badge-floating" style="bottom: 15%; left: -30px; background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="fas fa-award me-1"></i>Terakreditasi A
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Winning Program Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Program Unggulan Kami</h2>
            <p class="text-muted fs-5 mx-auto" style="max-width: 600px;">
                Program pendidikan terbaik yang dirancang khusus untuk mengembangkan potensi anak secara optimal
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-quran"></i>
                    </div>
                    <h4 class="mb-3">Tahfidz Al-Quran</h4>
                    <p class="text-muted">
                        Program menghafal Al-Quran dengan metode yang menyenangkan dan mudah dipahami anak-anak,
                        dibimbing oleh guru tahfidz berpengalaman.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-primary">Juz 30</span>
                        <span class="badge bg-success">Metode Fun</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h4 class="mb-3">Seni & Kreativitas</h4>
                    <p class="text-muted">
                        Mengembangkan bakat seni, musik, dan kreativitas anak melalui berbagai kegiatan
                        yang menyenangkan dan edukatif untuk melatih motorik halus.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-warning">Melukis</span>
                        <span class="badge bg-info">Musik</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="mb-3">Karakter Building</h4>
                    <p class="text-muted">
                        Membangun karakter Islami, kepercayaan diri, dan kemampuan bersosialisasi
                        yang baik dengan teman sebaya dan lingkungan sekitar.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-success">Akhlak</span>
                        <span class="badge bg-primary">Sosial</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h4 class="mb-3">Kognitif & Logika</h4>
                    <p class="text-muted">
                        Stimulasi perkembangan kognitif melalui permainan edukatif, puzzle,
                        dan aktivitas yang melatih daya pikir dan logika anak.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-info">Puzzle</span>
                        <span class="badge bg-warning">Logika</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-running"></i>
                    </div>
                    <h4 class="mb-3">Fisik & Motorik</h4>
                    <p class="text-muted">
                        Pengembangan kemampuan motorik kasar dan halus melalui olahraga, senam,
                        dan aktivitas fisik yang terstruktur dan menyenangkan.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-danger">Olahraga</span>
                        <span class="badge bg-success">Senam</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h4 class="mb-3">Bahasa & Komunikasi</h4>
                    <p class="text-muted">
                        Pembelajaran bahasa Indonesia, Arab, dan Inggris dasar untuk mempersiapkan
                        anak menghadapi era global dengan komunikasi yang baik.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-primary">Indonesia</span>
                        <span class="badge bg-success">Arab</span>
                        <span class="badge bg-info">English</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Summer Camp Section -->
<section class="summer-camp-section py-5">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="pe-lg-5">
                    <h2 class="text-white mb-4" style="font-size: 2.5rem; font-weight: 700;">
                        Program Liburan Terbaik yang Diselenggarakan oleh TK RA AL-HIDA untuk Anak-Anak Cerdas
                    </h2>
                    <p class="text-light mb-4 fs-5">
                        Program liburan kami dirancang khusus untuk memberikan pengalaman belajar yang menyenangkan
                        selama masa liburan. Anak-anak akan belajar sambil bermain dengan berbagai aktivitas menarik
                        yang mengembangkan kreativitas, keterampilan sosial, dan karakter Islami mereka.
                    </p>

                    <!-- Stats Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="stats-card">
                                <h4 class="text-white mb-1">150+</h4>
                                <small class="text-light">Siswa Aktif</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stats-card">
                                <h4 class="text-white mb-1">25+</h4>
                                <small class="text-light">Guru Berpengalaman</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stats-card">
                                <h4 class="text-white mb-1">10+</h4>
                                <small class="text-light">Program Unggulan</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stats-card">
                                <h4 class="text-white mb-1">B</h4>
                                <small class="text-light">Akreditasi</small>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('landing.programs') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-info-circle me-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center position-relative">
                    <img src="https://images.unsplash.com/photo-1544717297-fa95b6ee9643?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                         alt="Program Liburan TK RA AL-HIDA" class="img-fluid rounded-3">

                    <!-- Floating Achievement Badge -->
                    <div class="position-absolute top-0 end-0 bg-warning text-dark p-3 rounded-circle" style="margin: 20px;">
                        <i class="fas fa-trophy fs-4"></i>
                    </div>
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
                <h2 class="mb-4" style="font-size: 2.5rem; font-weight: 700;">
                    Siap Bergabung dengan Keluarga Besar TK RA AL-HIDA?
                </h2>
                <p class="mb-4 fs-5">
                    Daftarkan anak Anda sekarang dan berikan pendidikan terbaik untuk masa depan yang cerah!
                    Kami siap membantu mengembangkan potensi terbaik anak Anda.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('landing.contact') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-phone me-2"></i>Hubungi Kami
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-user me-2"></i>Portal Siswa
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
