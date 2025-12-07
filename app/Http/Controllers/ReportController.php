<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel; // <-- INI YANG PALING KRITIS
use App\Exports\FinancialExport; 
use Dompdf\Dompdf; // <-- Tambahkan ini
use Dompdf\Options;

class ReportController extends Controller
{
    public function downloadReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if (empty($startDate) || empty($endDate)) {
             return redirect()->back()->with('error', 'Pilih rentang tanggal terlebih dahulu!');
        }

        // Eksekusi Download Excel
        // Kalau baris ini error, berarti package-nya benar-benar tidak terdaftar di sistem.
        return Excel::download(new FinancialExport($startDate, $endDate), "Laporan_Penjualan_{$startDate}_sampai_{$endDate}.xlsx");
    }

    // ... downloadReport (Excel) function ...

    public function downloadReportPdf(Request $request)
    {
        // 1. Ambil data transaksi (filter tanggal sama dengan Excel)
        $transactions = \App\Models\Transaction::whereDate('tanggal', '>=', $request->start_date)
            ->whereDate('tanggal', '<=', $request->end_date)
            ->with('details.product', 'user')
            ->get();
        
        // 2. Siapkan Data Dasar
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // 3. Load view PDF
        // Note: Kita menggunakan view terpisah 'pdf.laporan' yang harus dibuat
        $html = view('pdf.laporan', compact('transactions', 'startDate', 'endDate'))->render();

        // 4. Konfigurasi dan Generate Dompdf
        $options = new Options();
        $options->set('defaultFont', 'sans-serif');
        $dompdf = new Dompdf($options);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape'); // Ukuran kertas A4, posisi landscape
        $dompdf->render();

        // 5. Streaming PDF ke browser
        return $dompdf->stream("Laporan_Keuangan_PDF_{$startDate}_sampai_{$endDate}.pdf");
    }
}