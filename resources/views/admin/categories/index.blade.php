@extends('layouts.admin')

@section('title', 'Manajemen Kategori')
@section('page_title', 'Manajemen Kategori Portofolio')

@section('content')

<div class="card border-0 shadow-sm rounded-4">

    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Kategori Proyek</h6>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="card-body">

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th width="60">No.</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th class="text-center">Jumlah Portofolio</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $category->name }}</strong>
                        </td>

                        <td>
                            <code>{{ $category->slug }}</code>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-info text-dark">
                                {{ $category->portfolios_count }} Proyek
                            </span>
                        </td>

                        <td class="text-end">
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>

                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Belum ada kategori yang tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection