<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    /**
     * Menampilkan daftar seluruh pesan masuk dengan filter status opsional
     */
    public function index(Request $request): View
    {
        $filter = $request->query('filter'); // 'unread' atau null

        $inquiries = Inquiry::when($filter === 'unread', function ($query) {
            $query->where('is_read', false);
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $unreadCount = Inquiry::where('is_read', false)->count();

        return view('admin.inquiries.index', compact('inquiries', 'unreadCount', 'filter'));
    }

    /**
     * Menampilkan detail pesan sekaligus mengubah status menjadi 'Sudah Dibaca'
     */
    public function show(Inquiry $inquiry): View
    {
        if (!$inquiry->is_read) {
            $inquiry->update(['is_read' => true]);
        }

        return view('admin.inquiries.show', compact('inquiry'));
    }

    /**
     * Menghapus pesan masuk dari database
     */
    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $sender = $inquiry->sender_name;

        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Pesan dari "' . $sender . '" berhasil dihapus.');
    }
}