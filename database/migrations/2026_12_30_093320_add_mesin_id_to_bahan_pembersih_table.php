<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bahan_pembersih', function (Blueprint $table) {
            $table->foreignId('mesin_id')
                ->nullable()
                ->constrained('mesin')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bahan_pembersih', function (Blueprint $table) {
            $table->dropConstrainedForeignId('mesin_id');
        });
    }
};