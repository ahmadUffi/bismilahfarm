@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kambing <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $kambing->name) }}" required
               class="w-full border-gray-300 rounded-md shadow-sm">
        @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
        <select name="category" class="w-full border-gray-300 rounded-md shadow-sm">
            @foreach (['kecil' => 'Kecil', 'sedang' => 'Sedang', 'besar' => 'Besar'] as $val => $label)
                <option value="{{ $val }}" @selected(old('category', $kambing->category) === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('category') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
        <input type="number" name="price" value="{{ old('price', $kambing->price) }}" required min="0"
               class="w-full border-gray-300 rounded-md shadow-sm">
        @error('price') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Berat</label>
        <input type="text" name="weight" value="{{ old('weight', $kambing->weight) }}" placeholder="mis. 35-40kg"
               class="w-full border-gray-300 rounded-md shadow-sm">
        @error('weight') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Umur</label>
        <input type="text" name="age" value="{{ old('age', $kambing->age) }}" placeholder="mis. 2 Tahun"
               class="w-full border-gray-300 rounded-md shadow-sm">
        @error('age') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $kambing->description) }}</textarea>
        @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2 border-t pt-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
        @if ($kambing->image_url)
            <img src="{{ $kambing->image_url }}" alt="{{ $kambing->name }}" class="w-32 h-32 object-cover rounded-md mb-2">
        @endif
        <input type="file" name="image_file" accept="image/*" class="block w-full text-sm text-gray-600">
        <p class="text-xs text-gray-400 mt-1">Unggah file gambar (jpg/png/webp, maks 4MB). Atau gunakan URL gambar di bawah.</p>
        @error('image_file') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror

        <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://... (opsional, URL gambar eksternal)"
               class="w-full border-gray-300 rounded-md shadow-sm mt-2">
        @error('image_url') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $kambing->sort_order ?? 0) }}" min="0"
               class="w-full border-gray-300 rounded-md shadow-sm">
    </div>

    <div class="flex items-center gap-6 pt-6">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $kambing->is_active)) class="rounded border-gray-300">
            <span class="text-sm text-gray-700">Tampilkan di situs</span>
        </label>
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_premium" value="1" @checked(old('is_premium', $kambing->is_premium)) class="rounded border-gray-300">
            <span class="text-sm text-gray-700">Tandai Premium</span>
        </label>
    </div>
</div>

<div class="flex items-center gap-3 mt-8">
    <button type="submit" class="px-5 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">Simpan</button>
    <a href="{{ route('admin.kambing.index') }}" class="px-5 py-2 text-sm text-gray-600 hover:text-gray-900">Batal</a>
</div>
