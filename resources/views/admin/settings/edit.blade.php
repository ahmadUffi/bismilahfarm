<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-2xl">settings</span>
            <h2 class="text-xl font-bold text-primary" style="font-family: 'Lora', serif;">Pengaturan Situs</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 pb-8">

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            @php
                $val = fn ($key) => old($key, $settings[$key] ?? '');
                $input = 'w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition';
            @endphp

            {{-- Identitas & Hero --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <span class="material-symbols-outlined text-primary text-[20px]">storefront</span>
                    <h3 class="font-semibold text-gray-800 text-sm">Identitas &amp; Hero</h3>
                </div>
                <div class="px-6 py-5 grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Situs</label>
                        <input type="text" name="site_name" value="{{ $val('site_name') }}" class="{{ $input }}">
                        @error('site_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Hero</label>
                        <input type="text" name="hero_title" value="{{ $val('hero_title') }}" class="{{ $input }}">
                        @error('hero_title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Subjudul Hero</label>
                        <textarea name="hero_subtitle" rows="2" class="{{ $input }}">{{ $val('hero_subtitle') }}</textarea>
                        @error('hero_subtitle') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Hero</label>
                        @php
                            $heroImage = $settings['hero_image'] ?? null;
                            $heroImageUrl = $heroImage ? \Illuminate\Support\Facades\Storage::url($heroImage) : asset('images/perternak.png');
                        @endphp
                        <img src="{{ $heroImageUrl }}" alt="Gambar hero saat ini" class="w-full max-w-sm aspect-square object-cover rounded-xl shadow-sm border border-gray-100 mb-3">
                        <input type="file" name="hero_image_file" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-gray-600 border border-dashed border-gray-300 rounded-lg p-3 bg-gray-50
                                      file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium
                                      file:bg-primary file:text-white hover:file:bg-secondary file:cursor-pointer">
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, atau WebP. Maksimal 4 MB. Disarankan gambar persegi.</p>
                        @error('hero_image_file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Kontak & Sosmed --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <span class="material-symbols-outlined text-primary text-[20px]">share</span>
                    <h3 class="font-semibold text-gray-800 text-sm">Kontak &amp; Media Sosial</h3>
                </div>
                <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[15px] text-green-600">chat</span>
                            Nomor WhatsApp
                        </label>
                        <input type="text" name="whatsapp_number" value="{{ $val('whatsapp_number') }}"
                               placeholder="6281234567890" class="{{ $input }}">
                        <p class="text-xs text-gray-400 mt-1">Format internasional tanpa +, mis. 6281234567890</p>
                        @error('whatsapp_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Telepon (tampilan)</label>
                        <input type="text" name="contact_phone" value="{{ $val('contact_phone') }}" class="{{ $input }}">
                        @error('contact_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" name="contact_email" value="{{ $val('contact_email') }}" class="{{ $input }}">
                        @error('contact_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[15px] text-pink-500">photo_camera</span>
                            Instagram URL
                        </label>
                        <input type="url" name="instagram_url" value="{{ $val('instagram_url') }}"
                               placeholder="https://instagram.com/..." class="{{ $input }}">
                        @error('instagram_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[15px] text-blue-500">thumb_up</span>
                            Facebook URL
                        </label>
                        <input type="url" name="facebook_url" value="{{ $val('facebook_url') }}"
                               placeholder="https://facebook.com/..." class="{{ $input }}">
                        @error('facebook_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[15px] text-gray-800">music_note</span>
                            TikTok URL
                        </label>
                        <input type="url" name="tiktok_url" value="{{ $val('tiktok_url') }}"
                               placeholder="https://www.tiktok.com/@username" class="{{ $input }}">
                        @error('tiktok_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <span class="material-symbols-outlined text-primary text-[20px]">article</span>
                    <h3 class="font-semibold text-gray-800 text-sm">Footer</h3>
                </div>
                <div class="px-6 py-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tagline Footer</label>
                    <textarea name="footer_tagline" rows="2" class="{{ $input }}">{{ $val('footer_tagline') }}</textarea>
                    @error('footer_tagline') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <button type="submit"
                        class="flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm rounded-lg hover:bg-secondary transition-colors font-medium">
                    <span class="material-symbols-outlined text-[16px]">save</span>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
