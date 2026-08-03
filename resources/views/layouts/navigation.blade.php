@php
    $navLinks = [
        ['route' => 'admin.dashboard',    'label' => 'Dashboard',   'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['route' => 'admin.kambing.index','label' => 'Kambing',     'icon' => 'pets',      'active' => request()->routeIs('admin.kambing.*')],
        ['route' => 'admin.gallery.index','label' => 'Galeri',      'icon' => 'photo_library', 'active' => request()->routeIs('admin.gallery.*')],
        ['route' => 'admin.settings.edit','label' => 'Pengaturan',  'icon' => 'settings',  'active' => request()->routeIs('admin.settings.*')],
    ];
@endphp

<nav x-data="{ open: false }" class="bg-primary shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            {{-- Brand --}}
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 shrink-0">
                    <span class="material-symbols-outlined text-on-tertiary-container">eco</span>
                    <span class="text-white font-semibold text-base hidden sm:block" style="font-family: 'Lora', serif;">
                        {{ setting('site_name', 'bismilahfarm') }}
                    </span>
                </a>

                {{-- Desktop Links --}}
                <div class="hidden sm:flex items-center gap-0.5">
                    @foreach($navLinks as $link)
                        <a href="{{ route($link['route']) }}"
                           class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium transition-all
                                  {{ $link['active']
                                     ? 'bg-white/15 text-on-tertiary-container'
                                     : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <span class="material-symbols-outlined text-[18px]">{{ $link['icon'] }}</span>
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                    <a href="{{ url('/') }}" target="_blank"
                       class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium text-white/60 hover:bg-white/10 hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                        Lihat Situs
                    </a>
                </div>
            </div>

            {{-- User Dropdown (Desktop) --}}
            <div class="hidden sm:block">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 px-3 py-2 rounded-lg text-white/75 hover:bg-white/10 hover:text-white transition-all text-sm font-medium">
                            <span class="material-symbols-outlined text-[18px]">account_circle</span>
                            <span>{{ Auth::user()->name }}</span>
                            <span class="material-symbols-outlined text-[16px] opacity-60">expand_more</span>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-gray-400">manage_accounts</span>
                                Profil &amp; Password
                            </span>
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();this.closest('form').submit();">
                                <span class="flex items-center gap-2 text-red-600">
                                    <span class="material-symbols-outlined text-[16px]">logout</span>
                                    Keluar
                                </span>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Hamburger --}}
            <button @click="open = !open"
                    class="sm:hidden p-2 rounded-lg text-white/75 hover:bg-white/10 hover:text-white transition-all">
                <span class="material-symbols-outlined" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" class="sm:hidden border-t border-white/10">
        <div class="px-4 pt-3 pb-2 space-y-0.5">
            @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium transition-all
                          {{ $link['active']
                             ? 'bg-white/15 text-on-tertiary-container'
                             : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-[18px]">{{ $link['icon'] }}</span>
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ url('/') }}" target="_blank"
               class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm text-white/60 hover:bg-white/10 hover:text-white transition-all">
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                Lihat Situs
            </a>
        </div>
        <div class="border-t border-white/10 px-4 py-3">
            <div class="flex items-center gap-2 mb-3">
                <span class="material-symbols-outlined text-white/50 text-[22px]">account_circle</span>
                <div>
                    <div class="text-white text-sm font-medium">{{ Auth::user()->name }}</div>
                    <div class="text-white/50 text-xs">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-2 px-3 py-2 text-sm text-white/75 hover:bg-white/10 rounded-lg transition-all">
                <span class="material-symbols-outlined text-[16px]">manage_accounts</span>
                Profil &amp; Password
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 text-sm text-red-300 hover:bg-white/10 rounded-lg transition-all">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>
