@extends('layouts.landing')

@section('title', 'Kontak - TK RA AL-HIDA')

@section('content')
<!-- Hero Section -->
<section class="hero-section bg-gradient-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Hubungi Kami</h1>
                <p class="lead mb-4">Kami siap membantu Anda dengan informasi lebih lanjut tentang RA AL-HIDA. Jangan ragu untuk menghubungi kami!</p>
                <div class="d-flex gap-3">
                    <a href="#contact-info" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-phone me-2"></i>Hubungi Sekarang
                    </a>
                    <a href="#maps" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-map-marker-alt me-2"></i>Lihat Lokasi
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image text-center">
                    <i class="fas fa-envelope-open-text" style="font-size: 200px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Section -->
<section id="contact-info" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold mb-3">Informasi Kontak</h2>
                <p class="text-muted">Berikut adalah berbagai cara untuk menghubungi TK RA AL-HIDA</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Alamat -->
            <div class="col-md-6 col-lg-3">
                <div class="contact-card h-100 p-4 text-center border rounded-3 shadow-sm">
                    <div class="contact-icon mb-3">
                        <i class="fas fa-map-marker-alt text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Alamat</h5>
                    <p class="text-muted mb-0">
                      Jl. Surilang No.56, RT.8/RW.1, Gedong, Kec. Ps. Rebo, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13760
                    </p>
                </div>
            </div>

            <!-- Telepon -->
            <div class="col-md-6 col-lg-3">
                <div class="contact-card h-100 p-4 text-center border rounded-3 shadow-sm">
                    <div class="contact-icon mb-3">
                        <i class="fas fa-phone text-success" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Telepon</h5>
                    <p class="text-muted mb-2">
                        <strong>Kantor:</strong><br>
                        <a href="tel:+622287654321" class="text-decoration-none">(022) 8765-4321</a>
                    </p>
                    <p class="text-muted mb-0">
                        <strong>WhatsApp:</strong><br>
                        <a href="https://wa.me/6281234567890" class="text-decoration-none" target="_blank">+62 812-3456-7890</a>
                    </p>
                </div>
            </div>

            <!-- Email -->
            <div class="col-md-6 col-lg-3">
                <div class="contact-card h-100 p-4 text-center border rounded-3 shadow-sm">
                    <div class="contact-icon mb-3">
                        <i class="fas fa-envelope text-info" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Email</h5>
                    <p class="text-muted mb-2">
                        <strong>Umum:</strong><br>
                        <a href="mailto:info@tkraalhida.sch.id" class="text-decoration-none">info@tkraalhida.sch.id</a>
                    </p>
                    <p class="text-muted mb-0">
                        <strong>Pendaftaran:</strong><br>
                        <a href="mailto:daftar@tkraalhida.sch.id" class="text-decoration-none">daftar@tkraalhida.sch.id</a>
                    </p>
                </div>
            </div>

            <!-- Jam Operasional -->
            <div class="col-md-6 col-lg-3">
                <div class="contact-card h-100 p-4 text-center border rounded-3 shadow-sm">
                    <div class="contact-icon mb-3">
                        <i class="fas fa-clock text-warning" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Jam Operasional</h5>
                    <p class="text-muted mb-2">
                        <strong>Senin - Jumat:</strong><br>
                        07:00 - 16:00 WIB
                    </p>
                    <p class="text-muted mb-0">
                        <strong>Sabtu:</strong><br>
                        07:00 - 12:00 WIB
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Maps Section -->
<section id="maps" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold mb-3">Lokasi Kami</h2>
                <p class="text-muted">Temukan lokasi TK RA AL-HIDA dengan mudah melalui peta di bawah ini</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="map-container rounded-3 overflow-hidden shadow">
                    <!-- Google Maps Embed -->
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.7264230316127!2d106.8538086683857!3d-6.299634447679679!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ed8730969697%3A0xcb51ac53ca261dc4!2sJl.%20Surilang%20No.56%2C%20RT.8%2FRW.1%2C%20Gedong%2C%20Kec.%20Ps.%20Rebo%2C%20Kota%20Jakarta%20Timur%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2013760!5e0!3m2!1sen!2sid!4v1757848267208!5m2!1sen!2sid"
                        width="100%"
                        height="450"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Quick Contact Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-2">Butuh Informasi Lebih Cepat?</h3>
                <p class="mb-0">Hubungi kami langsung melalui WhatsApp untuk respons yang lebih cepat</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20bertanya%20tentang%20TK%20RA%20AL-HIDA"
                   target="_blank"
                   class="btn btn-light btn-lg px-4">
                    <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.contact-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.contact-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.contact-icon i {
    transition: transform 0.3s ease;
}

.contact-card:hover .contact-icon i {
    transform: scale(1.1);
}

.map-container {
    position: relative;
    overflow: hidden;
}

.contact-form-card {
    background: #fff;
    transition: box-shadow 0.3s ease;
}

.contact-form-card:hover {
    box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
}

.form-control:focus,
.form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

@media (max-width: 768px) {
    .hero-section .display-4 {
        font-size: 2.5rem;
    }

    .contact-card {
        margin-bottom: 1rem;
    }
}
</style>
@endsection
