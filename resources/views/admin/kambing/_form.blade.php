@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            Nama Kambing <span class="text-red-500">*</span>
        </label>
        <input type="text" name="name" value="{{ old('name', $kambing->name) }}" required
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition
                      {{ $errors->has('name') ? 'border-red-400' : '' }}">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            Kategori <span class="text-red-500">*</span>
        </label>
        <select name="category"
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                       focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
            @foreach (['kecil' => 'Kecil', 'sedang' => 'Sedang', 'besar' => 'Besar'] as $val => $label)
                <option value="{{ $val }}" @selected(old('category', $kambing->category) === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            Harga (Rp) <span class="text-red-500">*</span>
        </label>
        <input type="number" name="price" value="{{ old('price', $kambing->price) }}" required min="0"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition
                      {{ $errors->has('price') ? 'border-red-400' : '' }}">
        @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            Stok <span class="text-red-500">*</span>
        </label>
        <input type="number" name="stock" value="{{ old('stock', $kambing->stock ?? 0) }}" required min="0"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition
                      {{ $errors->has('stock') ? 'border-red-400' : '' }}">
        <p class="text-xs text-gray-400 mt-1">Isi 0 jika stok sedang habis.</p>
        @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Berat</label>
        <input type="text" name="weight" value="{{ old('weight', $kambing->weight) }}"
               placeholder="mis. 35–40 kg"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
        @error('weight') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Umur</label>
        <input type="text" name="age" value="{{ old('age', $kambing->age) }}"
               placeholder="mis. 2 Tahun"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
        @error('age') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
        <textarea name="description" rows="3"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm resize-none
                         focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">{{ old('description', $kambing->description) }}</textarea>
        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Gambar --}}
    <div class="md:col-span-2 border-t border-gray-100 pt-5">
        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar</label>
        @if ($kambing->image_url)
            <img src="{{ $kambing->image_url }}" alt="{{ $kambing->name }}"
                 class="w-32 h-32 object-cover rounded-xl shadow-sm mb-3 border border-gray-100">
        @endif
        <div class="space-y-2">
            <label class="flex items-center gap-3 p-3 border border-dashed border-gray-300 rounded-lg bg-gray-50 hover:bg-gray-100 transition cursor-pointer">
                <span class="material-symbols-outlined text-gray-400 text-[20px] shrink-0">upload_file</span>
                <div class="flex-1 min-w-0">
                    <input type="file" name="image_file" accept="image/*"
                           class="block w-full text-sm text-gray-600
                                  file:mr-2 file:py-1 file:px-3 file:rounded file:border-0
                                  file:text-xs file:font-medium file:bg-primary file:text-white
                                  hover:file:bg-secondary file:cursor-pointer file:transition-colors">
                    <p class="text-xs text-gray-400 mt-0.5">JPG / PNG / WebP &bull; Maks. 4 MB</p>
                </div>
            </label>
            @error('image_file') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

            <div class="flex items-center gap-2 text-xs text-gray-400">
                <div class="flex-1 h-px bg-gray-200"></div>
                atau URL gambar eksternal
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <input type="url" name="image_url" value="{{ old('image_url') }}"
                   placeholder="https://..."
                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                          focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
            @error('image_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Urutan + Toggle --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Urutan Tampil</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $kambing->sort_order ?? 0) }}" min="0"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
    </div>

    <div class="flex flex-col gap-4 pt-4">
        <label class="flex items-center gap-3 cursor-pointer select-none">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $kambing->is_active))
                   class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary">
            <div>
                <span class="text-sm font-medium text-gray-700">Tampilkan di situs</span>
                <p class="text-xs text-gray-400">Kambing muncul di halaman publik</p>
            </div>
        </label>
        <label class="flex items-center gap-3 cursor-pointer select-none">
            <input type="checkbox" name="is_premium" value="1"
                   @checked(old('is_premium', $kambing->is_premium))
                   class="w-4 h-4 rounded border-gray-300 text-amber-500 focus:ring-amber-400">
            <div>
                <span class="text-sm font-medium text-gray-700">Tandai Premium</span>
                <p class="text-xs text-gray-400">Badge "Premium" &amp; tampil di hero</p>
            </div>
        </label>
    </div>
</div>

<div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-100">
    <button type="submit"
            class="flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm rounded-lg hover:bg-secondary transition-colors font-medium">
        <span class="material-symbols-outlined text-[16px]">save</span>
        Simpan
    </button>
    <a href="{{ route('admin.kambing.index') }}"
       class="flex items-center gap-2 px-5 py-2.5 text-sm text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Batal
    </a>
</div>
