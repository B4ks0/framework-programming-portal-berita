<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel posts (berita).
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete(); // relasi ke

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();      // penulis

            $table->string('title');                          // judul berita
            $table->string('slug')->unique();                 // judul versi URL
            $table->text('excerpt')->nullable();              // ringkasan singkat
            $table->longText('body');                         // isi berita
            $table->string('image')->nullable();              // lokasi file gambar
            $table->boolean('is_featured')->default(false);   // tampil di slider?
            $table->boolean('is_published')->default(true);   // terbit atau draft?
            $table->timestamp('published_at')->nullable();    // waktu terbit
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel posts.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
