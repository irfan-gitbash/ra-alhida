@extends('layouts.landing')

@section('title', 'Program -  RA AL-HIDA')

@section('content')
<section class="py-5 mt-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="section-title">Program Pendidikan</h1>
            <p class="section-subtitle">
                Berbagai program unggulan yang dirancang khusus untuk mengembangkan potensi anak secara optimal
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="feature-card">
                    <h4 class="mb-3">Program Reguler</h4>
                    <p class="text-muted mb-3">
                        Program pembelajaran harian dengan kurikulum yang seimbang antara akademik dan karakter Islami.
                    </p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-primary me-2"></i>Pembelajaran Al-Quran dan Hadits</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Matematika dan Sains Dasar</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Bahasa Indonesia dan Inggris</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Seni dan Kreativitas</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="feature-card">
                    <h4 class="mb-3">Program Tahfidz</h4>
                    <p class="text-muted mb-3">
                        Program khusus menghafal Al-Quran dengan metode yang menyenangkan dan mudah dipahami anak.
                    </p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-primary me-2"></i>Hafalan Juz 30 (Juz Amma)</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Metode pembelajaran interaktif</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Bimbingan guru tahfidz berpengalaman</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Evaluasi berkala</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
