<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->cascadeOnDelete();

            $table->foreignId('layanan_id')
                ->nullable()
                ->constrained('layanans')
                ->nullOnDelete();

            // Simpan nama dan harga layanan saat invoice dibuat
            $table->string('nama_layanan');
            $table->decimal('harga_satuan', 12, 2);
            $table->unsignedInteger('jumlah')->default(1);
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_details');
    }
};
