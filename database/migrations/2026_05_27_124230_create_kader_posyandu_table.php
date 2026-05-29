<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kader_posyandu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kader_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('posyandu_id')
                  ->constrained('posyandu')
                  ->onDelete('cascade');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();

            // Satu kader tidak boleh terdaftar dua kali di posyandu yang sama
            $table->unique(['kader_id', 'posyandu_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kader_posyandu');
    }
};