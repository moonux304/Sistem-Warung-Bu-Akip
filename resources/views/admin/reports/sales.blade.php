@extends('layouts.admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
    <div class="bg-[#D1E7DD] rounded-2xl p-6 flex justify-between items-center shadow-sm relative overflow-hidden">
        <div>
            <h3 class="text-2xl font-bold text-[#1e4620]">{{ $totalTransaksi }}</h3>
            <p class="text-[#1e4620] text-sm opacity-80">Total transaksi</p>
        </div>
        <div class="bg-[#1e4620] text-white p-3 rounded-xl text-xl">
            <i class="fa-solid fa-credit-card"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 flex justify-between items-center shadow-sm border border-gray-100">
        <div>
            <h3 class="text-2xl font-bold text-[#1e4620]">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            <p class="text-gray-400 text-sm">Total pendapatan</p>
        </div>
        <div class="bg-[#1e4620] text-white p-3 rounded-xl text-xl">
            <i class="fa-solid fa-wallet"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 flex justify-between items-center shadow-sm border border-gray-100">
        <div>
            <h3 class="text-2xl font-bold text-[#1e4620]">Rp {{ number_format($totalLaba, 0, ',', '.') }}</h3>
            <p class="text-gray-400 text-sm">Laba Bersih</p>
        </div>
        <div class="bg-[#1e4620] text-white p-3 rounded-xl text-xl">
            <i class="fa-solid fa-money-bill-trend-up"></i>
        </div>
    </div>
</div>

<div class="bg-white rounded-t-3xl p-6 pb-2">
    <h3 class="font-bold mb-4">Filter Laporan</h3>
    <form action="{{ route('admin.reports.sales') }}" method="GET" class="flex flex-wrap items-end gap-4">
        
        <div class="w-48">
            <label class="text-xs text-gray-500 mb-1 block">Periode</label>
            <select class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-50 outline-none focus:ring-1 focus:ring-green-500">
                <option>Harian</option>
                <option>Mingguan</option>
                <option>Bulanan</option>
            </select>
        </div>

        <div>
            <label class="text-xs text-gray-500 mb-1 block">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="border rounded-lg px-3 py-2 text-sm outline-none focus:ring-1 focus:ring-green-500">
        </div>

        <div>
            <label class="text-xs text-gray-500 mb-1 block">Tanggal Selesai</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="border rounded-lg px-3 py-2 text-sm outline-none focus:ring-1 focus:ring-green-500">
        </div>

        <button type="submit" class="bg-[#1e4620] hover:bg-green-800 text-white px-6 py-2 rounded-lg text-sm font-medium transition mb-[1px]">
            Terapkan
        </button>
    </form>
</div>

<div class="bg-white rounded-b-3xl shadow-lg p-6 pt-0 min-h-[500px]">
    <h3 class="font-bold mb-4 mt-4">Laporan Penjualan</h3>
    
    <div class="overflow-x-auto border rounded-xl">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 font-bold">Tanggal</th>
                    <th class="px-6 py-4 font-bold">Waktu</th>
                    <th class="px-6 py-4 font-bold">Pendapatan</th>
                    <th class="px-6 py-4 font-bold text-center">Diskon</th>
                    <th class="px-6 py-4 font-bold">Laba Kotor</th>
                    <th class="px-6 py-4 font-bold">Laba Bersih</th>
                    <!-- <th class="px-6 py-4 font-bold text-center">Aksi</th> -->
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    @php
                        // Hitung Laba per Transaksi untuk tabel
                        $modalTrx = 0;
                        foreach($trx->details as $d) {
                            $modalTrx += ($d->product->harga_beli * $d->jumlah_beli);
                        }
                        $labaBersih = $trx->total_bayar - $modalTrx;
                    @endphp
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($trx->created_at)->format('H:i') }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">0</td> <td class="px-6 py-4">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-green-600 font-bold">Rp {{ number_format($labaBersih, 0, ',', '.') }}</td>
                    <!-- <td class="px-6 py-4 text-center flex justify-center gap-3">
                        <button class="text-gray-400 hover:text-blue-600"><i class="fa-solid fa-pen"></i></button>
                        <button class="text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                    </td> -->
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-400">Tidak ada data transaksi pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $transactions->appends(request()->query())->links('pagination::tailwind') }}
    </div>
</div>
@endsection