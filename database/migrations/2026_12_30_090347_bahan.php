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
        Schema::table('pelangans', function (Blueprint $table) {
            $table->foreignId('nama_bahan')->nullable()->constrained('BahanPembersih')->nullOneDeleted();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelangans', function (Blueprint $table) {
            $table->dropForeign([nama_bahan]);
            $table->dropColumn('nama_bahan');
        });
    }
};
