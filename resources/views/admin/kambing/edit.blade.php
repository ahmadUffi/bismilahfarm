<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Kambing') }}: {{ $kambing->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form action="{{ route('admin.kambing.update', $kambing) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.kambing._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
