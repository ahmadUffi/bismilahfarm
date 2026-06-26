<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kambings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['kecil', 'sedang', 'besar'])->default('sedang');
            $table->string('weight')->nullable();   // mis. "35-40kg"
            $table->string('age')->nullable();       // mis. "2 Years"
            $table->unsignedBigInteger('price')->default(0);
            $table->text('image')->nullable();       // path upload atau URL eksternal
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kambings');
    }
};
