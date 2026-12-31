@extends('layouts.admin')

@section('title', 'Kotak Masuk Pesan')
@section('page_title', 'Manajemen Kotak Masuk (Inquiries)')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div
        class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <h6 class="mb-0 fw-bold">Daftar Pesan Calon Klien</h6>

            @if ($unreadCount > 0)
            <span class="badge bg-danger rounded-pill">{{ $unreadCount }} Belum Dibaca</span>
            @endif
        </div>

        <div class="btn-group btn-group-sm">
            <a href="{{ route('admin.inquiries.index') }}"
                class="btn {{ !$filter ? 'btn-primary' : 'btn-outline-secondary' }}">
                Semua Pesan
            </a>

            <a href="{{ route('admin.inquiries.index', ['filter' => 'unread']) }}"
                class="btn {{ $filter === 'unread' ? 'btn-primary' : 'btn-outline-secondary' }}">
                Belum Dibaca ({{ $unreadCount }})
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th class="ps-4">Pengirim & Kontak</th>
                    <th>Subjek & Cuplikan Pesan</th>
                    <th>Waktu Masuk</th>
                    <th class="text-center">Status</th>
                    <th class="pe-4 text-end" width="160">Aksi</th>
                </tr>
            </thead>

            <tbody class="small">
                @forelse ($inquiries as $msg)
                <tr class="{{ !$msg->is_read ? 'table-warning bg-opacity-10 fw-semibold' : '' }}">
                    <td class="ps-4">
                        <span class="text-dark">{{ $msg->sender_name }}</span><br>
                        <small class="text-muted">{{ $msg->sender_email }}</small>
                    </td>

                    <td>
                        <span class="text-dark">{{ $msg->subject }}</span><br>
                        <small class="text-muted fw-normal">
                            {{ \Illuminate\Support\Str::limit($msg->message, 60) }}
                        </small>
                    </td>

                    <td>{{ $msg->created_at?->format('d M Y, H:i') }}</td>

                    <td class="text-center">
                        @if ($msg->is_read)
                        <span class="badge bg-success-subtle text-success">Sudah Dibaca</span>
                        @else
                        <span class="badge bg-warning text-dark">Baru</span>
                        @endif
                    </td>

                    <td class="pe-4 text-end">
                        <a href="{{ route('admin.inquiries.show', $msg->id) }}"
                            class="btn btn-sm btn-outline-primary me-1" title="Baca Pesan">
                            <i class="bi bi-envelope-open"></i>
                        </a>

                        <form action="{{ route('admin.inquiries.destroy', $msg->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Hapus pesan dari {{ $msg->sender_name }}?');">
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
                    <td colspan="5" class="text-center py-5 text-muted">
                        Tidak ada pesan di kotak masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($inquiries->hasPages())
    <div class="card-footer bg-white px-4 py-3 border-top">
        {{ $inquiries->links() }}
    </div>
    @endif
</div>
@endsection