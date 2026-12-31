<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;

class InquiryController extends Controller
{
    /**
     * Memproses penyimpanan pesan masuk (Inquiry) dari pengunjung publik
     */
    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        // Ambil hanya data yang telah lolos aturan validasi
        $validatedData = $request->validated();

        // Simpan ke tabel inquiries (is_read default false)
        Inquiry::create($validatedData);

        // Redirect kembali tepat ke bagian #contact disertai Flash Message sukses
        return redirect()
            ->to(route('home') . '#contact')
            ->with('success', 'Terima kasih, ' . $validatedData['sender_name'] . '! Pesan Anda telah diterima dan akan segera ditindaklanjuti oleh tim engineer kami.');
    }
}