@extends('layouts.owner')

@section('content')

<div class="mb-6">
    <h3 class="font-bold text-gray-700 mb-2">Filter</h3>
    <form action="{{ route('pemilik.laporan') }}" method="GET">
        <div class="bg-white p-4 rounded-xl shadow-sm inline-block w-full md:w-1/2 border border-gray-100">
            <div class="relative">
                <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 cursor-pointer text-gray-600">
            </div>
        </div>
    </form>
</div>

<div class="bg-white rounded-3xl shadow-lg p-1 min-h-[80vh]">
    
    <div class="p-6 pb-2 flex justify-between items-center">
        <h3 class="font-bold text-gray-700">Laporan penjualan</h3>
        
        <button class="bg-[#1e4620] hover:bg-green-800 text-white px-6 py-2 rounded-lg text-sm font-bold flex items-center gap-2 transition shadow-md">
            <i class="fa-solid fa-cloud-arrow-down"></i> Unduh
        </button>
    </div>

    <div class="px-6 pb-8 pt-2">
        <div class="overflow-x-auto border rounded-xl">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-50 text-gray-800 font-bold border-b text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4 border-r">Tanggal</th>
                        <th class="px-6 py-4 border-r">Waktu</th>
                        <th class="px-6 py-4 border-r">Pendapatan</th>
                        <th class="px-6 py-4 border-r text-center">Diskon</th>
                        <th class="px-6 py-4 border-r text-center">Laba Kotor</th>
                        <th class="px-6 py-4 border-r text-center">Laba Bersih</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $trx)
                        @php
                            // LOGIKA HITUNG LABA
                            // 1. Pendapatan = Total Bayar
                            // 2. Modal = Jumlah Beli * Harga Beli (dari relasi produk)
                            // 3. Laba Kotor = Pendapatan (Asumsi belum dikurang beban lain)
                            // 4. Laba Bersih = Pendapatan - Modal
                            
                            $modalTotal = 0;
                            foreach($trx->details as $detail) {
                                $modalTotal += ($detail->product->harga_beli * $detail->jumlah_beli);
                            }
                            $labaBersih = $trx->total_bayar - $modalTotal;
                        @endphp

                    <tr class="hover:bg-gray-50 transition odd:bg-white even:bg-[#F9F9F9]">
                        <td class="px-6 py-4 border-r">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                        <td class="px-6 py-4 border-r">{{ \Carbon\Carbon::parse($trx->created_at)->format('H:i') }}</td>
                        <td class="px-6 py-4 border-r font-medium text-gray-900">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 border-r text-center">0</td>
                        <td class="px-6 py-4 border-r text-center">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 border-r text-center font-bold text-green-700">Rp {{ number_format($labaBersih, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center flex justify-center gap-3">
                            <button class="text-black hover:text-blue-600 text-lg transition"><i class="fa-solid fa-pen"></i></button>
                            <button class="text-black hover:text-red-600 text-lg transition"><i class="fa-solid fa-trash-can"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400 italic">
                            Tidak ada transaksi pada tanggal ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
             {{ $transactions->appends(['date' => $date])->links('pagination::tailwind') }}
        </div>
    </div>
</div>

@endsection