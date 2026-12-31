@extends('layouts.admin')

@section('title', 'Data Layanan')
@section('page_title', 'Manajemen Layanan')

@section('content')

<div class="card border-0 shadow-sm rounded-4">

    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Layanan</h6>

        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Layanan
        </a>
    </div>

    <div class="card-body">

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Layanan</th>
                        <th>Ikon</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($services as $service)
                    <tr>
                        <td>{{ $loop->iteration + ($services->currentPage() - 1) * $services->perPage() }}</td>
                        <td>
                            <strong>{{ $service->title }}</strong>
                            <br>
                            <small class="text-muted">{{ $service->excerpt }}</small>
                        </td>
                        <td>
                            <i class="bi {{ $service->icon }} fs-4"></i>
                        </td>
                        <td>
                            @if ($service->is_active)
                            <span class="badge bg-success">Aktif</span>
                            @else
                            <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST"
                                class="d-inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Belum ada data layanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $services->links() }}
        </div>

    </div>
</div>

@endsection