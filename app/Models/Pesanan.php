<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';
    protected $primaryKey = 'idpesanan';
    public $timestamps = true;

    protected $fillable = [
        // legacy single menu fields (kept for backward compatibility)
        'idmenu',
        'idpelanggan',
        'jumlah',
        'iduser',
    ];

    // Relationships
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'idmenu');
    }
    public function items()
    {
        return $this->hasMany(PesananItem::class, 'idpesanan');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'idpelanggan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser');
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'idpesanan');
    }

    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'idpesanan');
    }

    // Accessor untuk subtotal
    public function getSubtotalAttribute()
    {
        // If multi-items exist, sum them; else fallback to legacy single menu subtotal
        if ($this->relationLoaded('items') ? $this->items->isNotEmpty() : $this->items()->exists()) {
            return $this->items->sum(function ($item) {
                return (int)$item->harga * (int)$item->jumlah;
            });
        }
        if ($this->relationLoaded('menu') ? $this->menu : $this->menu()->exists()) {
            return (int)$this->menu->harga * (int)$this->jumlah;
        }
        return 0;
    }
}
