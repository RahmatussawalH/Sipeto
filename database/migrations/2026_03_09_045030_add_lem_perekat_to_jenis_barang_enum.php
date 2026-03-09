<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE barang MODIFY COLUMN jenis_barang ENUM('Percetakan', 'ATK', 'Buku', 'Kertas', 'Lem Perekat')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE barang MODIFY COLUMN jenis_barang ENUM('Percetakan', 'ATK', 'Buku', 'Kertas')");
    }
};
