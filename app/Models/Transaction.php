<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; 
use App\Models\TransactionDetail; 

class Transaction extends Model
{
    protected $guarded = ['id'];
    protected $dates = ['tanggal']; 

    public function user() // Digunakan oleh Laporan Excel (Kasir)
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function details() // Digunakan oleh Laporan Rincian
    {
        return $this->hasMany(TransactionDetail::class, 'transaction_id');
    }
}