<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ADMINISTRATEUR', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->primary();
            $table->string('niveau_droits', 50)->default('standard');

            $table->foreign('id_user')
                  ->references('id_user')->on('UTILISATEUR')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ADMINISTRATEUR');
    }
};