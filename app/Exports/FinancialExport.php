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

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }
    
    public function headings(): array
    {
        return [
            'ID TRANSAKSI',
            'TANGGAL',
            'KASIR',
            'TOTAL OMZET',
            'TOTAL PENGELUARAN (MODAL)',
            'ESTIMASI LABA',
        ];
    }
    
    public function collection()
    {
        return Transaction::whereDate('tanggal', '>=', $this->startDate)
            ->whereDate('tanggal', '<=', $this->endDate)
            ->with(['user', 'details.product']) 
            ->get()
            ->map(function ($transaction) {
                
                $modalTransaksi = 0;
                foreach($transaction->details as $detail) {
                    if($detail->product) {
                        // PERBAIKAN DISINI:
                        // Menggunakan 'jumlah_beli' (sesuai database kamu) bukan 'qty'
                        $jumlah = $detail->jumlah_beli ?? $detail->qty ?? 0; 
                        
                        $modalTransaksi += $jumlah * $detail->product->harga_beli;
                    }
                }

                $labaTransaksi = $transaction->total_bayar - $modalTransaksi;

                return [
                    $transaction->id,
                    \Carbon\Carbon::parse($transaction->tanggal)->format('Y-m-d H:i'),
                    $transaction->user->name ?? 'N/A',
                    $transaction->total_bayar,
                    $modalTransaksi, // Sekarang harusnya sudah muncul angka
                    $labaTransaksi,
                ];
            });
    }
}