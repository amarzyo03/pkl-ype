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
        Schema::create('tr_guru_mapel_kelas', function (Blueprint $table) {
            $table->id();
            $table->integer('id_guru')->unsigned();
            $table->integer('id_mapel')->unsigned();
            $table->integer('id_kelas')->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tr_guru_mapel_kelas');
    }
};
