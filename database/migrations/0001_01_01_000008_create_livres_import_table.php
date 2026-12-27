<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        

        Schema::create('LIVRE_IMPORTE', function (Blueprint $table) {
            $table->unsignedBigInteger('id_livre')->primary();
            $table->string('id_archive', 150)->unique();
            $table->string('url_source', 500);
            $table->timestamp('date_import')->useCurrent();

            $table->foreign('id_livre')
                  ->references('id_livre')->on('LIVRE')
                  ->onDelete('cascade');
        });

    
    }

    public function down(): void
    {
        Schema::dropIfExists('LIVRE_IMPORTE');
      
    }
};