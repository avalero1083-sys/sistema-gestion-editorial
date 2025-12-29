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
    Schema::create('libros', function (Blueprint $table) {
        $table->id();
        $table->foreignId('editorial_id')->constrained('editorials')->onDelete('cascade');
        $table->string('titulo');
        $table->string('isbn')->unique();
        $table->integer('paginas');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
