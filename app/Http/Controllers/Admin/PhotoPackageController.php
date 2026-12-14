<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotoPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoPackageController extends Controller
{
    // Tampilkan daftar paket foto
    public function index()
    {
        $packages = PhotoPackage::orderBy('name')->get();
        return view('admin.packages.index', compact('packages'));
    }

    // Tampilkan form untuk menambahkan paket foto baru
    public function create()
    {
        return view('admin.packages.create');
    }

    // Simpan paket foto baru ke database
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'location' => 'required|in:indoor,outdoor',
            'category' => 'required|string|in:corporate,ultah,dokumentasi,lamaran,martupol,personal,keluarga,maternity,wedding',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        // Add subcategory validation for wedding
        if ($request->category === 'wedding') {
            $rules['subcategory'] = 'required|in:prewedding,akad,resepsi';
        }

        $validated = $request->validate($rules);

        // Simpan foto ke storage
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('package-photos', 'public');
        }

        unset($validated['image']);
        PhotoPackage::create($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket foto berhasil ditambahkan.');
    }

    // Tampilkan form untuk mengedit paket foto
    public function edit(PhotoPackage $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    // Update paket foto di database
    public function update(Request $request, PhotoPackage $package)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'location' => 'required|in:indoor,outdoor',
            'category' => 'required|string|in:corporate,ultah,dokumentasi,lamaran,martupol,personal,keluarga,maternity,wedding',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        // Add subcategory validation for wedding
        if ($request->category === 'wedding') {
            $rules['subcategory'] = 'required|in:prewedding,akad,resepsi';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('image')) {
            $oldImage = $package->image_path;
            $newImage = $request->file('image')->store('package-photos', 'public');

            $validated['image_path'] = $newImage;
            unset($validated['image']);

            $package->update($validated);

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            unset($validated['image']);
            $package->update($validated);
        }

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket foto berhasil diperbarui.');
    }

    public function deleteImage(PhotoPackage $package)
    {
        if ($package->image_path) {
            Storage::disk('public')->delete($package->image_path);
            $package->update(['image_path' => null]);
        }

        return redirect()->route('admin.packages.edit', $package)
            ->with('success', 'Foto paket berhasil dihapus.');
    }

    // Hapus paket foto di database
    public function destroy(PhotoPackage $package)
    {
        if ($package->image_path) {
            Storage::disk('public')->delete($package->image_path);
        }

        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket foto berhasil dihapus.');
    }
}
