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
        Schema::create('detail_gaji_dokters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dokter_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('periode_bulan');

            $table->integer('jumlah_kunjungan')->default(0);

            $table->decimal('tarif_per_kunjungan', 12, 2)
                ->default(0);

            $table->decimal('total_gaji', 12, 2)
                ->default(0);

            $table->timestamps();

            $table->unique(['dokter_id', 'periode_bulan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_gaji_dokters');
    }
};
