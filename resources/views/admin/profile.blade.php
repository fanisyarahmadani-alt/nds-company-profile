@extends('layouts.admin')

@section('title', 'Profil Administrator')
@section('page_title', 'Profil Administrator')

@section('content')

<div class="row g-4">

    <!-- INFORMASI PROFIL ADMIN -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 px-4">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-person-circle me-2 text-primary"></i>
                    Informasi Administrator
                </h6>
            </div>

            <div class="card-body p-4">

                <div class="mb-3">
                    <label class="form-label text-muted small">Nama Administrator</label>
                    <div class="form-control bg-light">
                        {{ auth()->user()->name }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small">Email Administrator</label>
                    <div class="form-control bg-light">
                        {{ auth()->user()->email }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- FORM GANTI PASSWORD -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white py-3 px-4">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-shield-lock me-2 text-primary"></i>
                    Ganti Password Administrator
                </h6>
            </div>

            <div class="card-body p-4">

                <p class="text-muted small mb-4">
                    Masukkan password lama dan password baru untuk memperbarui keamanan akun Administrator.
                </p>

                <form action="{{ route('admin.profile.password') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password Lama</label>
                        <input type="password" name="current_password"
                            class="form-control @error('current_password') is-invalid @enderror"
                            placeholder="Masukkan password lama" required>

                        @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password Baru</label>
                        <input type="password" name="new_password"
                            class="form-control @error('new_password') is-invalid @enderror"
                            placeholder="Masukkan password baru" required>

                        @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control"
                            placeholder="Ulangi password baru" required>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-key-fill me-1"></i>
                        Perbarui Password
                    </button>

                </form>

            </div>
        </div>
    </div>

</div>

@endsection