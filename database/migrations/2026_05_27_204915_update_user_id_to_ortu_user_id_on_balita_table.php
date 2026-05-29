<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('balita', function (Blueprint $table) {
            // Rename user_id → ortu_user_id agar sesuai dengan model & controller
            // Drop foreign key lama dulu sebelum rename
            $table->dropForeign(['user_id']);
            $table->renameColumn('user_id', 'ortu_user_id');
        });

        Schema::table('balita', function (Blueprint $table) {
            // Tambah kembali foreign key dengan nama baru
            $table->foreign('ortu_user_id')
                  ->references('id')->on('users')
                  ->onDelete('set null');

            // Tambah unique constraint: nama + tanggal_lahir + nama_ibu
            // untuk mencegah duplikat balita yang sama
            $table->unique(['nama', 'tanggal_lahir', 'nama_ibu'], 'balita_nama_lahir_ibu_unique');
        });
    }

    public function down(): void
    {
        Schema::table('balita', function (Blueprint $table) {
            $table->dropUnique('balita_nama_lahir_ibu_unique');
            $table->dropForeign(['ortu_user_id']);
            $table->renameColumn('ortu_user_id', 'user_id');
        });

        Schema::table('balita', function (Blueprint $table) {
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('set null');
        });
    }
};