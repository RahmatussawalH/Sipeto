<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPln extends Model
{
    protected $table = 'transaksi_plns';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_pelanggan',
        'nama',
        'tarif_daya',
        'periode',
        'stand_meter',
        'tagihan',
        'admin_bank',
        'biaya_layanan',
        'total_bayar',
        'tanggal',
        'no_ref',
    ];

    // ensure tanggal is cast to a Carbon instance
    protected $casts = [
        'tanggal' => 'datetime',
    ];

    // legacy $dates kept for compatibility
    protected $dates = ['tanggal', 'created_at', 'updated_at'];
}
