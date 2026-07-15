<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_id')->unique(); // 'hero', 'stats', 'problem', 'kategori', 'harga'
            $table->string('section_title');
            $table->boolean('is_published')->default(true);
            $table->json('content'); // Menyimpan semua teks inputan form secara fleksibel berbentuk JSON
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_sections');
    }
};
