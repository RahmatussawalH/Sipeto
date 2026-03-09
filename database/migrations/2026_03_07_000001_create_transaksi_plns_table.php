<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_plns', function (Blueprint $table) {
            $table->id();
            $table->string('id_pelanggan');
            $table->string('nama');
            $table->string('tarif_daya');
            $table->string('periode');
            $table->string('stand_meter');
            $table->integer('tagihan');
            $table->integer('admin_bank');
            $table->integer('biaya_layanan');
            $table->integer('total_bayar');
            $table->datetime('tanggal');
            $table->string('no_ref')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_plns');
    }
};
