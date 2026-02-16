<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_members_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');                      // prénom
            $table->string('last_name');                       // nom
            $table->string('email')->unique();                 // email unique
            $table->string('phone')->nullable();               // téléphone
            $table->text('address')->nullable();               // adresse
            $table->string('membership_number')->unique();     // N° adhérent
            $table->date('membership_date');                    // date inscription
            $table->enum('status', ['actif', 'inactif', 'suspendu'])
                  ->default('actif');                           // statut
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};