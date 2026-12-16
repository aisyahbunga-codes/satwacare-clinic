<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {
            $table->string('no_rm', 30)->nullable()->unique()->after('id');
        });

        // Backfill nomor rekam medis untuk data pasien lama
        $pasiens = DB::table('pasiens')->orderBy('id')->get();
        foreach ($pasiens as $pasien) {
            DB::table('pasiens')
                ->where('id', $pasien->id)
                ->update([
                    'no_rm' => 'RM-' . str_pad((string) $pasien->id, 4, '0', STR_PAD_LEFT),
                ]);
        }

        Schema::table('rekam_medis', function (Blueprint $table) {
            $table->date('tanggal_kontrol')->nullable()->after('catatan');
            $table->text('catatan_kontrol')->nullable()->after('tanggal_kontrol');
        });

        Schema::create('rekam_medis_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekam_medis_id')
                ->constrained('rekam_medis')
                ->cascadeOnDelete();
            $table->foreignId('layanan_id')
                ->constrained('layanans')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['rekam_medis_id', 'layanan_id']);
        });

        // Backfill pivot layanan dari kolom teks rekam_medis.layanan yang sudah ada
        $layananMap = DB::table('layanans')->pluck('id', 'nama_layanan');
        $rekamMedisList = DB::table('rekam_medis')->select('id', 'layanan')->get();

        foreach ($rekamMedisList as $rm) {
            $names = array_values(array_filter(
                array_map('trim', explode(',', $rm->layanan ?? '')),
                fn ($n) => $n !== ''
            ));

            foreach ($names as $name) {
                if (isset($layananMap[$name])) {
                    DB::table('rekam_medis_layanan')->insertOrIgnore([
                        'rekam_medis_id' => $rm->id,
                        'layanan_id' => $layananMap[$name],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rekam_medis_layanan');

        Schema::table('rekam_medis', function (Blueprint $table) {
            $table->dropColumn(['tanggal_kontrol', 'catatan_kontrol']);
        });

        Schema::table('pasiens', function (Blueprint $table) {
            $table->dropUnique(['no_rm']);
            $table->dropColumn('no_rm');
        });
    }
};
