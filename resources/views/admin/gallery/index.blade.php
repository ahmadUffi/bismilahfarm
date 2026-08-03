<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-2xl">photo_library</span>
            <div>
                <h2 class="text-xl font-bold text-primary" style="font-family: 'Lora', serif;">Kelola Galeri</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $galleryImages->count() }} dari 8 gambar digunakan</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-8">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <span class="material-symbols-outlined text-primary text-[20px]">add_photo_alternate</span>
                <h3 class="font-semibold text-gray-800 text-sm">Tambah Gambar</h3>
            </div>

            @if ($galleryImages->count() < 8)
                <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload Gambar</label>
                        <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-gray-600 border border-dashed border-gray-300 rounded-lg p-3 bg-gray-50
                                      file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium
                                      file:bg-primary file:text-white hover:file:bg-secondary file:cursor-pointer">
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, atau WebP. Maksimal 4 MB.</p>
                        @error('image_file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <div class="flex-1 h-px bg-gray-200"></div>
                        atau gunakan URL gambar
                        <div class="flex-1 h-px bg-gray-200"></div>
                    </div>

                    <div>
                        <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                        @error('image_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan gambar <span class="text-gray-400 font-normal">(opsional)</span></label>
                        <input type="text" name="alt_text" value="{{ old('alt_text') }}" maxlength="255" placeholder="Contoh: Suasana kandang pagi hari"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                        @error('alt_text') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm rounded-lg hover:bg-secondary transition-colors font-medium">
                        <span class="material-symbols-outlined text-[17px]">add</span>
                        Tambah ke Galeri
                    </button>
                </form>
            @else
                <div class="px-6 py-5 bg-amber-50 text-amber-800 text-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">info</span>
                    Galeri sudah penuh. Hapus salah satu gambar sebelum menambahkan gambar baru.
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse ($galleryImages as $image)
                <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <img src="{{ $image->image_url }}" alt="{{ $image->alt_text ?: 'Gambar galeri' }}" class="w-full aspect-square object-cover">
                    <div class="p-3">
                        <p class="text-sm text-gray-600 truncate mb-3" title="{{ $image->alt_text }}">
                            {{ $image->alt_text ?: 'Tanpa keterangan' }}
                        </p>
                        <form action="{{ route('admin.gallery.destroy', $image) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus gambar ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex justify-center items-center gap-1.5 px-3 py-2 text-xs font-medium text-red-600 border border-red-200 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                <span class="material-symbols-outlined text-[15px]">delete</span>
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="sm:col-span-2 lg:col-span-4 bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-400">
                    <span class="material-symbols-outlined text-5xl block mb-2 opacity-30">photo_library</span>
                    <p class="text-sm">Belum ada gambar di galeri.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
