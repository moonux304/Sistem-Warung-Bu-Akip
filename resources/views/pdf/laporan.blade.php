<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header h1 { margin: 0; font-size: 16pt; color: #4a7c28; }
        .header p { margin: 0; font-size: 10pt; color: #666; }
    </style>
</head>
<body>

    {{-- HEADER LAPORAN --}}
    <div class="header" style="text-align: center;">
        <h1>LAPORAN PENJUALAN WARUNG BU AKIP</h1>
        <p>Periode: {{ $startDate }} sampai {{ $endDate }}</p>
    </div>

    {{-- TABEL RINCIAN TRANSAKSI --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Rincian Barang</th>
                <th style="text-align: right;">Total Omzet</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($transactions as $trx)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('Y-m-d H:i') }}</td>
                <td>{{ $trx->user->name ?? 'N/A' }}</td>
                <td>
                    @foreach($trx->details as $item)
                        {{ $item->product->nama_barang ?? 'Produk Dihapus' }} (x{{ $item->jumlah_beli }}); <br>
                    @endforeach
                </td>
                <td style="text-align: right;">
                    Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            @php $grandTotal = $transactions->sum('total_bayar'); @endphp
            <tr>
                <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL OMZET PERIODE</td>
                <td style="text-align: right; font-weight: bold;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

</body>
</html>