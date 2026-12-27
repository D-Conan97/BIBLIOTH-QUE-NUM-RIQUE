<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('CLASSER', function (Blueprint $table) {
            $table->unsignedBigInteger('id_livre');
            $table->unsignedBigInteger('id_genre');
            $table->primary(['id_livre', 'id_genre']);

            $table->foreign('id_livre')->references('id_livre')->on('LIVRE')->onDelete('cascade');
            $table->foreign('id_genre')->references('id_genre')->on('GENRE')->onDelete('cascade');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('CLASSER');       
    }
};