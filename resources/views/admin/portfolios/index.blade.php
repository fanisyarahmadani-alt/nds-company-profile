@extends('layouts.admin')

@section('title', 'Manajemen Portofolio')
@section('page_title', 'Daftar Portofolio Proyek')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Katalog Proyek Klien</h6>
        <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Portofolio
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th class="ps-4" width="90">Thumbnail</th>
                    <th>Judul Proyek & Klien</th>
                    <th>Kategori</th>
                    <th>Tgl. Selesai</th>
                    <th class="text-center">Unggulan</th>
                    <th class="pe-4 text-end" width="150">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($portfolios as $item)
                <tr>
                    <td class="ps-4">
                        @if ($item->thumbnail)
                        <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}"
                            class="rounded-3 object-fit-cover border" width="64" height="44">
                        @else
                        <div class="bg-light border rounded-3 d-flex align-items-center justify-content-center text-muted"
                            style="width:64px;height:44px;">
                            <i class="bi bi-image"></i>
                        </div>
                        @endif
                    </td>

                    <td>
                        <span class="fw-bold text-dark">{{ $item->title }}</span><br>
                        <small class="text-muted">
                            <i class="bi bi-building me-1"></i>{{ $item->client_name }}
                        </small>
                    </td>

                    <td>
                        <span class="badge bg-info-subtle text-info border border-info-subtle">
                            {{ $item->category->name ?? 'Tanpa Kategori' }}
                        </span>
                    </td>

                    <td>{{ \Carbon\Carbon::parse($item->project_date)->format('d M Y') }}</td>

                    <td class="text-center">
                        @if ($item->is_featured)
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-star-fill me-1"></i>Ya
                        </span>
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td class="pe-4 text-end">
                        <a href="{{ route('admin.portfolios.edit', $item->id) }}"
                            class="btn btn-sm btn-outline-primary me-1" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <form action="{{ route('admin.portfolios.destroy', $item->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Hapus proyek {{ $item->title }} beserta gambarnya?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        Belum ada data portofolio.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($portfolios->hasPages())
    <div class="card-footer bg-white px-4 py-3 border-top">
        {{ $portfolios->links() }}
    </div>
    @endif
</div>
@endsection