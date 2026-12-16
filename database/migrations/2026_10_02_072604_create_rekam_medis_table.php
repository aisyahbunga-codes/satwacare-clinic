<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekam_medis', function (Blueprint $table) {
    $table->id();

    $table->foreignId('kunjungan_id')
        ->constrained('kunjungans')
        ->onDelete('cascade');

    $table->decimal('berat_badan', 5, 2)->nullable();

    $table->decimal('suhu', 4, 1)->nullable();

    $table->text('keluhan')->nullable();

    $table->text('diagnosa')->nullable();

    $table->string('layanan')->nullable();

    $table->text('catatan')->nullable();

    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};