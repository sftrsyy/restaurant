<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class menu extends Model
{
    protected $table= 'menu';
    protected $primaryKey = 'idmenu';
    protected $fillable = ['namamenu', 'harga', 'foto'];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'idmenu');
    }
}
