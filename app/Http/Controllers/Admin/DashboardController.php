<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Admin beserta metrik ringkasan
     */
    public function index(): View
    {
        $stats = [
            'total_portfolios' => Portfolio::count(),
            'published_portfolios' => Portfolio::where('status', 'published')->count(),
            'total_services' => Service::count(),
            'total_categories' => Category::count(),
            'unread_inquiries' => Inquiry::where('is_read', false)->count(),
        ];

        // Ambil 5 pesan masuk terbaru untuk dipantau langsung di Dashboard
        $recentInquiries = Inquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }

    /**
     * Menampilkan halaman profil Administrator
     */
    public function editProfile(): View
    {
        return view('admin.profile');
    }

    /**
     * Memproses perubahan password Administrator
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Memeriksa kecocokan password lama
        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama yang Anda masukkan tidak sesuai.',
            ]);
        }

        // Menyimpan password baru dalam bentuk hash
        auth()->user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}