
@extends('layouts.app')

@section('title', $portfolio->title . ' — Portofolio NDS')

@section('content')
    <section class="py-5 bg-light border-bottom">
        <div class="container">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}" class="text-decoration-none">Beranda</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('portfolios.index') }}" class="text-decoration-none">Portofolio</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $portfolio->title }}</li>
                </ol>
            </nav>

            <span class="badge bg-primary mb-2">{{ $portfolio->category->name }}</span>
            <h1 class="fw-bold mb-0">{{ $portfolio->title }}</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                <!-- Kolom Kiri: Deskripsi & Visual Proyek -->
                <div class="col-lg-8">
                    <div class="bg-secondary bg-opacity-10 rounded-4 border d-flex align-items-center justify-content-center mb-4" style="height: 340px;">
                        <div class="text-center text-secondary">
                            <i class="bi bi-display display-1"></i>
                            <p class="small mt-2 mb-0">Preview Gambar: {{ $portfolio->image ?? 'Belum ada gambar' }}</p>
                        </div>
                    </div>

                    <h4 class="fw-bold mb-3">Deskripsi & Spesifikasi Implementasi</h4>
                    <p class="text-secondary lh-lg" style="white-space: pre-line;">
                        {{ $portfolio->description }}
                    </p>
                </div>

                <!-- Kolom Kanan: Metadata Proyek (Sidebar Card) -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                        <h5 class="fw-bold border-bottom pb-3 mb-3">Informasi Proyek</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3">
                                <small class="text-muted d-block">Klien / Mitra Instansi:</small>
                                <strong>{{ $portfolio->client_name ?? '-' }}</strong>
                            </li>
                            <li class="mb-3">
                                <small class="text-muted d-block">Kategori Solusi:</small>
                                <strong>{{ $portfolio->category->name }}</strong>
                            </li>
                            <li class="mb-3">
                                <small class="text-muted d-block">Tanggal Penyelesaian:</small>
                                <strong>{{ $portfolio->project_date?->translatedFormat('d F Y') ?? '-' }}</strong>
                            </li>
                            @if ($portfolio->project_url)
                                <li class="pt-2">
                                    <a href="{{ $portfolio->project_url }}" target="_blank" class="btn btn-primary w-100 rounded-pill">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Kunjungi Demo Live
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('portfolios.index') }}" class="btn btn-outline-secondary w-100 rounded-pill">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Portofolio
                        </a>
                    </div>
                </div>
            </div>

            <!-- Section Proyek Terkait -->
            <hr class="my-5">

            <h4 class="fw-bold mb-4">Proyek Terkait Lainnya</h4>

            <div class="row g-4">
                @forelse ($relatedPortfolios as $rel)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <span class="badge bg-primary mb-2">
                                    {{ $rel->category->name }}
                                </span>

                                <h5 class="fw-bold">{{ $rel->title }}</h5>

                                <p class="text-secondary">
                                    {{ Str::limit($rel->description, 100) }}
                                </p>

                                <small class="text-muted d-block mb-3">
                                    Klien: {{ $rel->client_name ?? '-' }}
                                </small>

                                <a href="{{ route('portfolios.show', $rel->slug) }}"
                                    class="btn btn-outline-primary rounded-pill">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">
                        Tidak ada proyek terkait lainnya di kategori ini.
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
