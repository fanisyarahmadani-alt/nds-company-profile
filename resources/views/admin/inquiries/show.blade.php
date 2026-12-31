@extends('layouts.admin')

@section('title', 'Baca Pesan — ' . $inquiry->subject)
@section('page_title', 'Detail Pesan Masuk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                <div>
                    <span class="badge bg-success-subtle text-success mb-2">
                        <i class="bi bi-check2-all me-1"></i> Telah Dibaca
                    </span>

                    <h4 class="fw-bold mb-1">{{ $inquiry->subject }}</h4>

                    <small class="text-muted">
                        Diterima pada: {{ $inquiry->created_at?->translatedFormat('d F Y, H:i') }} WIB
                    </small>
                </div>

                <a href="{{ route('admin.inquiries.index') }}"
                    class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="bg-light rounded-3 p-3 mb-4 small">
                <div class="row gy-2">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Nama Pengirim:</span>
                        <strong>{{ $inquiry->sender_name }}</strong>
                    </div>

                    <div class="col-sm-6">
                        <span class="text-muted d-block">Alamat Email:</span>
                        <a href="mailto:{{ $inquiry->sender_email }}" class="fw-semibold text-decoration-none">
                            {{ $inquiry->sender_email }}
                        </a>
                    </div>

                    <div class="col-sm-6">
                        <span class="text-muted d-block">Nomor Telepon / WhatsApp:</span>
                        <strong>{{ $inquiry->phone_number ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-secondary small text-uppercase mb-2">
                    Isi Pesan Lengkap:
                </h6>

                <div class="p-3 border rounded-3 bg-white lh-lg" style="white-space: pre-line;">{{ $inquiry->message }}
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <a href="mailto:{{ $inquiry->sender_email }}?subject=Re: {{ urlencode($inquiry->subject) }}"
                    class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-reply-fill me-1"></i> Balas via Email
                </a>

                <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-trash me-1"></i> Hapus Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection