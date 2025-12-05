<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Relasi: Detail transaksi merujuk ke satu Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}