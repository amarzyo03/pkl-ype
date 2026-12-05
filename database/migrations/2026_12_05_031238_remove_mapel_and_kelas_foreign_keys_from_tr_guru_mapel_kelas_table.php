<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tr_guru_mapel_kelas', function (Blueprint $table) {
            $table->dropForeign(['id_mapel']);
            $table->dropForeign(['id_kelas']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasUnassignedMappings = DB::table('tr_guru_mapel_kelas')
            ->where('id_mapel', 0)
            ->orWhere('id_kelas', 0)
            ->exists();

        if ($hasUnassignedMappings) {
            throw new RuntimeException(
                'Foreign keys cannot be restored while mappings contain zero mapel or kelas IDs.'
            );
        }

        Schema::table('tr_guru_mapel_kelas', function (Blueprint $table) {
            $table->foreign('id_mapel')->references('id')->on('tb_mapel')->restrictOnDelete();
            $table->foreign('id_kelas')->references('id')->on('tb_kelas')->restrictOnDelete();
        });
    }
};
