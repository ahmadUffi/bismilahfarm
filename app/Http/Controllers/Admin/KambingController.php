<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKambingRequest;
use App\Http\Requests\UpdateKambingRequest;
use App\Models\Kambing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KambingController extends Controller
{
    public function index(Request $request)
    {
        $kambings = Kambing::query()
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kambing.index', compact('kambings'));
    }

    public function create()
    {
        $kambing = new Kambing(['is_active' => true, 'category' => 'sedang']);

        return view('admin.kambing.create', compact('kambing'));
    }

    public function store(StoreKambingRequest $request)
    {
        $data = $this->extractData($request);

        Kambing::create($data);

        return redirect()->route('admin.kambing.index')
            ->with('status', 'Kambing berhasil ditambahkan.');
    }

    public function edit(Kambing $kambing)
    {
        return view('admin.kambing.edit', compact('kambing'));
    }

    public function update(UpdateKambingRequest $request, Kambing $kambing)
    {
        $data = $this->extractData($request, $kambing);

        $kambing->update($data);

        return redirect()->route('admin.kambing.index')
            ->with('status', 'Kambing berhasil diperbarui.');
    }

    public function destroy(Kambing $kambing)
    {
        // Hapus gambar lokal jika ada (bukan URL eksternal).
        if ($kambing->image && ! Str::startsWith($kambing->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($kambing->image);
        }

        $kambing->delete();

        return redirect()->route('admin.kambing.index')
            ->with('status', 'Kambing berhasil dihapus.');
    }

    /**
     * Susun data tersimpan dari request, menangani upload / URL gambar.
     */
    protected function extractData(StoreKambingRequest $request, ?Kambing $kambing = null): array
    {
        $data = $request->only([
            'name', 'category', 'weight', 'age', 'price', 'stock',
            'is_premium', 'is_active', 'description', 'sort_order',
        ]);

        if ($request->hasFile('image_file')) {
            // Hapus gambar lokal lama bila ada.
            if ($kambing && $kambing->image && ! Str::startsWith($kambing->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($kambing->image);
            }
            $data['image'] = $request->file('image_file')->store('kambing', 'public');
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url');
        }

        return $data;
    }
}
