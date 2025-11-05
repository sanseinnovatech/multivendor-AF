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
        Schema::table('detail_dailies', function (Blueprint $table) {
            $table->unsignedBigInteger('status')->change();

            $table->foreign('status')
                  ->references('id')
                  ->on('status')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('detail_dailies', function (Blueprint $table) {
            $table->dropForeign(['status']); 
            $table->integer('status')->change();
        });
    }
};