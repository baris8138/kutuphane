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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Kitap adı
            $table->foreignId('author_id')->constrained()->cascadeOnDelete();   // Yazar ilişkisi
            $table->foreignId('category_id')->constrained()->cascadeOnDelete(); // Kategori ilişkisi
            $table->date('published_at')->nullable(); // Yayın tarihi
            $table->enum('status', ['draft','published'])->default('draft'); // Durum
            $table->timestamps(); // created_at / updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
