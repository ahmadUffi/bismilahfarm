<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Masuk &mdash; {{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased min-h-screen" style="font-family: 'Plus Jakarta Sans', sans-serif;">
        <div class="min-h-screen flex">

            {{-- Left panel: brand --}}
            <div class="hidden lg:flex flex-col justify-between bg-primary w-1/2 p-12 relative overflow-hidden">
                {{-- Decorative blobs --}}
                <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute top-20 -left-20 w-64 h-64 bg-on-tertiary-container/10 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10 flex items-center gap-2">
                    <span class="material-symbols-outlined text-on-tertiary-container text-3xl">eco</span>
                    <span class="text-white text-xl font-semibold" style="font-family: 'Lora', serif;">
                        {{ setting('site_name', 'Kandang Berkah') }}
                    </span>
                </div>

                <div class="relative z-10 space-y-4">
                    <h1 class="text-4xl font-bold text-white leading-tight" style="font-family: 'Lora', serif;">
                        Panel Admin<br>Kandang Berkah
                    </h1>
                    <p class="text-white/70 text-lg leading-relaxed">
                        Kelola stok kambing, pengaturan sosial media, dan semua informasi situs dari satu tempat.
                    </p>
                </div>

                <div class="relative z-10 flex items-center gap-2 text-white/40 text-sm">
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                    Akses khusus administrator
                </div>
            </div>

            {{-- Right panel: form --}}
            <div class="flex-1 flex flex-col items-center justify-center bg-white px-8 py-12">
                {{-- Mobile logo --}}
                <div class="lg:hidden flex items-center gap-2 mb-8 text-primary">
                    <span class="material-symbols-outlined text-2xl">eco</span>
                    <span class="text-lg font-semibold" style="font-family: 'Lora', serif;">
                        {{ setting('site_name', 'Kandang Berkah') }}
                    </span>
                </div>

                <div class="w-full max-w-sm">
                    {{ $slot }}
                </div>
            </div>

        </div>
    </body>
</html>
