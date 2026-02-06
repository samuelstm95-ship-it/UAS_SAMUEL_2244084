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
    Schema::create('setting_seos', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Contoh di gambar: "teknologi-terbaru"
        $table->text('meta_description')->nullable();
        $table->text('meta_keywords')->nullable(); // Biasanya SEO butuh keywords juga
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_seos');
    }
};
