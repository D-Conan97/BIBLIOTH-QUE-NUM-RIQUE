<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('CHOISIR', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_genre');
            $table->primary(['id_user', 'id_genre']);

            $table->foreign('id_user')->references('id_user')->on('UTILISATEUR')->onDelete('cascade');
            $table->foreign('id_genre')->references('id_genre')->on('GENRE')->onDelete('cascade');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('CHOISIR');
    }
};