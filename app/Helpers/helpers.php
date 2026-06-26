<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /**
     * Ambil nilai pengaturan situs dari tabel settings (di-cache).
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('wa_link')) {
    /**
     * Bangun link wa.me dari nomor WhatsApp di pengaturan + pesan opsional.
     */
    function wa_link(string $message = ''): string
    {
        $number = preg_replace('/\D+/', '', (string) setting('whatsapp_number', ''));
        $base = 'https://wa.me/' . $number;

        return $message === '' ? $base : $base . '?text=' . rawurlencode($message);
    }
}
