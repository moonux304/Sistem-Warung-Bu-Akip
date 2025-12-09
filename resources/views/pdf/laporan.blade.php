<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan</title>
    <style>
        /* STYLE BAWAAN KAMU (GAK DIUBAH) */
        body { font-family: sans-serif; font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .header h1 { margin: 0; font-size: 16pt; color: #4a7c28; }
        .header p { margin: 0; font-size: 10pt; color: #666; }
        
        /* Tambahan dikit biar angka duit rapi rata kanan & berwarna */
        .text-right { text-align: right; }
        .text-danger { color: red; }
        .text-success { color: green; font-weight: bold; }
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
                <th style="width: 5%">No</th>
                <th style="width: 15%">Tanggal</th>
                <th style="width: 10%">Kasir</th>
                <th style="width: 25%">Rincian Barang</th>
                <th style="width: 15%">Total Omzet</th>
                <th style="width: 15%">Total Modal</th> <th style="width: 15%">Estimasi Laba</th> </tr>
        </thead>
        <tbody>
            @php 
                $no = 1; 
                $grandTotalOmzet = 0;
                $grandTotalModal = 0;
                $grandTotalLaba = 0;
            @endphp

            @foreach($transactions as $trx)
                @php
                    // --- LOGIKA HITUNG MODAL ---
                    $modalTransaksi = 0;
                    foreach($trx->details as $item) {
                        if($item->product) {
                            // Pakai 'jumlah_beli' sesuai kodingan aslimu
                            $jumlah = $item->jumlah_beli ?? 0; 
                            $modalTransaksi += $jumlah * $item->product->harga_beli;
                        }
                    }
                    // Hitung Laba
                    $labaTransaksi = $trx->total_bayar - $modalTransaksi;

                    // Hitung Total Bawah
                    $grandTotalOmzet += $trx->total_bayar;
                    $grandTotalModal += $modalTransaksi;
                    $grandTotalLaba += $labaTransaksi;
                @endphp

                <tr>
                    <td style="text-align: center;">{{ $no++ }}</td>
                    <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('Y-m-d H:i') }}</td>
                    <td>{{ $trx->user->name ?? 'N/A' }}</td>
                    <td>
                        @foreach($trx->details as $item)
                            {{ $item->product->nama_barang ?? 'Produk Dihapus' }} (x{{ $item->jumlah_beli }}); <br>
                        @endforeach
                    </td>
                    
                    {{-- OMZET --}}
                    <td class="text-right">
                        Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                    </td>

                    {{-- MODAL (BARU) --}}
                    <td class="text-right text-danger">
                        Rp {{ number_format($modalTransaksi, 0, ',', '.') }}
                    </td>

                    {{-- LABA (BARU) --}}
                    <td class="text-right text-success">
                        Rp {{ number_format($labaTransaksi, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        
        {{-- FOOTER TOTAL --}}
        <tfoot>
            <tr>
                <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL PERIODE</td>
                <td class="text-right" style="font-weight: bold;">Rp {{ number_format($grandTotalOmzet, 0, ',', '.') }}</td>
                <td class="text-right text-danger" style="font-weight: bold;">Rp {{ number_format($grandTotalModal, 0, ',', '.') }}</td>
                <td class="text-right text-success" style="font-weight: bold;">Rp {{ number_format($grandTotalLaba, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

</body>
</html>