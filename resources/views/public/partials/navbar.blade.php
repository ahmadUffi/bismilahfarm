<!-- Navbar -->
<nav class="fixed top-0 w-full z-50 bg-primary shadow-sm" id="navbar">
    <div class="flex justify-between items-center max-w-container-max mx-auto px-gutter py-sm">
        <div class="flex items-center gap-xs">
            <a href="#" class="text-headline-sm font-headline-sm font-bold text-surface">{{ setting('site_name', 'Kandang Berkah') }}</a>
        </div>
        <!-- Desktop Nav -->
        <div class="hidden md:flex gap-lg items-center">
            <a class="text-surface hover:text-secondary-fixed transition-colors duration-300 font-body-md" href="#livestock">Pilih Kambing</a>
            <a class="text-surface hover:text-secondary-fixed transition-colors duration-300 font-body-md" href="#payment">Pembayaran</a>
            <a class="text-surface hover:text-secondary-fixed transition-colors duration-300 font-body-md" href="#calculator">Simulasi Cicilan</a>
            <a class="text-surface hover:text-secondary-fixed transition-colors duration-300 font-body-md" href="#advantages">Keunggulan</a>
            <a class="bg-on-tertiary-container text-tertiary px-md py-xs rounded-full font-data-bold hover:scale-95 transition-transform duration-150" href="{{ route('login') }}">Admin</a>
        </div>
        <!-- Mobile Toggle -->
        <button class="md:hidden text-surface" type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </div>
    <!-- Mobile Menu -->
    <div class="hidden md:hidden bg-primary px-gutter pb-md flex-col gap-sm" id="mobile-menu">
        <a class="block text-surface py-sm border-t border-primary-container" href="#livestock">Pilih Kambing</a>
        <a class="block text-surface py-sm border-t border-primary-container" href="#payment">Pembayaran</a>
        <a class="block text-surface py-sm border-t border-primary-container" href="#calculator">Simulasi Cicilan</a>
        <a class="block text-surface py-sm border-t border-primary-container" href="#advantages">Keunggulan</a>
        <a class="block text-on-tertiary-container py-sm border-t border-primary-container font-data-bold" href="{{ route('login') }}">Admin</a>
    </div>
</nav>
