<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('CONSULTER', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_livre');
            $table->timestamp('date_consult')->useCurrent();
            $table->primary(['id_user', 'id_livre']);

            $table->foreign('id_user')->references('id_user')->on('UTILISATEUR')->onDelete('cascade');
            $table->foreign('id_livre')->references('id_livre')->on('LIVRE')->onDelete('cascade');
        });

        // I1 : TELECHARGER inclus dans CONSULTER
        Schema::create('TELECHARGER', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_livre');
            $table->timestamp('date_telech')->useCurrent();
            $table->primary(['id_user', 'id_livre']);

            $table->foreign(['id_user', 'id_livre'])
                  ->references(['id_user', 'id_livre'])->on('CONSULTER')
                  ->onDelete('cascade');
        });

        // I2 : LIRE inclus dans CONSULTER
        Schema::create('LIRE', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_livre');
            $table->enum('statut_lecture', ['a_lire', 'en_cours', 'lu'])->default('a_lire');
            $table->primary(['id_user', 'id_livre']);

            $table->foreign(['id_user', 'id_livre'])
                  ->references(['id_user', 'id_livre'])->on('CONSULTER')
                  ->onDelete('cascade');
        });

        // I3 : FAVORISER inclus dans CONSULTER
        Schema::create('FAVORISER', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_livre');
            $table->timestamp('date_fav')->useCurrent();
            $table->primary(['id_user', 'id_livre']);

            $table->foreign(['id_user', 'id_livre'])
                  ->references(['id_user', 'id_livre'])->on('CONSULTER')
                  ->onDelete('cascade');
        });

        // CIF : PK = (id_user, id_livre), id_critere en FK simple
        Schema::create('RECOMMANDER', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_livre');
            $table->unsignedBigInteger('id_critere');
            $table->decimal('score', 6, 2)->default(0);
            $table->timestamp('date_reco')->useCurrent();
            $table->primary(['id_user', 'id_livre']);

            $table->foreign('id_user')->references('id_user')->on('UTILISATEUR')->onDelete('cascade');
            $table->foreign('id_livre')->references('id_livre')->on('LIVRE')->onDelete('cascade');
            $table->foreign('id_critere')->references('id_critere')->on('CRITERE')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('RECOMMANDER');
        Schema::dropIfExists('FAVORISER');
        Schema::dropIfExists('LIRE');
        Schema::dropIfExists('TELECHARGER');
        Schema::dropIfExists('CONSULTER');
    }
};