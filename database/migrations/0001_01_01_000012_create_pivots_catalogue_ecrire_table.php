<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {

        Schema::create('ECRIRE', function (Blueprint $table) {
            $table->unsignedBigInteger('id_livre');
            $table->unsignedBigInteger('id_auteur');
            $table->primary(['id_livre', 'id_auteur']);

            $table->foreign('id_livre')->references('id_livre')->on('LIVRE')->onDelete('cascade');
            $table->foreign('id_auteur')->references('id_auteur')->on('AUTEUR')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ECRIRE');

    }
};