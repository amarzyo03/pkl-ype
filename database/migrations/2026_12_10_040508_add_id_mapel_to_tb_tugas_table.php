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
        Schema::table('tb_tugas', function (Blueprint $table) {
            $table->unsignedBigInteger('id_mapel')->nullable()->after('id_guru');
            $table->index('id_mapel');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_tugas', function (Blueprint $table) {
            $table->dropIndex(['id_mapel']);
            $table->dropColumn('id_mapel');
        });
    }
};
