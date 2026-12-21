<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('CRITERE', function (Blueprint $table) {
            $table->id('id_critere');
            $table->string('type_critere', 50); // ex: 'auteur', 'genre'
            $table->string('libelle', 150);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('CRITERE');
    }
};