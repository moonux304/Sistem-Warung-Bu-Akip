<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Relasi: Transaksi dibuat oleh satu User (Kasir)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Transaksi punya banyak detail barang
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}