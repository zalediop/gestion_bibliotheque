<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_books_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');                           // titre du livre
            $table->string('author');                          // auteur
            $table->string('isbn', 13)->unique();              // ISBN unique
            $table->text('description')->nullable();           // résumé
            $table->string('cover_image')->nullable();         // chemin image
            $table->foreignId('category_id')                   // clé étrangère
                  ->constrained()                              // → categories(id)
                  ->onDelete('cascade');                       // suppression en cascade
            $table->integer('quantity')->default(1);           // nombre total
            $table->integer('available_quantity')->default(1); // nombre disponible
            $table->year('publication_year')->nullable();       // année publication
            $table->string('publisher')->nullable();           // éditeur
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};