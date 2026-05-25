<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengukuran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita')->onDelete('cascade');
            $table->foreignId('posyandu_id')->constrained('posyandu')->onDelete('cascade');
            $table->foreignId('kader_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_ukur');
            $table->integer('umur_bulan'); // umur saat diukur dalam bulan
            $table->decimal('berat_badan', 5, 2); // kg
            $table->decimal('tinggi_badan', 5, 2); // cm
            $table->decimal('lingkar_kepala', 5, 2)->nullable(); // cm

            // Z-Score hasil kalkulasi
            $table->decimal('zscore_bbu', 5, 2)->nullable(); // BB/U
            $table->decimal('zscore_tbu', 5, 2)->nullable(); // TB/U
            $table->decimal('zscore_bbtb', 5, 2)->nullable(); // BB/TB

            // Status gizi
            $table->string('status_bbu')->nullable();   // gizi buruk/kurang/normal/lebih
            $table->string('status_tbu')->nullable();   // sangat pendek/pendek/normal/tinggi
            $table->string('status_bbtb')->nullable();  // sangat kurus/kurus/normal/gemuk

            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengukuran');
    }
};