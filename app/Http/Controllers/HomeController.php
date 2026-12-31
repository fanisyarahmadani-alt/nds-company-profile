<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan Landing Page utama dengan data dinamis dari Database
     */
    public function index(): View
    {
        // Ambil seluruh layanan yang berstatus aktif
        $services = Service::where('is_active', true)->get();

        // Ambil seluruh kategori untuk tombol filter
        $categories = Category::orderBy('name', 'asc')->get();

        // Ambil 6 portofolio terbaru yang berstatus published beserta relasi kategorinya (Eager Loading)
        $portfolios = Portfolio::with('category')
            ->where('status', 'published')
            ->latest('project_date')
            ->take(6)
            ->get();

        return view('home', compact('services', 'categories', 'portfolios'));
    }

    /**
     * Menampilkan halaman Tentang Kami
     */
    public function about(): View
    {
        $totalProjects = Portfolio::where('status', 'published') ->count();
        $totalServices = Service::where('is_active', true)->count();

        return view('about', compact('totalProjects', 'totalServices'));
    }
}