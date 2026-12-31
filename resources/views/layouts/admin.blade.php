<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — CMS NDS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
    body {
        background-color: #f1f5f9;
        font-family: 'Segoe UI', Roboto, sans-serif;
    }

    .sidebar {
        width: 260px;
        min-height: 100vh;
        background-color: #0f2a4a;
        color: #fff;
    }

    .sidebar .nav-link {
        color: rgba(255, 255, 255, 0.75);
        border-radius: 8px;
        padding: 10px 14px;
        margin-bottom: 4px;
        font-size: 0.92rem;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background-color: rgba(56, 189, 248, 0.15);
        color: #38bdf8;
        font-weight: 600;
    }
    </style>
</head>

<body>
    <div class="d-flex">

        <!-- SIDEBAR KIRI -->
        <aside class="sidebar p-3 d-none d-lg-flex flex-column flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}"
                class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold fs-5 mb-4 px-2">
                <i class="bi bi-cpu-fill text-info"></i>
                <span>NDS Admin</span>
            </a>

            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item mt-2">
                    <small class="text-uppercase text-secondary px-2" style="font-size: 0.72rem;">Manajemen
                        Konten</small>
                </li>

                <a href="{{ route('admin.services.index') }}"
                    class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2 me-2"></i> Layanan (Services)
                </a>
                <a href="{{ route('admin.portfolios.index') }}"
                    class="nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                    <i class="bi bi-briefcase me-2"></i> Portofolio Proyek
                </a>

                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}"
                        class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags me-2"></i> Kategori
                    </a>
                </li>


                <li class="nav-item">
                    <a href="{{ route('admin.inquiries.index') }}"
                        class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                        <i class="bi bi-envelope-paper me-2"></i> Kotak Masuk (Inquiries)

                        @php
                        $unread = \App\Models\Inquiry::where('is_read', false)->count();
                        @endphp

                        @if($unread > 0)
                        <span class='badge bg-danger rounded-pill ms-auto'>{{ $unread }}</span>
                        @endif
                    </a>
                </li>


                <li class="nav-item">
                    <a href="{{ route('admin.settings.edit') }}"
                        class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="bi bi-gear me-2"></i> Pengaturan Situs
                    </a>
                </li>
            </ul>

            <hr class="border-secondary">

            <div class="px-2 small text-secondary">
                Login sebagai:<br>
                <strong class="text-white">{{ auth()->user()->name }}</strong>
            </div>
        </aside>

        <!-- AREA KONTEN KANAN -->
        <div class="flex-grow-1 d-flex flex-column min-vh-100">

            <!-- TOPBAR -->
            <header
                class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center shadow-sm">
                <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Overview Dashboard')</h5>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank"
                        class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Web Publik
                    </a>

                    <form action="{{ route('admin.logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                            <i class="bi bi-power me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- ISI UTAMA DASHBOARD -->
            <main class="p-4 flex-grow-1">
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>

</html>