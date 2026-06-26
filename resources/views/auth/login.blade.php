<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-primary" style="font-family: 'Lora', serif;">Selamat Datang</h2>
        <p class="text-gray-500 text-sm mt-1">Masukkan email dan password untuk masuk ke panel admin.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3 flex items-center gap-2">
            <span class="material-symbols-outlined text-green-600 text-[16px]">check_circle</span>
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                          focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition
                          {{ $errors->has('email') ? 'border-red-400' : '' }}">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                          focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition
                          {{ $errors->has('password') ? 'border-red-400' : '' }}">
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer select-none">
                <input type="checkbox" name="remember" id="remember_me"
                       class="rounded border-gray-300 text-primary focus:ring-primary">
                Ingat saya
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-primary hover:underline">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit"
                class="w-full bg-primary text-white py-2.5 rounded-lg font-medium text-sm
                       hover:bg-secondary transition-colors flex items-center justify-center gap-2 mt-1">
            <span class="material-symbols-outlined text-[18px]">login</span>
            Masuk
        </button>
    </form>

    <div class="mt-8 text-center">
        <a href="{{ url('/') }}"
           class="text-sm text-gray-400 hover:text-gray-600 flex items-center justify-center gap-1 transition-colors">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Kembali ke situs
        </a>
    </div>
</x-guest-layout>
