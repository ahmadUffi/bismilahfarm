<!-- Advantages Section -->
<section class="py-xl bg-primary relative overflow-hidden" id="advantages">
    <div class="max-w-container-max mx-auto px-gutter relative z-10">
        <div class="text-center mb-xl">
            <h2 class="text-headline-md font-headline-md text-white" data-animate="fade-up">Mengapa {{ setting('site_name', 'Kandang Berkah') }}?</h2>
            <p class="text-body-md text-secondary-fixed opacity-80 mt-xs" data-animate="fade-up" data-delay="100">Kualitas yang kami jaga untuk ketenangan Anda beribadah.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-lg">
            @php
                $advantages = [
                    ['icon' => 'verified', 'title' => 'Bersertifikat Sehat', 'desc' => 'Sertifikasi kesehatan berkala dari dinas peternakan terkait.'],
                    ['icon' => 'local_shipping', 'title' => 'Gratis Antar', 'desc' => 'Pengiriman gratis untuk area sekitar dengan armada khusus.'],
                    ['icon' => 'support_agent', 'title' => 'Konsultasi Gratis', 'desc' => 'Konsultasi pemilihan hewan sesuai budget dan syariah.'],
                    ['icon' => 'currency_exchange', 'title' => 'Garansi Uang Kembali', 'desc' => 'Jaminan ganti baru atau uang kembali jika hewan tidak sesuai.'],
                ];
            @endphp
            @foreach($advantages as $adv)
                <div class="flex flex-col items-center text-center p-md bg-primary-container rounded-2xl" data-animate="scale-in" data-delay="{{ $loop->index * 150 }}">
                    <div class="w-16 h-16 bg-on-tertiary-container text-tertiary rounded-full flex items-center justify-center mb-md">
                        <span class="material-symbols-outlined text-3xl">{{ $adv['icon'] }}</span>
                    </div>
                    <h3 class="text-headline-sm font-headline-sm text-white mb-sm">{{ $adv['title'] }}</h3>
                    <p class="text-label-md text-secondary-fixed">{{ $adv['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
