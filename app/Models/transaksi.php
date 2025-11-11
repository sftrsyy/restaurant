<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'idtransaksi';
    protected $fillable = ['idpelanggan', 'idpesanan', 'meja', 'total', 'bayar'];

    public function pelanggan()
    {
        return $this->belongsTo(pelanggan::class, 'idpelanggan');
    }

    public function pesanan()
    {
        return $this->belongsTo(pesanan::class, 'idpesanan');
    }

    public function pesananMeja()
    {
        return $this->hasMany(pesanan::class, 'meja', 'meja');
    }
}
