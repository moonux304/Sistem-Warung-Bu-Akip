@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header_title', 'Anda masuk sebagai Administrator.')

@section('content')
    <div class="flex gap-8">
        <div class="flex-1 space-y-6">
            
            {{-- WELCOME CARD --}}
            <div class="bg-[#FCD34D] rounded-2xl p-6 flex justify-between items-center shadow-sm relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-yellow-800 text-sm mb-1">Selamat datang!</p>
                    <h1 class="text-3xl font-bold text-green-900 mb-2">{{ strtoupper(Auth::user()->name) }}</h1>
                    <p class="text-green-800 text-sm opacity-80">{{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</p>
                </div>
                <div class="h-full w-48 absolute right-0 top-0">
                    <img src="{{ asset('elemen1.png') }}" class="w-full h-full object-cover"  alt="">
                </div>
            </div>

            {{-- STATS GRID --}}
            <div class="grid grid-cols-4 gap-4">
                <div class="bg-[#FDE68A] p-4 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-xs font-bold text-yellow-800">Transaksi hari ini</p>
                        <div class="bg-white/40 p-1.5 rounded-lg"><i class="fa-solid fa-receipt text-yellow-700"></i></div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $transaksiHariIni }}</h3>
                </div>
                <div class="bg-[#E9D5CA] p-4 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-xs font-bold text-red-800">Total Penjualan</p>
                        <div class="bg-white/40 p-1.5 rounded-lg"><i class="fa-solid fa-chart-line text-red-700"></i></div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-[#CDE4C0] p-4 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-xs font-bold text-green-800">Total Produk</p>
                        <div class="bg-white/40 p-1.5 rounded-lg"><i class="fa-solid fa-box text-green-700"></i></div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $totalProduk }}</h3>
                </div>
                <div class="bg-[#FFDAB9] p-4 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-xs font-bold text-orange-800">Stok Menipis</p>
                        <div class="bg-white/40 p-1.5 rounded-lg"><i class="fa-solid fa-arrow-down-short-wide text-orange-700"></i></div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stokMenipis }} <span class="text-xs font-normal">items</span></h3>
                </div>
            </div>

            {{-- CHART SECTION --}}
            <div class="bg-[#FDFBE6] rounded-2xl p-6 shadow-sm border border-yellow-100 h-64">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Rp {{ number_format(array_sum($chartData), 0, ',', '.') }}</h3>
                        <p class="text-xs text-gray-500">Total penjualan 7 hari terakhir</p>
                    </div>
                </div>
                <div class="h-40 w-full">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        {{-- SIDEBAR KANAN (KALENDER & PRODUK TERLARIS) --}}
        <div class="w-80 space-y-6">
            {{-- Kalender --}}
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <button class="text-gray-400 hover:text-black"><i class="fa-solid fa-chevron-left"></i></button>
                    <h3 class="font-bold text-gray-800">
                        {{ \Carbon\Carbon::parse($date)->translatedFormat('F Y') }}
                    </h3>
                    <button class="text-gray-400 hover:text-black"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
                <div class="grid grid-cols-7 gap-2 text-center text-xs font-medium text-gray-400 mb-2">
                    <span class="text-red-400">Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
                </div>
                <div class="grid grid-cols-7 gap-2 text-center text-sm font-medium text-gray-600">
                    @php
                        $startOfMonth = \Carbon\Carbon::parse($date)->startOfMonth();
                        $daysInMonth = $startOfMonth->daysInMonth;
                        $offset = $startOfMonth->dayOfWeek; 
                    @endphp
                    @for($i = 0; $i < $offset; $i++) <span></span> @endfor
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $thisDate = $startOfMonth->copy()->day($day)->format('Y-m-d');
                            $isActive = $thisDate == $date;
                        @endphp
                        <a href="?date={{ $thisDate }}" class="w-8 h-8 flex items-center justify-center rounded-full transition {{ $isActive ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-gray-100' }}">{{ $day }}</a>
                    @endfor
                </div>
            </div>

            {{-- Produk Terlaris --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h4 class="font-bold mb-4 text-gray-700">Produk Terlaris</h4>
                <div class="space-y-4">
                    <div class="flex items-center gap-3 border-b pb-2 last:border-0">
                        <div class="bg-green-100 p-2 rounded text-green-600"><i class="fa-solid fa-crown"></i></div>
                        <div class="flex-1">
                            <p class="font-bold text-sm text-gray-700">Indomie Goreng</p>
                            <p class="text-xs text-gray-400">Terjual 150 pcs</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Script Khusus Chart (Hanya dimuat di halaman dashboard) --}}
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line', 
            data: {
                labels: @json($chartLabels), 
                datasets: [{
                    label: 'Penjualan',
                    data: @json($chartData), 
                    borderColor: '#4a7c28', 
                    backgroundColor: 'rgba(74, 124, 40, 0.1)', 
                    borderWidth: 3,
                    tension: 0.4, 
                    pointBackgroundColor: '#facc15', 
                    pointRadius: 4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }, 
                scales: {
                    x: { grid: { display: false }, ticks: { font: {size: 10} } },
                    y: { display: false } 
                }
            }
        });
    </script>
@endpush