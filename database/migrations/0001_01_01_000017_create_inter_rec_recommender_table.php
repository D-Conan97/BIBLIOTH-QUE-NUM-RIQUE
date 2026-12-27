<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {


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
    
    }
};