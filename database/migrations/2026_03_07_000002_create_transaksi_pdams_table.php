<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_pdams', function (Blueprint $table) {
            $table->id();
            $table->string('id_pelanggan');
            $table->string('nama');
            $table->string('alamat')->nullable();
            $table->string('periode');
            $table->integer('meter_sebelumnya');
            $table->integer('meter_kini');
            $table->integer('pemakaian');
            $table->integer('jumlah_tagihan');
            $table->integer('biaya_admin');
            $table->integer('biaya_layanan');
            $table->integer('total_pembayaran');
            $table->datetime('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_pdams');
    }
};
