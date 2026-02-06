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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul Banner
            $table->string('subtitle')->nullable(); // Subjudul
            $table->string('image_url')->nullable(); // Foto Banner
            $table->string('link_url')->nullable(); // Link saat diklik
            $table->string('position')->default('main'); // Posisi banner
            
            // --- INI DUA KOLOM PENTING YANG HILANG SEBELUMNYA ---
            $table->integer('order_index')->default(0); // Urutan
            $table->boolean('is_active')->default(true); // Status Aktif/Mati
            // ----------------------------------------------------

            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};