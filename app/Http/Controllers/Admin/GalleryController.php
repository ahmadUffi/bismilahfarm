<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGalleryImageRequest;
use App\Models\GalleryImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $galleryImages = GalleryImage::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.gallery.index', compact('galleryImages'));
    }

    public function store(StoreGalleryImageRequest $request): RedirectResponse
    {
        if (GalleryImage::count() >= GalleryImage::MAX_IMAGES) {
            return back()
                ->withInput()
                ->withErrors(['image_file' => 'Galeri sudah mencapai batas maksimal 8 gambar.']);
        }

        $image = $request->hasFile('image_file')
            ? $request->file('image_file')->store('gallery', 'public')
            : $request->string('image_url')->toString();

        GalleryImage::create([
            'image' => $image,
            'alt_text' => $request->input('alt_text'),
            'sort_order' => (int) GalleryImage::max('sort_order') + 1,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Gambar galeri berhasil ditambahkan.');
    }

    public function destroy(GalleryImage $galleryImage): RedirectResponse
    {
        if (! Str::startsWith($galleryImage->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($galleryImage->image);
        }

        $galleryImage->delete();

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Gambar galeri berhasil dihapus.');
    }
}
