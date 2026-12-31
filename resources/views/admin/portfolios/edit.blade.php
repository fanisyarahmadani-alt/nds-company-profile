@extends('layouts.admin')

@section('title', 'Edit Portofolio')
@section('page_title', 'Edit Proyek: ' . $portfolio->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <form action="{{ route('admin.portfolios.update', $portfolio->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Judul Proyek <span
                                class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $portfolio->title) }}"
                            class="form-control @error('title') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Kategori Proyek <span
                                class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $portfolio->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Klien <span
                                class="text-danger">*</span></label>
                        <input type="text" name="client_name" value="{{ old('client_name', $portfolio->client_name) }}"
                            class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Selesai <span
                                class="text-danger">*</span></label>
                        <input type="date" name="project_date"
                            value="{{ old('project_date', \Carbon\Carbon::parse($portfolio->project_date)->format('Y-m-d')) }}"
                            class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Lengkap <span
                                class="text-danger">*</span></label>
                        <textarea name="description" rows="4" class="form-control"
                            required>{{ old('description', $portfolio->description) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">URL Proyek / Demo</label>
                        <input type="url" name="project_url" value="{{ old('project_url', $portfolio->project_url) }}"
                            class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ganti Thumbnail (Kosongkan jika tidak
                            diubah)</label>
                        <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                            class="form-control @error('thumbnail') is-invalid @enderror">

                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">Preview Thumbnail Baru:</small>
                            <img id="previewThumbnail" src="#" alt="Preview Thumbnail Baru" class="img-thumbnail"
                                style="max-height: 150px; display: none;">
                        </div>


                        @error('thumbnail')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($portfolio->thumbnail)
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                            <img src="{{ asset('storage/' . $portfolio->thumbnail) }}" alt="Current Thumbnail"
                                class="rounded border" height="60">
                        </div>
                        @endif
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch mt-1">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured"
                                {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="isFeatured">
                                Tampilkan sebagai Proyek Unggulan
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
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
    const preview = document.getElementById('previewThumbnail');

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