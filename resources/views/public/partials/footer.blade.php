<!-- Footer -->
<footer class="bg-primary text-white border-t border-primary-container">
    <div class="max-w-container-max mx-auto px-gutter py-xl flex flex-col md:flex-row justify-between gap-xl">
        <div class="max-w-md">
            <h2 class="text-headline-md font-headline-md text-on-tertiary-container mb-md">{{ setting('site_name', 'bismilahfarm') }}</h2>
            <p class="text-body-md text-secondary-fixed opacity-80 mb-md">{{ setting('footer_tagline') }}</p>
            <div class="flex gap-md">
                @if(setting('instagram_url'))
                    <a aria-label="Instagram" class="text-on-tertiary-container hover:text-white transition-colors" href="{{ setting('instagram_url') }}" target="_blank" rel="noopener">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                    </a>
                @endif
                @if(setting('facebook_url'))
                    <a aria-label="Facebook" class="text-on-tertiary-container hover:text-white transition-colors" href="{{ setting('facebook_url') }}" target="_blank" rel="noopener">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 9h3V6h-3c-1.7 0-3 1.3-3 3v2H9v3h2v6h3v-6h2.5l.5-3H14V9z"/></svg>
                    </a>
                @endif
                @if(setting('tiktok_url'))
                    <a aria-label="TikTok" class="text-on-tertiary-container hover:text-white transition-colors" href="{{ setting('tiktok_url') }}" target="_blank" rel="noopener">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M15.6 3c.2 1.7 1.2 3.2 2.7 4.1.8.5 1.7.7 2.7.7v3.5a9 9 0 0 1-5.4-1.8v6.3a6.2 6.2 0 1 1-5.4-6.1v3.6a2.7 2.7 0 1 0 1.9 2.5V3h3.5z"/></svg>
                    </a>
                @endif
                @if(setting('whatsapp_number'))
                    <a aria-label="WhatsApp" class="text-on-tertiary-container hover:text-white transition-colors" href="{{ wa_link() }}" target="_blank" rel="noopener">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.5 15.2L2 22l4.9-1.3A10 10 0 1 0 12 2zm5.5 12.4c-.3-.1-1.7-.8-1.9-.9-.3-.1-.5-.1-.7.1-.2.3-.7.9-.9 1.1-.2.2-.3.2-.6.1-1.7-.8-2.8-1.5-3.9-3.4-.3-.5.3-.5.8-1.5.1-.2 0-.4 0-.5 0-.1-.7-1.6-.9-2.2-.2-.5-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.3 5.2 4.6 2 .8 2.7.9 3.6.8.6-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.3z"/></svg>
                    </a>
                @endif
            </div>
        </div>
        <div class="grid grid-cols-2 gap-xl">
            <div>
                <h4 class="text-label-md font-data-bold text-on-tertiary-container mb-md">Tautan Cepat</h4>
                <ul class="flex flex-col gap-sm">
                    <li><a class="text-label-md text-secondary-fixed hover:text-white transition-colors" href="#livestock">Katalog Kambing</a></li>
                    <li><a class="text-label-md text-secondary-fixed hover:text-white transition-colors" href="#payment">Pembayaran</a></li>
                    <li><a class="text-label-md text-secondary-fixed hover:text-white transition-colors" href="#calculator">Simulasi Cicilan</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-label-md font-data-bold text-on-tertiary-container mb-md">Kontak</h4>
                <ul class="flex flex-col gap-sm">
                    @if(setting('contact_phone'))
                        <li class="flex items-center gap-xs text-label-md text-secondary-fixed">
                            <span class="material-symbols-outlined text-sm">call</span>
                            {{ setting('contact_phone') }}
                        </li>
                    @endif
                    @if(setting('contact_email'))
                        <li class="flex items-center gap-xs text-label-md text-secondary-fixed">
                            <span class="material-symbols-outlined text-sm">mail</span>
                            {{ setting('contact_email') }}
                        </li>
                    @endif
                    @if(setting('whatsapp_number'))
                        <li>
                <a class="bg-secondary px-md py-xs rounded flex items-center gap-xs text-white font-data-bold mt-xs hover:bg-on-secondary-container transition-colors w-fit" href="{{ wa_link('Halo ' . setting('site_name', 'bismilahfarm') . ', saya ingin bertanya tentang ketersediaan kambing.') }}" target="_blank" rel="noopener">
                                <span class="material-symbols-outlined text-sm">chat</span>
                                WhatsApp
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class="border-t border-primary-container py-md text-center">
        <p class="text-label-md text-secondary-fixed opacity-50">© {{ date('Y') }} {{ setting('site_name', 'bismilahfarm') }} - Premium Agricultural Heritage. Semua hak cipta dilindungi.</p>
    </div>
</footer>
