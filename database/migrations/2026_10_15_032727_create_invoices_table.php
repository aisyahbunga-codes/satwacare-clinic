<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kunjungan_id')
                ->unique()
                ->constrained('kunjungans')
                ->cascadeOnDelete();

            $table->string('nomor_invoice')->unique();

            $table->decimal('total_harga', 12, 2)->default(0);

            $table->string('metode_pembayaran')->nullable();

            $table->string('status_pembayaran')
                ->default('belum_bayar');

            $table->dateTime('tanggal_pembayaran')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
