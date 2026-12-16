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
        Schema::create('tutup_bukus', function (Blueprint $table) {
            $table->id();

            $table->date('periode_bulan')->unique();

            $table->decimal('total_pendapatan', 12, 2)->default(0);
            $table->decimal('total_gaji_dokter', 12, 2)->default(0);
            $table->decimal('total_gaji_admin', 12, 2)->default(0);
            $table->decimal('total_pengeluaran_operasional', 12, 2)->default(0);
            $table->decimal('pendapatan_bersih', 12, 2)->default(0);

            $table->foreignId('ditutup_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('tanggal_tutup')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutup_bukus');
    }
};
