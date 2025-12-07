@extends('layouts.owner')

@section('content')
<div class="bg-white rounded-3xl shadow-lg p-8 min-h-[80vh]">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-[#FDE68A] rounded-xl p-6 flex justify-between items-start shadow-sm border border-yellow-100">
            <div>
                <p class="text-xs font-bold text-gray-600 mb-2">Transaksi hari ini</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $transaksiHariIni }}</h3>
            </div>
            <div class="bg-white/50 p-2 rounded-lg"><i class="fa-solid fa-shop text-yellow-700 text-xl"></i></div>
        </div>

        <div class="bg-[#E9D5CA] rounded-xl p-6 flex justify-between items-start shadow-sm border border-red-100">
            <div>
                <p class="text-xs font-bold text-gray-600 mb-2">Total penjualan hari ini</p>
                <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</h3>
            </div>
            <div class="bg-white/50 p-2 rounded-lg"><i class="fa-solid fa-chart-line text-red-700 text-xl"></i></div>
        </div>

        <div class="bg-[#CDE4C0] rounded-xl p-6 flex justify-between items-start shadow-sm border border-green-100">
            <div>
                <p class="text-xs font-bold text-gray-600 mb-2">Total produk</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalProduk }}</h3>
            </div>
            <div class="bg-white/50 p-2 rounded-lg"><i class="fa-solid fa-box text-green-700 text-xl"></i></div>
        </div>
    </div>

    <div class="mb-4">
        <h3 class="font-bold text-gray-700 mb-2">Filter</h3>
        <form action="{{ route('pemilik.dashboard') }}" method="GET">
            <div class="relative w-full md:w-1/2">
                <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 cursor-pointer">
                <i class="fa-solid fa-calendar absolute right-4 top-3.5 text-gray-400 pointer-events-none"></i>
            </div>
        </form>
    </div>

    <div class="mb-8">
        <div class="flex justify-between items-end mb-4">
            <h3 class="font-bold text-gray-700">Laporan penjualan</h3>
            <!-- <button class="bg-[#1e4620] hover:bg-green-800 text-white px-6 py-2 rounded-lg text-sm font-bold flex items-center gap-2 transition">
                <i class="fa-solid fa-cloud-arrow-down"></i> Unduh
            </button> -->
        </div>

        <div class="border rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-50 text-gray-800 font-bold border-b">
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Pendapatan</th>
                        <th class="px-6 py-4 text-center">Diskon</th>
                        <th class="px-6 py-4 text-center">Laba Kotor</th>
                        <th class="px-6 py-4 text-center">Laba Bersih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($laporan as $trx)
                        @php
                            $modal = 0;
                            foreach($trx->details as $d) $modal += ($d->product->harga_beli * $d->jumlah_beli);
                            $laba = $trx->total_bayar - $modal;
                        @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($trx->created_at)->format('H:i') }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">0</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center text-green-700 font-bold">Rp {{ number_format($laba, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">Tidak ada transaksi pada tanggal ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t bg-gray-50">
                {{ $laporan->appends(['date' => $date])->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

    <div class="bg-[#FDFBE6] rounded-2xl p-8 border border-yellow-100 shadow-sm relative overflow-hidden">
        <div class="mb-6 relative z-10">
            <h3 class="text-3xl font-bold text-gray-900">Rp {{ number_format(array_sum($chartData), 0, ',', '.') }}</h3>
            <p class="text-sm text-gray-500">Total penjualan minggu ini</p>
        </div>
        
        <div class="absolute top-8 right-8 z-10">
            <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-3 py-1 rounded-full shadow-sm">{{ \Carbon\Carbon::parse($date)->format('d F') }}</span>
        </div>

        <div class="h-64 w-full relative z-10">
            <canvas id="ownerChart"></canvas>
        </div>
        
        <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-yellow-200 rounded-full opacity-20 blur-3xl"></div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('ownerChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Penjualan',
                data: @json($chartData),
                borderColor: '#1e4620', // Hijau Tua
                backgroundColor: 'rgba(74, 124, 40, 0.1)',
                borderWidth: 4,
                tension: 0.4,
                pointBackgroundColor: '#facc15', // Kuning
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: {size: 11} } },
                y: { display: false } // Sembunyikan Y Axis biar bersih kayak desain
            }
        }
    });
</script>
@endpush