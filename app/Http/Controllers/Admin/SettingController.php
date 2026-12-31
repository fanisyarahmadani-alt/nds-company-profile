<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Menampilkan form pengaturan global profil perusahaan
     */
    public function edit(): View
    {
        // Mengambil seluruh baris key-value menjadi associative array ['company_name' => '...', dst]
        $settings = CompanySetting::pluck('value', 'key')->toArray();

        return view('admin.settings.edit', compact('settings'));
    }

    /**
     * Menyimpan perubahan konfigurasi profil perusahaan secara massal
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:120'],
            'company_tagline' => ['required', 'string', 'max:200'],
            'about_us' => ['required', 'string', 'max:1000'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:300'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            CompanySetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Pengaturan profil perusahaan berhasil diperbarui secara global!');
    }
}