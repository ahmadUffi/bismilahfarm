<!-- Livestock Section -->
<section class="py-xl bg-surface" id="livestock">
    <div class="max-w-container-max mx-auto px-gutter">
        <div class="flex flex-col md:flex-row justify-between items-end gap-md mb-xl">
            <div>
                <h2 class="text-display-lg-mobile md:text-headline-md font-headline-md text-primary mb-xs" data-animate="fade-up">Pilih Kambingmu</h2>
                <p class="text-body-md text-on-surface-variant" data-animate="fade-up" data-delay="80">Koleksi ternak unggulan dengan standar kesehatan internasional.</p>
            </div>
            <!-- Filter Pills -->
            <div class="flex gap-sm overflow-x-auto pb-sm md:pb-0 scroll-hide">
                <button class="filter-pill active-filter px-md py-sm rounded-full border border-outline-variant font-data-bold whitespace-nowrap transition-all" data-filter="all">Semua</button>
                <button class="filter-pill px-md py-sm rounded-full border border-outline-variant font-data-bold whitespace-nowrap transition-all hover:bg-surface-container" data-filter="kecil">Kecil</button>
                <button class="filter-pill px-md py-sm rounded-full border border-outline-variant font-data-bold whitespace-nowrap transition-all hover:bg-surface-container" data-filter="sedang">Sedang</button>
                <button class="filter-pill px-md py-sm rounded-full border border-outline-variant font-data-bold whitespace-nowrap transition-all hover:bg-surface-container" data-filter="besar">Besar</button>
            </div>
        </div>

        <!-- Livestock Grid -->
        <div class="grid md:grid-cols-3 gap-lg" id="livestock-grid">
            @forelse($kambings as $kambing)
                <div class="livestock-card bg-surface-container-low rounded-xl overflow-hidden border border-outline-variant hover:shadow-md transition-all group"
                     data-category="{{ $kambing->category }}"
                     data-name="{{ $kambing->name }}"
                     data-price="{{ $kambing->price }}"
                     data-animate="scale-in"
                     data-delay="{{ $loop->index * 120 }}">
                    <div class="relative h-64 overflow-hidden">
                        @if($kambing->image_url)
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 alt="{{ $kambing->name }}" src="{{ $kambing->image_url }}">
                        @else
                            <div class="w-full h-full bg-surface-container flex items-center justify-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-6xl">pets</span>
                            </div>
                        @endif
                        @if($kambing->is_premium)
                            <div class="absolute top-sm right-sm bg-on-tertiary-container text-tertiary px-sm py-xs rounded font-data-bold text-xs uppercase">Premium</div>
                        @endif
                        @if($kambing->stock === 0)
                            <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
                                <span class="bg-white text-primary px-md py-sm rounded-lg font-data-bold uppercase tracking-wide">Stok Habis</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-md flex flex-col gap-sm">
                        <h3 class="text-headline-sm font-headline-sm text-primary">{{ $kambing->name }}</h3>
                        <div class="grid grid-cols-2 gap-xs border-y border-outline-variant py-sm">
                            <div class="text-label-md text-on-surface-variant">Berat: <span class="text-primary font-data-bold">{{ $kambing->weight ?: '-' }}</span></div>
                            <div class="text-label-md text-on-surface-variant">Umur: <span class="text-primary font-data-bold">{{ $kambing->age ?: '-' }}</span></div>
                        </div>
                        <div class="flex justify-between items-center pt-xs gap-sm">
                            <span class="text-headline-sm font-headline-sm text-secondary">{{ $kambing->price_formatted }}</span>
                            <span class="text-label-md font-data-bold {{ $kambing->stock > 0 ? 'text-primary' : 'text-error' }}">
                                Stok: {{ $kambing->stock }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-sm mt-xs">
                            <button type="button" @disabled($kambing->stock === 0) class="btn-beli bg-primary text-white py-sm rounded font-data-bold hover:bg-secondary transition-colors disabled:opacity-40 disabled:cursor-not-allowed">Beli</button>
                            <button type="button" @disabled($kambing->stock === 0) class="btn-cicil border border-primary text-primary py-sm rounded font-data-bold hover:bg-primary-fixed transition-colors disabled:opacity-40 disabled:cursor-not-allowed">Cicil</button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-body-md text-on-surface-variant col-span-3 text-center py-lg">Belum ada kambing tersedia saat ini.</p>
            @endforelse
        </div>
    </div>
</section>
