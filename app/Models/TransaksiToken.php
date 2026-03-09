<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiToken extends Model
{
    protected $table = 'transaksi_tokens';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_pelanggan',
        'nama',
        'kwh',
        'total_bayar',
        'token',
        'tanggal',
        'no_ref',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    protected $dates = ['tanggal', 'created_at', 'updated_at'];
}
