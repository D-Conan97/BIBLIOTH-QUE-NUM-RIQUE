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

        Schema::create('LIVRE_IMPORTE', function (Blueprint $table) {
            $table->unsignedBigInteger('id_livre')->primary();
            $table->string('id_archive', 150)->unique();
            $table->string('url_source', 500);
            $table->timestamp('date_import')->useCurrent();

            $table->foreign('id_livre')
                  ->references('id_livre')->on('LIVRE')
                  ->onDelete('cascade');
        });

        Schema::create('LIVRE_DEPOSE', function (Blueprint $table) {
            $table->unsignedBigInteger('id_livre')->primary();
            $table->timestamp('date_depot')->useCurrent();
            $table->enum('statut_depot', ['en_attente', 'accepte', 'refuse'])->default('en_attente');
            $table->unsignedBigInteger('id_deposant');
            $table->unsignedBigInteger('id_moderateur')->nullable();
            $table->timestamp('date_decision')->nullable();
            $table->text('motif_refus')->nullable();

            $table->foreign('id_livre')
                  ->references('id_livre')->on('LIVRE')
                  ->onDelete('cascade');
            $table->foreign('id_deposant')
                  ->references('id_user')->on('UTILISATEUR')
                  ->onDelete('cascade');
            $table->foreign('id_moderateur')
                  ->references('id_user')->on('ADMINISTRATEUR')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('LIVRE_DEPOSE');
        Schema::dropIfExists('LIVRE_IMPORTE');
        Schema::dropIfExists('LIVRE');
    }
};