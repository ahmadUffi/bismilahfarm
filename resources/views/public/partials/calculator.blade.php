<!-- Calculator Section -->
<section class="py-xl bg-surface" id="calculator">
    <div class="max-w-container-max mx-auto px-gutter grid md:grid-cols-12 gap-xl items-center">
        <div class="md:col-span-5 order-last md:order-first">
            <h2 class="text-display-lg-mobile md:text-headline-md font-headline-md text-primary mb-md" data-animate="fade-up">Simulasi Cicilan</h2>
            <p class="text-body-lg text-on-surface-variant mb-lg" data-animate="fade-up" data-delay="80">Hitung rencana keuangan Anda secara transparan tanpa biaya tersembunyi. Keberkahan dimulai dari perencanaan yang matang.</p>
            <div class="bg-primary text-white p-lg rounded-2xl relative overflow-hidden" data-animate="scale-in" data-delay="160">
                <div class="relative z-10">
                    <span class="text-label-md opacity-70 block mb-xs">Estimasi Cicilan</span>
                    <h4 class="text-display-lg font-display-lg text-on-tertiary-container" id="calc-monthly">Rp&nbsp;0</h4>
                    <p class="text-label-md mt-md">Per Bulan</p>
                </div>
                <div class="absolute right-[-20px] bottom-[-20px] opacity-10">
                    <span class="material-symbols-outlined text-[150px]">calculate</span>
                </div>
            </div>
        </div>
        <div class="md:col-span-7 bg-surface-container-low p-lg rounded-2xl border border-outline-variant shadow-sm order-first md:order-last" data-animate="fade-up" data-delay="100">
            <form class="flex flex-col gap-lg" id="installment-form">
                <!-- Dropdown Select -->
                <div>
                    <label class="block text-label-md font-data-bold text-primary mb-sm">Pilih Kambing</label>
                    <select class="w-full bg-white border border-outline-variant rounded-lg p-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none" id="goat-select">
                        @forelse($kambings->where('stock', '>', 0) as $kambing)
                            <option value="{{ $kambing->price }}" data-name="{{ $kambing->name }}">{{ $kambing->name }} - {{ $kambing->price_formatted }}</option>
                        @empty
                            <option value="0" data-name="-">Belum ada kambing tersedia</option>
                        @endforelse
                    </select>
                </div>
                <!-- DP Slider -->
                <div>
                    <div class="flex justify-between items-center mb-sm">
                        <label class="text-label-md font-data-bold text-primary">Uang Muka (DP)</label>
                        <span class="text-secondary font-data-bold" id="dp-value-label">30%</span>
                    </div>
                    <input class="w-full h-2 bg-outline-variant rounded-lg appearance-none cursor-pointer accent-primary" id="dp-slider" max="50" min="10" step="5" type="range" value="30">
                </div>
                <!-- Tenor Toggle -->
                <div>
                    <label class="block text-label-md font-data-bold text-primary mb-sm">Tenor (Bulan)</label>
                    <div class="flex gap-sm" id="tenor-options">
                        <button class="tenor-pill flex-1 py-sm border border-outline-variant rounded-lg font-data-bold hover:bg-surface-container active-filter" data-tenor="3" type="button">3</button>
                        <button class="tenor-pill flex-1 py-sm border border-outline-variant rounded-lg font-data-bold hover:bg-surface-container" data-tenor="6" type="button">6</button>
                        <button class="tenor-pill flex-1 py-sm border border-outline-variant rounded-lg font-data-bold hover:bg-surface-container" data-tenor="9" type="button">9</button>
                        <button class="tenor-pill flex-1 py-sm border border-outline-variant rounded-lg font-data-bold hover:bg-surface-container" data-tenor="12" type="button">12</button>
                    </div>
                </div>
                <!-- Summary -->
                <div class="grid grid-cols-2 gap-md border-t border-outline-variant pt-md">
                    <div>
                        <span class="block text-xs text-on-surface-variant uppercase">Total Harga</span>
                        <span class="font-data-bold text-primary" id="calc-total">Rp&nbsp;0</span>
                    </div>
                    <div>
                        <span class="block text-xs text-on-surface-variant uppercase">Uang Muka (DP)</span>
                        <span class="font-data-bold text-primary" id="calc-dp-amount">Rp&nbsp;0</span>
                    </div>
                </div>
                <button class="bg-on-tertiary-container text-tertiary w-full py-md rounded-xl font-headline-sm hover:scale-[0.98] transition-transform" type="button" id="order-btn">
                    Pesan Sekarang
                </button>
            </form>
        </div>
    </div>
</section>
