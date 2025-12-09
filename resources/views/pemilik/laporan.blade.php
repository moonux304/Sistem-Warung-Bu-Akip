@extends('layouts.owner')

@section('title', 'Laporan Keuangan')
@section('header_title', 'Laporan Keuangan')

@section('content')
<div class="space-y-8">

    {{-- 2. BAGIAN TENGAH: SUMMARY CARDS (3 KOTAK BESAR) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- CARD 1: TOTAL OMZET (PEMASUKAN) --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-l-green-500 flex items-center gap-4 hover:shadow-md transition">
            <div class="p-4 bg-green-50 rounded-full text-green-600">
                <i class="fa-solid fa-money-bill-wave text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-400">Total Omzet</p>
                <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h3>
            </div>
        </div>

        {{-- CARD 2: TOTAL PENGELUARAN --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-l-red-500 flex items-center gap-4 hover:shadow-md transition">
            <div class="p-4 bg-red-50 rounded-full text-red-600">
                <i class="fa-solid fa-cart-shopping text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-400">Total Pengeluaran</p>
                <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
            </div>
        </div>

        {{-- CARD 3: LABA BERSIH (SALDO) --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-l-blue-500 flex items-center gap-4 hover:shadow-md transition">
            <div class="p-4 bg-blue-50 rounded-full text-blue-600">
                <i class="fa-solid fa-wallet text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-400">Total Laba Bersih</p>
                <h3 class="text-2xl font-bold {{ $totalLabaBersih >= 0 ? 'text-blue-600' : 'text-red-500' }}">
                    Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}
                </h3>
            </div>
        </div>

    </div>

    {{-- 1. BAGIAN ATAS: FILTER TANGGAL --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form action="{{ route('pemilik.laporan') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
            
            {{-- Start Date --}}
            <div class="w-full md:w-1/3">
                <label class="block text-sm font-medium text-gray-500 mb-2">Dari Tanggal</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-regular fa-calendar text-gray-400"></i>
                    </div>
                    <input type="date" name="start_date" value="{{ $startDate }}" 
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition text-gray-700 bg-gray-50">
                </div>
            </div>

            <div class="hidden md:block text-gray-400 pb-3"><i class="fa-solid fa-arrow-right"></i></div>

            {{-- End Date --}}
            <div class="w-full md:w-1/3">
                <label class="block text-sm font-medium text-gray-500 mb-2">Sampai Tanggal</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-regular fa-calendar text-gray-400"></i>
                    </div>
                    <input type="date" name="end_date" value="{{ $endDate }}" 
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition text-gray-700 bg-gray-50">
                </div>
            </div>

            {{-- Button Filter --}}
            <div class="w-full md:w-auto">
                <button type="submit" class="w-full bg-[#4a7c28] hover:bg-green-800 text-white font-bold py-3 px-8 rounded-xl transition shadow-md flex items-center justify-center gap-2">
                    <i class="fa-solid fa-filter"></i> Terapkan
                </button>
            </div>
        </form>
    </div>

    <!-- {{-- 2. BAGIAN TENGAH: SUMMARY CARDS (3 KOTAK BESAR) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- CARD 1: TOTAL OMZET (PEMASUKAN) --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-l-green-500 flex items-center gap-4 hover:shadow-md transition">
            <div class="p-4 bg-green-50 rounded-full text-green-600">
                <i class="fa-solid fa-money-bill-wave text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-400">Total Omzet</p>
                <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h3>
            </div>
        </div>

        {{-- CARD 2: TOTAL PENGELUARAN --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-l-red-500 flex items-center gap-4 hover:shadow-md transition">
            <div class="p-4 bg-red-50 rounded-full text-red-600">
                <i class="fa-solid fa-cart-shopping text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-400">Total Pengeluaran</p>
                <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
            </div>
        </div>

        {{-- CARD 3: LABA BERSIH (SALDO) --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-l-blue-500 flex items-center gap-4 hover:shadow-md transition">
            <div class="p-4 bg-blue-50 rounded-full text-blue-600">
                <i class="fa-solid fa-wallet text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-400">Total Laba Bersih</p>
                <h3 class="text-2xl font-bold {{ $totalLabaBersih >= 0 ? 'text-blue-600' : 'text-red-500' }}">
                    Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}
                </h3>
            </div>
        </div>

    </div> -->

    {{-- 3. BAGIAN BAWAH: TABEL RINCIAN TRANSAKSI --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100 mt-6">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="font-bold text-gray-700">Rincian Transaksi Penjualan</h3>
            {{-- DROPDOWN UNDUH --}}
            <div class="relative inline-block text-left" id="downloadContainer">
                <button type="button" onclick="toggleDownloadMenu()" 
                    class="bg-[#1e4620] hover:bg-green-800 text-white px-6 py-2 rounded-lg text-sm font-bold flex items-center gap-2 transition" 
                    aria-expanded="false">
                    <i class="fa-solid fa-cloud-arrow-down mr-2"></i> Unduh
                    <i class="fa-solid fa-chevron-down text-xs ml-1"></i>
                </button>

                {{-- MENU OPSI TERSEMBUNYI --}}
                <div id="downloadMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-100 z-30 py-1">
                    
                    {{-- Opsi 1: Excel --}}
                    <a href="{{ route('pemilik.download.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 font-medium">
                        <i class="fa-solid fa-file-excel mr-2 text-green-600"></i> Unduh Excel
                    </a>
                    
                    {{-- Opsi 2: PDF --}}
                    <a href="{{ route('pemilik.download.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 font-medium">
                        <i class="fa-solid fa-file-pdf mr-2 text-red-600"></i> Unduh PDF
                    </a>
                    
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-white border-b">
                    <tr>
                        <th class="px-6 py-4 font-bold">No</th>
                        <th class="px-6 py-4 font-bold">Waktu</th>
                        <th class="px-6 py-4 font-bold">Barang Terjual</th>
                        <th class="px-6 py-4 font-bold text-right">Total (Omzet)</th>
                        <th class="px-6 py-4 font-bold text-right">Total Pengeluaran</th>
                        <th class="px-6 py-4 font-bold text-right">Estimasi Laba</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $trx)
                    {{-- Hitung Laba per Transaksi --}}
                    @php
                        $modalTransaksi = 0;
                        foreach($trx->details as $detail) {
                            if($detail->product) {
                                // PERBAIKAN: Menggunakan 'jumlah_beli' (sesuai database kamu)
                                // Pakai null coalescing (??) biar aman kalau datanya kosong
                                $jumlah = $detail->jumlah_beli ?? $detail->qty ?? 0;
                                $modalTransaksi += $detail->product->harga_beli * $jumlah;
                            }
                        }
                        $laba = $trx->total_bayar - $modalTransaksi;
                    @endphp
                        <tr class="bg-white border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4">{{ $transactions->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-700">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }}</div>
                                <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($trx->tanggal)->format('H:i') }} WIB</div>
                            </td>
                            <td class="px-6 py-4">
                                <ul class="list-disc list-inside text-gray-500 text-xs">
                                    {{-- Loop barang apa aja yang dibeli di transaksi ini --}}
                                    @foreach($trx->details as $item)
                                        <li>
                                            <span class="font-medium text-gray-700">{{ $item->product->nama_barang ?? 'Produk Dihapus' }}</span> 
                                            <span class="text-gray-400">x{{ $item->jumlah_beli }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-gray-700">
                                Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-red-600">
                                Rp {{ number_format($modalTransaksi, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-green-600">
                                + Rp {{ number_format($laba, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                <i class="fa-regular fa-folder-open text-4xl mb-3 opacity-50"></i><br>
                                Tidak ada transaksi pada rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-4">
            {{ $transactions->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>

</div>

<script>
    // Fungsi untuk menampilkan/menyembunyikan menu dropdown
    function toggleDownloadMenu() {
        document.getElementById('downloadMenu').classList.toggle('hidden');
    }

    // Menutup menu jika user klik di luar area menu
    document.addEventListener('click', function(event) {
        const container = document.getElementById('downloadContainer');
        if (container && !container.contains(event.target)) {
            document.getElementById('downloadMenu').classList.add('hidden');
        }
    });
</script>

@endsection