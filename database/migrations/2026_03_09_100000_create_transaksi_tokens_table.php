<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('id_pelanggan');
            $table->string('nama');
            $table->decimal('kwh', 10, 2);
            $table->integer('total_bayar');
            $table->string('token');
            $table->datetime('tanggal');
            $table->string('no_ref')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_tokens');
    }
};
