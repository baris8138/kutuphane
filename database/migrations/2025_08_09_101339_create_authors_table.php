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
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // Yazar adı (zorunlu)
            $table->string('email')->nullable()->unique(); // E-posta (opsiyonel, tekil)
            $table->date('birth_date')->nullable(); // Doğum tarihi (opsiyonel)
            $table->timestamps();                   // created_at / updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('authors');
    }
};
