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
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            
            // Form 1
            $table->string('nama_lengkap');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin');
            $table->string('jenjang');
            $table->text('alamat');

            // Form 2
            $table->string('no_kartu_keluarga')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('no_tlp')->nullable();

            // Form 3
            $table->string('akte_kelahiran')->nullable();
            $table->string('kartu_keluarga')->nullable();
            $table->string('ktp_ayah')->nullable();
            $table->string('ktp_bunda')->nullable();
            $table->string('pas_photo')->nullable();
            $table->string('surat_sehat')->nullable();
            $table->string('surat_pindah')->nullable();

            // Form 4
            $table->string('bukti_pembayaran')->nullable();
            $table->timestamps();
        });
    }


};

