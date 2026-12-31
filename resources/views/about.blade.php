
@extends('layouts.app')

@section('title', 'Tentang Kami — ' . \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution'))

@section('content')

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container text-center py-4">
            <h1 class="display-5 fw-bold mb-3">Tentang Kami</h1>
            <p class="lead text-light opacity-75 mb-0">
                Mengenal lebih dekat Nusantara Digital Solution
            </p>
        </div>
    </section>

    <!-- PROFIL PERUSAHAAN -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <h6 class="text-primary fw-bold text-uppercase">Profil Perusahaan</h6>
                    <h2 class="fw-bold mb-3">
                        {{ \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution') }}
                    </h2>
                    <p class="text-muted">
                        {{ \App\Models\CompanySetting::getVal('about_us', 'Nusantara Digital Solution merupakan perusahaan yang bergerak di bidang teknologi informasi, rekayasa perangkat lunak, dan keamanan sistem informasi.') }}
                    </p>
                    <p class="text-muted">
                        Kami berkomitmen menghadirkan solusi teknologi yang modern,
                        efektif, dan aman untuk membantu kebutuhan digital organisasi
                        dan perusahaan.
                    </p>
                </div>

                <div class="col-lg-6 text-center">
                    <div class="p-5 bg-light rounded-4 shadow-sm">
                        <i class="bi bi-building display-1 text-primary"></i>
                        <h4 class="fw-bold mt-3">Nusantara Digital Solution</h4>
                        <p class="text-muted mb-0">
                            Digital Solutions for Better Future
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- VISI DAN MISI -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase">Arah Perusahaan</h6>
                <h2 class="fw-bold">Visi dan Misi</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <div class="icon-box mb-3">
                            <i class="bi bi-eye-fill"></i>
                        </div>
                        <h4 class="fw-bold">Visi</h4>
                        <p class="text-muted mb-0">
                            Menjadi mitra teknologi informasi yang terpercaya dan
                            inovatif dalam mendukung transformasi digital.
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <div class="icon-box mb-3">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h4 class="fw-bold">Misi</h4>
                        <ul class="text-muted mb-0">
                            <li>Mengembangkan solusi perangkat lunak berkualitas.</li>
                            <li>Meningkatkan keamanan sistem informasi.</li>
                            <li>Memberikan pelayanan teknologi yang profesional.</li>
                            <li>Mengikuti perkembangan teknologi secara berkelanjutan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TIM ENGINEER -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase">Tim Kami</h6>
                <h2 class="fw-bold">Tim Engineer</h2>
                <p class="text-muted">
                    Tim profesional yang mendukung pengembangan solusi digital.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
                        <div class="icon-box mb-3 mx-auto">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h5 class="fw-bold">Web Developer</h5>
                        <p class="text-muted small mb-0">
                            Bertanggung jawab dalam merancang dan mengembangkan
                            aplikasi berbasis web.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
                        <div class="icon-box mb-3 mx-auto">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h5 class="fw-bold">Cybersecurity Engineer</h5>
                        <p class="text-muted small mb-0">
                            Bertanggung jawab dalam pengujian dan perlindungan
                            keamanan sistem informasi.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
                        <div class="icon-box mb-3 mx-auto">
                            <i class="bi bi-server"></i>
                        </div>
                        <h5 class="fw-bold">System Engineer</h5>
                        <p class="text-muted small mb-0">
                            Bertanggung jawab dalam pengelolaan server,
                            infrastruktur, dan jaringan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
