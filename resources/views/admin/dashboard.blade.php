@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page_title', 'Ringkasan Eksekutif & Statistik CMS')

@section('content')

<!-- BARIS KARTU METRIK STATISTIK -->
<div class="row g-4 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-semibold">Total Portofolio</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['total_portfolios'] }}</h3>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-4">
                    <i class="bi bi-folder-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-semibold">Layanan Aktif</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['total_services'] }}</h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 fs-4">
                    <i class="bi bi-hdd-stack"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-semibold">Kategori Solusi</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['total_categories'] }}</h3>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-3 p-3 fs-4">
                    <i class="bi bi-tags"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-semibold">Pesan Belum Dibaca</small>
                    <h3 class="fw-bold text-danger mb-0 mt-1">{{ $stats['unread_inquiries'] }}</h3>
                </div>
                <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3 fs-4">
                    <i class="bi bi-envelope-exclamation"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- TABEL 5 PESAN MASUK TERBARU -->
<div class="card border-0 shadow-sm rounded-4">

    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-inbox me-2 text-primary"></i>5 Pesan Masuk (Inquiries) Terbaru
        </h6>
        <span class="badge bg-secondary-subtle text-secondary">Real-Time Database</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

            <thead class="table-light small">
                <tr>
                    <th class="ps-4">Pengirim</th>
                    <th>Subjek</th>
                    <th>Cuplikan Pesan</th>
                    <th>Waktu</th>
                    <th class="pe-4 text-center">Status</th>
                </tr>
            </thead>

            <tbody class="small">

                @forelse ($recentInquiries as $msg)
                <tr>
                    <td class="ps-4">
                        <strong>{{ $msg->sender_name }}</strong><br>
                        <span class="text-muted">{{ $msg->sender_email }}</span>
                    </td>

                    <td class="fw-semibold">{{ $msg->subject }}</td>

                    <td class="text-muted">
                        {{ \Illuminate\Support\Str::limit($msg->message, 50) }}
                    </td>

                    <td>{{ $msg->created_at?->diffForHumans() }}</td>

                    <td class="pe-4 text-center">
                        @if ($msg->is_read)
                        <span class="badge bg-success-subtle text-success">Dibaca</span>
                        @else
                        <span class="badge bg-warning text-dark">Baru</span>
                        @endif
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        Belum ada pesan masuk dari pengunjung.
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>

@endsection