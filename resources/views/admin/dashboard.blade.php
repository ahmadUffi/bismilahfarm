<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Total Kambing</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Tampil di Situs</p>
                    <p class="text-3xl font-bold text-green-700 mt-1">{{ $stats['active'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Premium</p>
                    <p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['premium'] }}</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-800">Kambing Terbaru</h3>
                    <a href="{{ route('admin.kambing.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">+ Tambah Kambing</a>
                </div>
                @if ($recent->isEmpty())
                    <p class="text-gray-500 text-sm">Belum ada data kambing.</p>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach ($recent as $item)
                            <li class="flex items-center justify-between py-3">
                                <span class="text-gray-700">{{ $item->name }}</span>
                                <span class="text-gray-500 text-sm">{{ $item->price_formatted }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
