<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('UTILISATEUR', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 190)->unique();
            $table->string('mot_de_passe', 255);
            $table->timestamp('date_inscription')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('UTILISATEUR');
    }
};