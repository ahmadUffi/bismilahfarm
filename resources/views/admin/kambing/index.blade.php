<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">pets</span>
                <h2 class="text-xl font-bold text-primary" style="font-family: 'Lora', serif;">Kelola Kambing</h2>
            </div>
            <a href="{{ route('admin.kambing.create') }}"
               class="flex items-center gap-1.5 px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-secondary transition-colors font-medium">
                <span class="material-symbols-outlined text-[16px]">add</span>
                Tambah Kambing
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                {{ session('status') }}
            </div>
        @endif

        {{-- Filter --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-5 py-4">
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1.5">Cari nama</label>
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"
                           placeholder="Nama kambing...">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1.5">Kategori</label>
                    <select name="category"
                            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                        <option value="">Semua</option>
                        @foreach (['kecil' => 'Kecil', 'sedang' => 'Sedang', 'besar' => 'Besar'] as $val => $label)
                            <option value="{{ $val }}" @selected(request('category') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="flex items-center gap-1.5 px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-secondary transition-colors font-medium">
                    <span class="material-symbols-outlined text-[16px]">search</span>
                    Filter
                </button>
                @if (request()->hasAny(['q', 'category']))
                    <a href="{{ route('admin.kambing.index') }}"
                       class="flex items-center gap-1 px-4 py-2 text-sm text-gray-500 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-primary text-white text-xs uppercase tracking-wide">
                            <th class="px-4 py-3 text-left font-medium">Gambar</th>
                            <th class="px-4 py-3 text-left font-medium">Nama</th>
                            <th class="px-4 py-3 text-left font-medium">Kategori</th>
                            <th class="px-4 py-3 text-left font-medium">Berat</th>
                            <th class="px-4 py-3 text-left font-medium">Harga</th>
                            <th class="px-4 py-3 text-left font-medium">Stok</th>
                            <th class="px-4 py-3 text-left font-medium">Status</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($kambings as $kambing)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3">
                                    @if ($kambing->image_url)
                                        <img src="{{ $kambing->image_url }}" alt="{{ $kambing->name }}"
                                             class="w-14 h-14 object-cover rounded-lg shadow-sm">
                                    @else
                                        <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center text-gray-300">
                                            <span class="material-symbols-outlined">pets</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-medium text-gray-800">{{ $kambing->name }}</span>
                                    @if ($kambing->is_premium)
                                        <span class="ml-1.5 text-xs bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full font-medium">Premium</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $kambing->category === 'besar'  ? 'bg-primary/10 text-primary'
                                        : ($kambing->category === 'sedang' ? 'bg-secondary/10 text-secondary'
                                                                           : 'bg-gray-100 text-gray-600') }}">
                                        {{ ucfirst($kambing->category) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $kambing->weight ?: '—' }}</td>
                                <td class="px-4 py-3 font-medium text-primary">{{ $kambing->price_formatted }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $kambing->stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $kambing->stock > 0 ? $kambing->stock . ' tersedia' : 'Habis' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($kambing->is_active)
                                        <span class="inline-flex items-center gap-1 text-xs bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-medium">
                                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-xs bg-gray-100 text-gray-500 px-2.5 py-1 rounded-full font-medium">
                                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.kambing.edit', $kambing) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-primary border border-primary/30 rounded-lg hover:bg-primary hover:text-white transition-all">
                                        <span class="material-symbols-outlined text-[14px]">edit</span>
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.kambing.destroy', $kambing) }}" method="POST"
                                          class="inline ml-1.5"
                                          onsubmit="return confirm('Yakin hapus {{ addslashes($kambing->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-red-600 border border-red-200 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                            <span class="material-symbols-outlined text-[14px]">delete</span>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-16 text-center text-gray-400">
                                    <span class="material-symbols-outlined text-5xl block mb-2 opacity-30">pets</span>
                                    <p class="text-sm">Belum ada data kambing.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $kambings->links() }}</div>

    </div>
</x-app-layout>
