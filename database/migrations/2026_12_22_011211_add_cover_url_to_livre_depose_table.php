<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::table('LIVRE_DEPOSE', function (Blueprint $table) {
    $table->string('cover_url', 500)->nullable()->after('id_livre');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('livre_depose', function (Blueprint $table) {
            //
        });
    }
};
