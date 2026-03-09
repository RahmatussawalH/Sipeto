<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_pelanggan',
        'nama',
        'jenis_tagihan',
        'alamat',
        // no_hp removed per latest requirements
    ];

    public function transaksiPln()
    {
        return $this->hasMany(TransaksiPln::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function transaksiPdam()
    {
        return $this->hasMany(TransaksiPdam::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function transaksiToken()
    {
        return $this->hasMany(TransaksiToken::class, 'id_pelanggan', 'id_pelanggan');
    }
}
