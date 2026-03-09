<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPdam extends Model
{
    protected $table = 'transaksi_pdams';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_pelanggan',
        'nama',
        'alamat',
        'periode',
        'meter_sebelumnya',
        'meter_kini',
        'pemakaian',
        'jumlah_tagihan',
        'biaya_admin',
        'biaya_layanan',
        'total_pembayaran',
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
