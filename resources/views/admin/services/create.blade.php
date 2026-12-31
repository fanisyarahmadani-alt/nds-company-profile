@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('page_title', 'Tambah Layanan Baru')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4">
        <h6 class="mb-0 fw-bold">Form Tambah Layanan</h6>
    </div>

    <div class="card-body p-4">

        <form action="{{ route('admin.services.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Layanan</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}" placeholder="Masukkan nama layanan" required>
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Ikon Bootstrap</label>
                <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror"
                    value="{{ old('icon') }}" placeholder="Contoh: bi-code-slash" required>
                @error('icon')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Ringkasan Layanan</label>
                <textarea name="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror"
                    placeholder="Masukkan ringkasan layanan" required>{{ old('excerpt') }}</textarea>
                @error('excerpt')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi Lengkap</label>
                <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                    placeholder="Masukkan deskripsi lengkap layanan" required>{{ old('description') }}</textarea>
                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                    {{ old('is_active') ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">
                    Aktifkan layanan
                </label>
            </div>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> Simpan Layanan
            </button>

            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary px-4">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection