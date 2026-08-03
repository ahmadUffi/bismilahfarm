<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')
            ->where('key', 'site_name')
            ->where('value', 'Kandang Berkah')
            ->update(['value' => 'bismilahfarm', 'updated_at' => now()]);

        Cache::forget('app_settings');
    }

    public function down(): void
    {
        DB::table('settings')
            ->where('key', 'site_name')
            ->where('value', 'bismilahfarm')
            ->update(['value' => 'Kandang Berkah', 'updated_at' => now()]);

        Cache::forget('app_settings');
    }
};
