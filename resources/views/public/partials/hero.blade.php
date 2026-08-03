<!-- Hero Section -->
<section class="relative bg-primary pt-32 pb-xl overflow-hidden">
    <div class="max-w-container-max mx-auto px-gutter relative z-10 grid md:grid-cols-2 gap-xl items-center">
        <div class="flex flex-col gap-md">
            <h1 class="text-display-lg-mobile md:text-display-lg font-display-lg text-white leading-tight" data-animate="fade-up">
                {{ setting('hero_title', 'Kambing Segar Langsung dari Kandang ke Meja Anda') }}
            </h1>
            <p class="text-body-lg text-secondary-fixed opacity-90 max-w-lg" data-animate="fade-up" data-delay="100">
                {{ setting('hero_subtitle') }}
            </p>
            <div class="flex gap-md mt-sm" data-animate="fade-up" data-delay="200">
                <a class="bg-on-tertiary-container text-tertiary px-lg py-md rounded-lg font-data-bold text-center hover:shadow-lg transition-all duration-300" href="#livestock">
                    Lihat Kambing
                </a>
            </div>
            <!-- Stats Grid -->
            <div class="grid grid-cols-3 gap-md pt-lg border-t border-primary-container">
                <div data-animate="slide-right" data-delay="300">
                    <span class="text-headline-sm font-headline-sm text-on-tertiary-container block">{{ $kambings->sum('stock') }}+</span>
                    <span class="text-label-md text-surface-variant">Kambing Tersedia</span>
                </div>
                <div data-animate="slide-right" data-delay="420">
                    <span class="text-headline-sm font-headline-sm text-on-tertiary-container block">24 Jam</span>
                    <span class="text-label-md text-surface-variant">Pengiriman Cepat</span>
                </div>
                <div data-animate="slide-right" data-delay="540">
                    <span class="text-headline-sm font-headline-sm text-on-tertiary-container block">100%</span>
                    <span class="text-label-md text-surface-variant">Bersertifikat Sehat</span>
                </div>
            </div>
        </div>
        <div class="hidden md:flex justify-center relative">
            <div class="absolute -inset-10 bg-on-tertiary-container opacity-10 rounded-full blur-3xl"></div>
            @php
                $heroImage = setting('hero_image');
                $heroImageUrl = $heroImage ? \Illuminate\Support\Facades\Storage::url($heroImage) : asset('images/perternak.png');
            @endphp
            <img alt="Peternak bersama kambing di kandang" class="relative z-10 w-full max-w-md rounded-2xl object-cover shadow-2xl aspect-square" src="{{ $heroImageUrl }}" data-animate="scale-in" data-delay="300">
        </div>
    </div>
</section>
