<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananItem extends Model
{
    protected $table = 'pesanan_items';
    protected $primaryKey = 'iditem';
    public $timestamps = true;

    protected $fillable = [
        'idpesanan',
        'idmenu',
        'jumlah',
        'harga',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'idpesanan');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'idmenu');
    }
}


