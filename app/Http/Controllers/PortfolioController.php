<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Menampilkan halaman katalog seluruh portofolio + fitur filter kategori
     */
    public function index(Request $request): View
    {
        $categories = Category::withCount(['portfolios' => function ($query) {
            $query->where('status', 'published');
        }])->orderBy('name', 'asc')->get();

        $activeCategory = $request->query('category');
        $search = $request->query('search');

        $portfolios = Portfolio::with('category')
            ->where('status', 'published')
            ->when($activeCategory, function ($query, $slug) {
                $query->whereHas('category', function ($q) use ($slug) {
                    $q->where('slug', $slug);
                });
            })
            ->when($search, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                      ->orWhere('client_name', 'like', "%{$keyword}%");
                });
            })
            ->latest('project_date')
            ->get();

        return view('portfolios.index', compact('categories', 'portfolios', 'activeCategory', 'search'));
    }

    /**
     * Menampilkan halaman detail 1 proyek berdasarkan parameter {slug}
     */
    public function show(string $slug): View
    {
        $portfolio = Portfolio::with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Ambil 2 proyek lain pada kategori yang sama sebagai rekomendasi 'Proyek Terkait'
        $relatedPortfolios = Portfolio::with('category')
            ->where('category_id', $portfolio->category_id)
            ->where('id', '!=', $portfolio->id)
            ->where('status', 'published')
            ->latest('project_date')
            ->take(2)
            ->get();

        return view('portfolios.show', compact('portfolio', 'relatedPortfolios'));
    }
}