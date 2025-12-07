<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product; 

class TransactionDetail extends Model
{
    protected $guarded = ['id'];

    public function product() // Digunakan untuk mencari harga modal
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}