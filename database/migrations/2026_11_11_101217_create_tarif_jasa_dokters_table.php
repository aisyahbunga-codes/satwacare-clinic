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
        Schema::create('tarif_jasa_dokters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dokter_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('tarif_per_kunjungan', 12, 2)
                ->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarif_jasa_dokters');
    }
};
