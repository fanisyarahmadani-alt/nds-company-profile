<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Menampilkan daftar tabel layanan dengan paginasi
     */
    public function index(): View
    {
        $services = Service::latest()->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    /**
     * Menampilkan form tambah layanan baru
     */
    public function create(): View
    {
        return view('admin.services.create');
    }

    /**
     * Menyimpan layanan baru ke database
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:150', 'unique:services,title'],
            'icon'        => ['required', 'string', 'max:60'],
            'excerpt'     => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active');

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan "' . $validated['title'] . '" berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit layanan (Route Model Binding)
     */
    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Memperbarui data layanan di database
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:150', 'unique:services,title,' . $service->id],
            'icon'        => ['required', 'string', 'max:60'],
            'excerpt'     => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active');

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan "' . $service->title . '" berhasil diperbarui!');
    }

    /**
     * Menghapus data layanan dari database
     */
    public function destroy(Service $service): RedirectResponse
    {
        $title = $service->title;
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan "' . $title . '" telah dihapus.');
    }
}