<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('balita', function (Blueprint $table) {
            // Tambah kolom ortu_user_id yang lebih semantik
            $table->foreignId('ortu_user_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('users')
                  ->onDelete('set null');
        });

        // Salin data dari user_id ke ortu_user_id
        DB::statement('UPDATE balita SET ortu_user_id = user_id WHERE user_id IS NOT NULL');
    }

    public function down(): void
    {
        Schema::table('balita', function (Blueprint $table) {
            $table->dropForeign(['ortu_user_id']);
            $table->dropColumn('ortu_user_id');
        });
    }
};