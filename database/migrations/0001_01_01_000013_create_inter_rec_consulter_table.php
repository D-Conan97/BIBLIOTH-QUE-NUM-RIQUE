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

       
    }

    public function down(): void
    {
        Schema::dropIfExists('CONSULTER');
    }
};