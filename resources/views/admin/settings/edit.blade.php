@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('page_title', 'Konfigurasi Global Profil Perusahaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <form action="{{ route('admin.settings.update') }}" method="POST"> @csrf
                @method('PUT')

                <h6 class="fw-bold text-primary text-uppercase mb-3 border-bottom pb-2">1. Identitas Utama & Hero Banner
                </h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Perusahaan <span
                                class="text-danger">*</span></label>
                        <input type="text" name="company_name"
                            value="{{ old('company_name', $settings['company_name'] ?? '') }}"
                            class="form-control @error('company_name') is-invalid @enderror" required>
                        @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tagline Utama (Hero Headline)
                            <span class="text-danger">*</span></label>
                        <input type="text" name="company_tagline"
                            value="{{ old('company_tagline', $settings['company_tagline'] ?? '') }}"
                            class="form-control @error('company_tagline') is-invalid @enderror" required>
                        @error('company_tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Singkat Tentang Kami
                            <span class="text-danger">*</span></label>
                        <textarea name="about_us" rows="3" class="form-control @error('about_us') is-invalid @enderror"
                            required>{{ old('about_us', $settings['about_us'] ?? '') }}</textarea>
                        @error('about_us') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <h6 class="fw-bold text-primary text-uppercase mb-3 border-bottom pb-2">2. Informasi Kontak & Alamat
                    Kantor</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email Resmi <span
                                class="text-danger">*</span></label>
                        <input type="email" name="contact_email"
                            value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                            class="form-control @error('contact_email') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span
                                class="text-danger">*</span></label>
                        <input type="text" name="contact_phone"
                            value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                            class="form-control @error('contact_phone') is-invalid @enderror" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Lengkap Kantor <span
                                class="text-danger">*</span></label>
                        <input type="text" name="address" value="{{ old('address', $settings['address'] ?? '') }}"
                            class="form-control @error('address') is-invalid @enderror" required>
                    </div>
                </div>

                <h6 class="fw-bold text-primary text-uppercase mb-3 border-bottom pb-2">3. Tautan Media Sosial</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">URL LinkedIn Perusahaan</label>
                        <input type="url" name="social_linkedin"
                            value="{{ old('social_linkedin', $settings['social_linkedin'] ?? '') }}"
                            class="form-control" placeholder="https://linkedin.com/company/...">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">URL Instagram Perusahaan</label>
                        <input type="url" name="social_instagram"
                            value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}"
                            class="form-control" placeholder="https://instagram.com/...">
                    </div>
                </div>

                <div class="text-end pt-3 border-top">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Konfigurasi Situs
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection