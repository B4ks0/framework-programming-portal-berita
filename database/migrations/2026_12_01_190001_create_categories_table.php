<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel categories.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');                   // nama kategori, contoh: Teknologi
            $table->string('slug')->unique();         // versi URL, contoh: teknologi
            $table->text('description')->nullable(); // keterangan (boleh kosong)
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel categories.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
