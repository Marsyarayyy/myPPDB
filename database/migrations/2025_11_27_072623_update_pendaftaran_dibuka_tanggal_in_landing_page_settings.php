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
        Schema::table('landing_page_settings', function (Blueprint $table) {
            // hapus kolom lama (string)
            $table->dropColumn('pendaftaran_dibuka_tanggal');

            // tambah kolom baru
            $table->date('pendaftaran_dibuka_dari')->nullable();
            $table->date('pendaftaran_dibuka_sampai')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_page_settings', function (Blueprint $table) {
            $table->string('pendaftaran_dibuka_tanggal')->nullable();

            $table->dropColumn('pendaftaran_dibuka_dari');
            $table->dropColumn('pendaftaran_dibuka_sampai');
        });
    }
};
