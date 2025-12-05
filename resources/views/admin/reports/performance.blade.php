@extends('layouts.admin')

@section('content')

<h2 class="text-xl font-bold mb-6 text-gray-800">Category Performance</h2>

<div class="bg-white rounded-3xl shadow-lg p-8 min-h-[600px]">
    
    <form action="{{ route('admin.reports.performance') }}" method="GET" class="flex items-end gap-4 mb-8 border-b pb-8">
        
        <div class="w-1/4">
            <label class="text-xs text-gray-500 font-bold mb-2 block ml-1">Periode</label>
            <div class="relative">
                <select name="periode" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-green-500 appearance-none cursor-pointer">
                    <option value="Bulan ini" {{ $periode == 'Bulan ini' ? 'selected' : '' }}>Bulan ini</option>
                    <option value="Hari ini" {{ $periode == 'Hari ini' ? 'selected' : '' }}>Hari ini</option>
                    <option value="Semua" {{ $periode == 'Semua' ? 'selected' : '' }}>Semua waktu</option>
                </select>
                <i class="fa-solid fa-chevron-down absolute right-4 top-3 text-xs text-gray-400 pointer-events-none"></i>
            </div>
        </div>

        <div class="w-1/4">
            <label class="text-xs text-gray-500 font-bold mb-2 block ml-1">Kategori</label>
            <div class="relative">
                <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-green-500 appearance-none cursor-pointer">
                    <option value="Semua" {{ $kategori == 'Semua' ? 'selected' : '' }}>Semua</option>
                    <option value="Sembako" {{ $kategori == 'Sembako' ? 'selected' : '' }}>Sembako</option>
                    <option value="Kelontong" {{ $kategori == 'Kelontong' ? 'selected' : '' }}>Kelontong</option>
                </select>
                <i class="fa-solid fa-chevron-down absolute right-4 top-3 text-xs text-gray-400 pointer-events-none"></i>
            </div>
        </div>

        <div class="mb-[1px]">
            <button type="submit" class="bg-[#1e4620] hover:bg-green-800 text-white px-8 py-2.5 rounded-lg text-sm font-medium transition shadow-sm">
                Terapkan
            </button>
        </div>
    </form>

    <h3 class="font-bold text-gray-700 mb-4 ml-1">Top 5 Best Seller Products</h3>

    <div class="border rounded-xl overflow-hidden">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="bg-gray-50 text-gray-800 font-bold border-b">
                <tr>
                    <th class="px-6 py-4 text-center w-16">No</th>
                    <th class="px-6 py-4 text-center">Produk</th>
                    <th class="px-6 py-4 text-center">Kategori</th>
                    <th class="px-6 py-4 text-center">Jumlah Terjual</th>
                    <th class="px-6 py-4 text-center">Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bestSellers as $index => $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-center">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-center font-medium text-gray-900">{{ $item->nama_barang }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs">
                            {{ $item->kategori }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center font-bold text-green-700">{{ $item->total_terjual }}</td>
                    <td class="px-6 py-4 text-center">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                        <div class="flex flex-col items-center">
                            <i class="fa-regular fa-folder-open text-3xl mb-2 opacity-50"></i>
                            <p>Belum ada data penjualan pada periode ini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection