@extends('layouts.admin')

@section('title', 'Tambah Portofolio')
@section('page_title', 'Tambah Proyek Portofolio Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Judul Proyek <span
                                class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}"
                            class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Kategori Proyek <span
                                class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Klien / Instansi <span
                                class="text-danger">*</span></label>
                        <input type="text" name="client_name" value="{{ old('client_name') }}"
                            class="form-control @error('client_name') is-invalid @enderror" required>
                        @error('client_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Selesai <span
                                class="text-danger">*</span></label>
                        <input type="date" name="project_date" value="{{ old('project_date') }}"
                            class="form-control @error('project_date') is-invalid @enderror" required>
                        @error('project_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Lengkap Studi Kasus
                            <span class="text-danger">*</span></label>
                        <textarea name="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                            required>{{ old('description') }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">URL Proyek / Demo
                            (Opsional)</label>
                        <input type="url" name="project_url" value="{{ old('project_url') }}"
                            class="form-control @error('project_url') is-invalid @enderror" placeholder="https://...">
                        @error('project_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Upload Thumbnail
                            (JPG/PNG/WebP, Maks 2MB)</label>
                        <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                            class="form-control @error('thumbnail') is-invalid @enderror">
                        <div class="mt-3">
                            <img id="imagePreview" src="#" alt="Preview Thumbnail" class="img-thumbnail"
                                style="max-height: 200px; display: none;">
                        </div>
                        @error('thumbnail')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch mt-1">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured"
                                {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="isFeatured">Tampilkan sebagai Proyek
                                Unggulan di Halaman Beranda</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>

                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-cloud-upload me-1"></i> Simpan Portofolio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('thumbnail').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');

    if (file) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };

        reader.readAsDataURL(file);
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
});
</script>
@endsection