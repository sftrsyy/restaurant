<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'idpesanan';
    protected $fillable = ['idmenu', 'jumlah', 'iduser', 'meja', 'idpelanggan'];

     public function menu()
    {
        return $this->belongsTo(menu::class, 'idmenu');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser');
    }

    public function transaksi()
    {
        return $this->hasMany(transaksi::class, 'idpesanan');
    }

    public function transaksiMeja()
{
    return $this->belongsTo(transaksi::class, 'meja', 'meja');
}
    public function pelanggan()
{
    return $this->belongsTo(Pelanggan::class, 'idpelanggan', 'idpelanggan');
}
}
