
@extends('layouts.app')

@section('title', 'Beranda — ' . \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution'))

@section('content')

    <!-- 1. HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-7">
                    <span class="badge bg-info text-dark fw-semibold px-3 py-2 rounded-pill mb-3">
                        <i class="bi bi-shield-check me-1"></i> Enterprise IT & Cybersecurity Partner
                    </span>
                    <h1 class="display-5 fw-bold mb-3">
                        {{ \App\Models\CompanySetting::getVal('company_tagline', 'Mitra Transformasi Rekayasa Web & Keamanan Siber') }}
                    </h1>
                    <p class="lead text-light opacity-75 mb-4">
                        {{ \App\Models\CompanySetting::getVal('about_us') }}
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('portfolios.index') }}" class="btn btn-info btn-lg text-dark fw-bold px-4">
                            Jelajahi Portofolio <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="#services" class="btn btn-outline-light btn-lg px-4">
                            Layanan Kami
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <div class="p-4 bg-white bg-opacity-10 rounded-4 border border-light border-opacity-25 shadow-lg">
                        <i class="bi bi-code-square display-1 text-info"></i>
                        <h4 class="mt-3 fw-bold">Arsitektur Modern & Aman</h4>
                        <p class="small text-light opacity-75 mb-0">
                            Dibangun dengan standar industri Laravel MVC, RESTful API, dan proteksi OWASP Top 10.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. ABOUT & STATS SECTION DINAMIS -->
    <section id="about" class="py-5 bg-light border-bottom">
        <div class="container py-3">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm">
                        <h2 class="fw-bold text-primary mb-1">{{ $portfolios->count() }}+</h2>
                        <p class="text-muted mb-0">Proyek Terpublikasi</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm">
                        <h2 class="fw-bold text-primary mb-1">{{ $services->count() }}</h2>
                        <p class="text-muted mb-0">Layanan Spesialis Inti</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm">
                        <h2 class="fw-bold text-primary mb-1">99.9%</h2>
                        <p class="text-muted mb-0">Standar Keandalan Sistem</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. SERVICES SECTION (100% DINAMIS DARI TABEL SERVICES) -->
    <section id="services" class="py-5">
        <div class="container py-4">
            <div class="text-center max-w-700 mx-auto mb-5">
                <h6 class="text-primary fw-bold text-uppercase">Layanan Unggulan</h6>
                <h2 class="fw-bold">Solusi Teknologi End-to-End</h2>
                <p class="text-muted">Kami merancang, membangun, dan mengamankan infrastruktur digital organisasi Anda.</p>
            </div>

            <div class="row g-4">
                @forelse ($services as $service)
                    <div class="col-md-4">
                        <div class="card h-100 p-4 rounded-4 service-card shadow-sm">
                            <div class="icon-box mb-3">
                                <i class="bi {{ $service->icon }}"></i>
                            </div>
                            <h5 class="fw-bold">{{ $service->title }}</h5>
                            <p class="text-muted small mb-0">
                                {{ $service->excerpt }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <div class="alert alert-light border">Belum ada data layanan yang aktif saat ini.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. PORTFOLIO SHOWCASE SECTION (100% DINAMIS DARI TABEL PORTFOLIOS) -->
    <section id="portfolio" class="py-5 bg-light">
        <div class="container py-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase">Rekam Jejak Karya</h6>
                    <h2 class="fw-bold mb-0">Portofolio Proyek Terpilih</h2>
                </div>
                <a href="{{ route('portfolios.index') }}" class="btn btn-outline-primary rounded-pill px-4 mt-3 mt-md-0">
                    Lihat Semua Proyek <i class="bi bi-arrow-up-right ms-1"></i>
                </a>
            </div>

            <!-- Baris Badge Filter Kategori Cepat -->
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('portfolios.index') }}" class="badge rounded-pill text-bg-dark text-decoration-none px-3 py-2">
                    Semua Kategori
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('portfolios.index', ['category' => $cat->slug]) }}"
                       class="badge rounded-pill text-bg-secondary bg-opacity-75 text-decoration-none px-3 py-2">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <div class="row g-4">
                @forelse ($portfolios as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 rounded-4 overflow-hidden portfolio-card shadow-sm">
                            <div class="bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center border-bottom position-relative" style="height: 200px;">
                                <i class="bi bi-folder2-open display-4 text-primary opacity-50"></i>
                                @if ($item->is_featured)
                                    <span class="position-absolute top-0 end-0 m-3 badge bg-warning text-dark fw-semibold shadow-sm">
                                        <i class="bi bi-star-fill me-1"></i> Featured
                                    </span>
                                @endif
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary-subtle text-primary">{{ $item->category->name }}</span>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>{{ $item->project_date?->format('M Y') }}
                                    </small>
                                </div>
                                <h5 class="fw-bold mb-2">{{ $item->title }}</h5>
                                <p class="text-muted small mb-3 flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($item->description, 100) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                                    <span class="small text-secondary">
                                        <i class="bi bi-building me-1"></i>{{ $item->client_name ?? 'Internal Project' }}
                                    </span>

                                    <a href="{{ route('portfolios.show', $item->slug) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                        Detail <i class="bi bi-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted mb-0">Belum ada portofolio proyek yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- 5. CONTACT / INQUIRY CALL-TO-ACTION SECTION -->
<section id="contact" class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow rounded-4 p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h6 class="text-primary fw-bold text-uppercase">Konsultasi Gratis</h6>
                        <h3 class="fw-bold">Mulai Diskusi Proyek Anda</h3>
                        <p class="text-muted small">Kirimkan kebutuhan spesifikasi sistem Anda, tim engineer kami akan segera merespons.</p>
                    </div>

                    <!-- Alert Flash Message Sukses -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                                <div>{{ session('success') }}</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('inquiries.store') }}" method="POST">
                        @csrf

                        <!-- Honeypot Anti-Bot -->
                        <div class="d-none">
                            <input type="text" name="website_trap" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nama Lengkap / Instansi <span class="text-danger">*</span></label>
                                <input type="text" name="sender_name" value="{{ old('sender_name') }}"
                                    class="form-control @error('sender_name') is-invalid @enderror"
                                    placeholder="Contoh: Budi Santoso / PT. Maju Jaya" required>
                                @error('sender_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Alamat Email Resmi <span class="text-danger">*</span></label>
                                <input type="email" name="sender_email" value="{{ old('sender_email') }}"
                                    class="form-control @error('sender_email') is-invalid @enderror"
                                    placeholder="nama@perusahaan.com" required>
                                @error('sender_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Nomor WhatsApp / Telepon</label>
                                <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                    class="form-control @error('phone_number') is-invalid @enderror"
                                    placeholder="+62 812 3456 7890">
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-7">
                                <label class="form-label small fw-semibold">Subjek Kebutuhan <span class="text-danger">*</span></label>
                                <input type="text" name="subject" value="{{ old('subject') }}"
                                    class="form-control @error('subject') is-invalid @enderror"
                                    placeholder="Misal: Pengembangan Sistem ERP / Audit Keamanan" required>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Rincian Pesan <span class="text-danger">*</span></label>
                                <textarea name="message" rows="4"
                                    class="form-control @error('message') is-invalid @enderror"
                                    placeholder="Jelaskan gambaran singkat kebutuhan proyek Anda (minimal 15 karakter)..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 text-end pt-2">
                                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold rounded-pill">
                                    <i class="bi bi-send-fill me-1"></i> Kirim Pesan Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Pesan Terkirim!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#0f2a4a'
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
            Swal.fire({
                icon: 'error',
                title: 'Periksa Kembali Isian Anda',
                text: 'Terdapat beberapa kolom formulir yang belum sesuai ketentuan.',
                confirmButtonColor: '#c53030'
            });
        </script>
    @endif
@endpush

@endsection
