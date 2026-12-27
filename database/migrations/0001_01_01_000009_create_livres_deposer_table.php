<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {

        Schema::create('LIVRE_DEPOSE', function (Blueprint $table) {
            $table->unsignedBigInteger('id_livre')->primary();
            $table->timestamp('date_depot')->useCurrent();
            $table->enum('statut_depot', ['en_attente', 'accepte', 'refuse'])->default('en_attente');
            $table->unsignedBigInteger('id_deposant');
            $table->unsignedBigInteger('id_moderateur')->nullable();
            $table->timestamp('date_decision')->nullable();
            $table->text('motif_refus')->nullable();
             $table->string('cover_url', 500)->nullable();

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
    
    }
};