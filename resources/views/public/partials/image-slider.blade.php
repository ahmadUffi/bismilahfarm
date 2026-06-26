{{-- Image Auto-Slider Section --}}
<section class="py-xl overflow-hidden" style="background-color: #071a10;" id="galeri">
    <div class="max-w-container-max mx-auto px-gutter text-center mb-xl" data-animate="fade-up">
        <h2 class="text-headline-md font-headline-md text-white">Suasana Kandang Kami</h2>
        <p class="text-body-md opacity-70 mt-xs" style="color: #a8c5b5;">Setiap hewan dirawat dengan penuh kasih untuk memberikan yang terbaik bagi Anda.</p>
    </div>

    @php
        $sliderImages = [
            ['url' => 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?q=80&w=800&auto=format&fit=crop', 'alt' => 'Alam terbuka'],
            ['url' => 'https://images.unsplash.com/photo-1472396961693-142e6e269027?q=80&w=800&auto=format&fit=crop', 'alt' => 'Padang hijau'],
            ['url' => 'https://images.unsplash.com/photo-1505142468610-359e7d316be0?q=80&w=800&auto=format&fit=crop', 'alt' => 'Alam segar'],
            ['url' => 'https://images.unsplash.com/photo-1482881497185-d4a9ddbe4151?q=80&w=800&auto=format&fit=crop', 'alt' => 'Suasana peternakan 1'],
            ['url' => 'https://plus.unsplash.com/premium_photo-1673264933212-d78737f38e48?q=80&w=800&auto=format&fit=crop', 'alt' => 'Suasana peternakan 2'],
            ['url' => 'https://plus.unsplash.com/premium_photo-1711434824963-ca894373272e?q=80&w=800&auto=format&fit=crop', 'alt' => 'Kandang berkah 1'],
            ['url' => 'https://plus.unsplash.com/premium_photo-1675705721263-0bbeec261c49?q=80&w=800&auto=format&fit=crop', 'alt' => 'Kandang berkah 2'],
            ['url' => 'https://images.unsplash.com/photo-1524799526615-766a9833dec0?q=80&w=800&auto=format&fit=crop', 'alt' => 'Desa hijau'],
        ];
        $allImages = array_merge($sliderImages, $sliderImages);
    @endphp

    <div class="kb-slider-mask w-full overflow-hidden" data-animate="fade-in">
        <div class="kb-slider-track flex gap-6 w-max">
            @foreach($allImages as $img)
                <div class="kb-slider-img flex-shrink-0 w-48 h-48 md:w-64 md:h-64 lg:w-72 lg:h-72 rounded-2xl overflow-hidden shadow-xl">
                    <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}" class="w-full h-full object-cover" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>
</section>
