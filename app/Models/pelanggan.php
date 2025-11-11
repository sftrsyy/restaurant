<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'idpelanggan';
    protected $fillable = ['namapelanggan', 'jeniskelamin', 'nohp', 'alamat'];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'idpelanggan');
    }
}
