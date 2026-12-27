<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('LIRE', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_livre');
            $table->enum('statut_lecture', ['a_lire', 'en_cours', 'lu'])->default('a_lire');
            $table->primary(['id_user', 'id_livre']);

            $table->foreign(['id_user', 'id_livre'])
                  ->references(['id_user', 'id_livre'])->on('CONSULTER')
                  ->onDelete('cascade');
        });

       
    }

    public function down(): void
    {
      
        Schema::dropIfExists('LIRE');
      
    }
};