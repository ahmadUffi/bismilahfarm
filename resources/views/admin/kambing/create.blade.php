<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.kambing.index') }}"
               class="text-gray-400 hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-2xl">arrow_back</span>
            </a>
            <span class="material-symbols-outlined text-primary text-2xl">add_circle</span>
            <h2 class="text-xl font-bold text-primary" style="font-family: 'Lora', serif;">Tambah Kambing</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('admin.kambing.store') }}" method="POST" enctype="multipart/form-data">
                @include('admin.kambing._form')
            </form>
        </div>
    </div>
</x-app-layout>
