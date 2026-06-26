<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-2xl">dashboard</span>
            <h2 class="text-xl font-bold text-primary" style="font-family: 'Lora', serif;">Dashboard</h2>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                {{ session('status') }}
            </div>
        @endif

        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-primary rounded-xl p-6 flex items-start gap-4 shadow-sm">
                <div class="w-12 h-12 bg-white/15 rounded-xl flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-white text-2xl">pets</span>
                </div>
                <div>
                    <p class="text-white/70 text-sm">Total Kambing</p>
                    <p class="text-3xl font-bold text-on-tertiary-container mt-0.5">{{ $stats['total'] }}</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-6 flex items-start gap-4 shadow-sm border border-gray-100">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-green-700 text-2xl">visibility</span>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Tampil di Situs</p>
                    <p class="text-3xl font-bold text-green-700 mt-0.5">{{ $stats['active'] }}</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-6 flex items-start gap-4 shadow-sm border border-gray-100">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-amber-600 text-2xl">star</span>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Premium</p>
                    <p class="text-3xl font-bold text-amber-600 mt-0.5">{{ $stats['premium'] }}</p>
                </div>
            </div>
        </div>

        {{-- Recent Kambing --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">format_list_bulleted</span>
                    Kambing Terbaru
                </h3>
                <a href="{{ route('admin.kambing.create') }}"
                   class="flex items-center gap-1.5 px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-secondary transition-colors font-medium">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    Tambah Kambing
                </a>
            </div>

            @if ($recent->isEmpty())
                <div class="px-6 py-14 text-center text-gray-400">
                    <span class="material-symbols-outlined text-5xl block mb-2 opacity-30">pets</span>
                    <p class="text-sm">Belum ada data kambing.</p>
                </div>
            @else
                <ul class="divide-y divide-gray-50">
                    @foreach ($recent as $item)
                        <li class="flex items-center justify-between px-6 py-3.5 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3">
                                @if ($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                                         class="w-10 h-10 object-cover rounded-lg shadow-sm">
                                @else
                                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                        <span class="material-symbols-outlined text-[18px]">pets</span>
                                    </div>
                                @endif
                                <div>
                                    <span class="text-gray-800 font-medium text-sm">{{ $item->name }}</span>
                                    @if ($item->is_premium)
                                        <span class="ml-1.5 text-xs bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full">Premium</span>
                                    @endif
                                    <span class="block text-xs text-gray-400 capitalize">{{ $item->category }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-primary font-medium text-sm">{{ $item->price_formatted }}</span>
                                <a href="{{ route('admin.kambing.edit', $item) }}"
                                   class="text-gray-300 hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="px-6 py-3 border-t border-gray-50">
                    <a href="{{ route('admin.kambing.index') }}"
                       class="text-sm text-primary hover:underline flex items-center gap-1">
                        Lihat semua kambing
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
