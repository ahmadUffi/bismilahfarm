<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Pengaturan Situs') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @php
                        $val = fn ($key) => old($key, $settings[$key] ?? '');
                    @endphp

                    <div>
                        <h3 class="font-semibold text-gray-800 mb-3">Identitas & Hero</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Situs</label>
                                <input type="text" name="site_name" value="{{ $val('site_name') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                                @error('site_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Hero</label>
                                <input type="text" name="hero_title" value="{{ $val('hero_title') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                                @error('hero_title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Subjudul Hero</label>
                                <textarea name="hero_subtitle" rows="2" class="w-full border-gray-300 rounded-md shadow-sm">{{ $val('hero_subtitle') }}</textarea>
                                @error('hero_subtitle') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <h3 class="font-semibold text-gray-800 mb-3">Kontak & Media Sosial</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                                <input type="text" name="whatsapp_number" value="{{ $val('whatsapp_number') }}" placeholder="6281234567890" class="w-full border-gray-300 rounded-md shadow-sm">
                                <p class="text-xs text-gray-400 mt-1">Format internasional tanpa +, mis. 6281234567890</p>
                                @error('whatsapp_number') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Telepon (tampilan)</label>
                                <input type="text" name="contact_phone" value="{{ $val('contact_phone') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                                @error('contact_phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="contact_email" value="{{ $val('contact_email') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                                @error('contact_email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                                <input type="url" name="instagram_url" value="{{ $val('instagram_url') }}" placeholder="https://instagram.com/..." class="w-full border-gray-300 rounded-md shadow-sm">
                                @error('instagram_url') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                                <input type="url" name="facebook_url" value="{{ $val('facebook_url') }}" placeholder="https://facebook.com/..." class="w-full border-gray-300 rounded-md shadow-sm">
                                @error('facebook_url') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <h3 class="font-semibold text-gray-800 mb-3">Footer</h3>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tagline Footer</label>
                            <textarea name="footer_tagline" rows="2" class="w-full border-gray-300 rounded-md shadow-sm">{{ $val('footer_tagline') }}</textarea>
                            @error('footer_tagline') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="px-5 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">Simpan Pengaturan</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
