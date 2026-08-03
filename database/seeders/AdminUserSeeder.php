<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@kandangberkah.id');
        $password = env('ADMIN_PASSWORD', app()->environment('production') ? null : 'password');

        // A repeated seed must never reset the password of an existing admin.
        if (User::where('email', $email)->exists()) {
            return;
        }

        if (! $password) {
            throw new \RuntimeException('ADMIN_PASSWORD wajib diisi saat membuat admin pertama.');
        }

        User::create([
            'name' => 'Admin Kandang Berkah',
            'email' => $email,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ]);
    }
}
