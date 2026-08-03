{{-- Image Auto-Slider Section --}}
@if($galleryImages->isNotEmpty())
<section class="py-xl overflow-hidden" style="background-color: #071a10;" id="galeri">
    <div class="max-w-container-max mx-auto px-gutter text-center mb-xl" data-animate="fade-up">
        <h2 class="text-headline-md font-headline-md text-white">Suasana Kandang Kami</h2>
        <p class="text-body-md opacity-70 mt-xs" style="color: #a8c5b5;">Setiap hewan dirawat dengan penuh kasih untuk memberikan yang terbaik bagi Anda.</p>
    </div>

    @php $allImages = $galleryImages->concat($galleryImages); @endphp

    <div class="kb-slider-mask w-full overflow-hidden" data-animate="fade-in">
        <div class="kb-slider-track flex gap-6 w-max">
            @foreach($allImages as $img)
                <div class="kb-slider-img flex-shrink-0 w-48 h-48 md:w-64 md:h-64 lg:w-72 lg:h-72 rounded-2xl overflow-hidden shadow-xl">
                    <img src="{{ $img->image_url }}" alt="{{ $img->alt_text ?: 'Suasana kandang' }}" class="w-full h-full object-cover" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
