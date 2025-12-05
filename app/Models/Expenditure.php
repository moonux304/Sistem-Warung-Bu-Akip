<?php

namespace App\Models; // <--- Pastikan ini App\Models

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expenditure extends Model
{
    use HasFactory;

    // Pastikan nama tabelnya benar (biasanya jamak/plural)
    protected $table = 'expenditures';

    // Izinkan kolom ini diisi (Wajib ada biar gak error Mass Assignment)
    protected $fillable = [
        'description',
        'amount',
        'expense_date',
    ];
}