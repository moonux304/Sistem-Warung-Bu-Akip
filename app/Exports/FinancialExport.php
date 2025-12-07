<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;

class FinancialExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    // Konstruktor untuk menerima filter tanggal dari Controller
    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }
    
    // Header kolom di file Excel
    public function headings(): array
    {
        return [
            'ID TRANSAKSI',
            'TANGGAL',
            'KASIR',
            'TOTAL OMZET',
        ];
    }
    
    // Query untuk mengambil data dari database
    public function collection()
    {
        // Menggunakan kolom 'tanggal' dan 'total_bayar' sesuai database kamu
        return Transaction::whereDate('tanggal', '>=', $this->startDate)
            ->whereDate('tanggal', '<=', $this->endDate)
            ->with('user') // Memuat relasi Kasir
            ->get()
            ->map(function ($transaction) {
                return [
                    $transaction->id,
                    \Carbon\Carbon::parse($transaction->tanggal)->format('Y-m-d H:i'),
                    $transaction->user->name ?? 'N/A', // Nama kasir
                    $transaction->total_bayar,
                ];
            });
    }
}