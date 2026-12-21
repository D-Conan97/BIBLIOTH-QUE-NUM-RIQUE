<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('AUTEUR', function (Blueprint $table) {
            $table->id('id_auteur');
            $table->string('nom', 150);
            $table->unsignedBigInteger('id_user')->nullable()->unique();

            $table->foreign('id_user')
                  ->references('id_user')->on('UTILISATEUR')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('AUTEUR');
    }
};