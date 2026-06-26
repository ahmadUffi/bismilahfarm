<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Kelola Kambing') }}</h2>
            <a href="{{ route('admin.kambing.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">+ Tambah Kambing</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white p-4 rounded-lg shadow-sm">
                <form method="GET" class="flex flex-wrap gap-3 items-end">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Cari nama</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="border-gray-300 rounded-md text-sm" placeholder="Nama kambing...">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Kategori</label>
                        <select name="category" class="border-gray-300 rounded-md text-sm">
                            <option value="">Semua</option>
                            @foreach (['kecil' => 'Kecil', 'sedang' => 'Sedang', 'besar' => 'Besar'] as $val => $label)
                                <option value="{{ $val }}" @selected(request('category') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="px-4 py-2 bg-gray-700 text-white text-sm rounded-md hover:bg-gray-600">Filter</button>
                    @if (request()->hasAny(['q', 'category']))
                        <a href="{{ route('admin.kambing.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Reset</a>
                    @endif
                </form>
            </div>

            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">Gambar</th>
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-left">Kategori</th>
                                <th class="px-4 py-3 text-left">Berat</th>
                                <th class="px-4 py-3 text-left">Harga</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($kambings as $kambing)
                                <tr>
                                    <td class="px-4 py-3">
                                        @if ($kambing->image_url)
                                            <img src="{{ $kambing->image_url }}" alt="{{ $kambing->name }}" class="w-14 h-14 object-cover rounded-md">
                                        @else
                                            <div class="w-14 h-14 bg-gray-100 rounded-md flex items-center justify-center text-gray-400 text-xs">N/A</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-800">
                                        {{ $kambing->name }}
                                        @if ($kambing->is_premium)
                                            <span class="ml-1 text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full">Premium</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 capitalize text-gray-600">{{ $kambing->category }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $kambing->weight ?: '-' }}</td>
                                    <td class="px-4 py-3 text-gray-800">{{ $kambing->price_formatted }}</td>
                                    <td class="px-4 py-3">
                                        @if ($kambing->is_active)
                                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Aktif</span>
                                        @else
                                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.kambing.edit', $kambing) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                        <form action="{{ route('admin.kambing.destroy', $kambing) }}" method="POST" class="inline ml-2" onsubmit="return confirm('Hapus kambing ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:text-red-800">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada data kambing.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $kambings->links() }}</div>

        </div>
    </div>
</x-app-layout>
