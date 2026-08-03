<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->text('image');
            $table->string('alt_text')->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        $images = [
            ['image' => 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?q=80&w=800&auto=format&fit=crop', 'alt_text' => 'Alam terbuka'],
            ['image' => 'https://images.unsplash.com/photo-1472396961693-142e6e269027?q=80&w=800&auto=format&fit=crop', 'alt_text' => 'Padang hijau'],
            ['image' => 'https://images.unsplash.com/photo-1505142468610-359e7d316be0?q=80&w=800&auto=format&fit=crop', 'alt_text' => 'Alam segar'],
            ['image' => 'https://images.unsplash.com/photo-1482881497185-d4a9ddbe4151?q=80&w=800&auto=format&fit=crop', 'alt_text' => 'Suasana peternakan 1'],
            ['image' => 'https://plus.unsplash.com/premium_photo-1673264933212-d78737f38e48?q=80&w=800&auto=format&fit=crop', 'alt_text' => 'Suasana peternakan 2'],
            ['image' => 'https://plus.unsplash.com/premium_photo-1711434824963-ca894373272e?q=80&w=800&auto=format&fit=crop', 'alt_text' => 'Kandang berkah 1'],
            ['image' => 'https://plus.unsplash.com/premium_photo-1675705721263-0bbeec261c49?q=80&w=800&auto=format&fit=crop', 'alt_text' => 'Kandang berkah 2'],
            ['image' => 'https://images.unsplash.com/photo-1524799526615-766a9833dec0?q=80&w=800&auto=format&fit=crop', 'alt_text' => 'Desa hijau'],
        ];

        DB::table('gallery_images')->insert(array_map(
            fn (array $image, int $index) => $image + [
                'sort_order' => $index,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            $images,
            array_keys($images),
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_images');
    }
};
