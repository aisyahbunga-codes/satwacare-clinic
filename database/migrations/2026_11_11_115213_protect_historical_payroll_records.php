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
         Schema::table('detail_gaji_dokters', function (Blueprint $table) {
            $table->dropForeign(['dokter_id']);

            $table->string('nama_dokter_snapshot')->nullable()->after('dokter_id');

            $table->foreignId('dokter_id')
                ->nullable()
                ->change();

            $table->foreign('dokter_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });

        Schema::table('detail_gaji_admins', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);

            $table->string('nama_admin_snapshot')->nullable()->after('admin_id');

            $table->foreignId('admin_id')
                ->nullable()
                ->change();

            $table->foreign('admin_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_gaji_dokters', function (Blueprint $table) {
            $table->dropForeign(['dokter_id']);
            $table->dropColumn('nama_dokter_snapshot');

            $table->foreignId('dokter_id')
                ->nullable(false)
                ->change();

            $table->foreign('dokter_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });

        Schema::table('detail_gaji_admins', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropColumn('nama_admin_snapshot');

            $table->foreignId('admin_id')
                ->nullable(false)
                ->change();

            $table->foreign('admin_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    
    }
};
