<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('LIVRE', function (Blueprint $table) {
            $table->id('id_livre');
            $table->string('titre', 255);
            $table->text('resume')->nullable();
            $table->string('langue', 50)->nullable();
            $table->unsignedSmallInteger('annee_publication')->nullable();
            $table->string('format', 30)->nullable();
            $table->string('fichier_url', 500)->nullable();
            $table->timestamp('date_ajout')->useCurrent();
        });

    }

    public function down(): void
    {
        
        Schema::dropIfExists('LIVRE');
    }
};