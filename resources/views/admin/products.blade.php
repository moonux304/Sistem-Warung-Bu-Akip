{{-- 1. Kita panggil Layout Utama --}}
@extends('layouts.admin')

{{-- 2. Kita isi bagian 'content' dengan tabel produk --}}
@section('content')

<div class="bg-white rounded-3xl shadow-lg p-1 min-h-[80vh]">
    
    <div class="bg-[#D1E7DD] rounded-t-3xl p-6 mb-6">
        <h1 class="text-[#1e4620] font-bold text-xl">Semua produk</h1>
    </div>

    <div class="px-8 pb-8">
        <div class="flex justify-between items-center mb-6">
            <form action="{{ route('admin.products') }}" method="GET" class="relative w-1/3">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-3 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk" 
                       class="w-full bg-gray-200 rounded-full pl-10 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
            </form>

            <button onclick="openModal()" class="bg-[#D1E7DD] hover:bg-green-200 text-[#1e4620] px-6 py-2 rounded-full font-medium text-sm flex items-center gap-2 transition shadow-sm">
                <i class="fa-solid fa-plus-square"></i> Tambahkan produk baru
            </button>
        </div>

        <div class="overflow-x-auto border rounded-xl">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-white border-b">
                    <tr>
                        <th class="px-6 py-4 font-bold">No</th>
                        <th class="px-6 py-4 font-bold">Kode</th>
                        <th class="px-6 py-4 font-bold">Nama</th>
                        <th class="px-6 py-4 font-bold">Sell Price</th>
                        <th class="px-6 py-4 font-bold text-center">Stok</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $product)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $products->firstItem() + $index }}</td>
                        <td class="px-6 py-4">BRG-{{ str_pad($product->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $product->nama_barang }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">{{ $product->stok }}</td>
                        <td class="px-6 py-4">
                            @if($product->stok == 0)
                                <span class="bg-red-200 text-red-800 text-xs px-3 py-1 rounded-full flex gap-2 items-center w-max">
                                    <span class="w-2 h-2 bg-red-600 rounded-full"></span> Critical stock
                                </span>
                            @elseif($product->stok < 10)
                                <span class="bg-orange-200 text-orange-800 text-xs px-3 py-1 rounded-full flex gap-2 items-center w-max">
                                    <span class="w-2 h-2 bg-orange-600 rounded-full"></span> Low stock
                                </span>
                            @else
                                <span class="bg-green-200 text-green-800 text-xs px-3 py-1 rounded-full flex gap-2 items-center w-max">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span> In stock
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition">
                                    <i class="fa-solid fa-trash-can text-lg"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-400">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $products->links('pagination::tailwind') }}
        </div>

    </div>
</div>

<div id="addModal" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
    <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded shadow-lg z-50 overflow-y-auto">
        <div class="modal-content py-4 text-left px-6">
            <div class="flex justify-between items-center pb-3">
                <p class="text-2xl font-bold text-gray-700">Tambah Produk</p>
                <div class="cursor-pointer z-50" onclick="closeModal()">
                    <i class="fa-solid fa-xmark text-gray-500 hover:text-red-500 text-xl"></i>
                </div>
            </div>

            <form action="{{ route('product.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-bold mb-1">Nama Barang</label>
                    <input type="text" name="nama_barang" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Kategori</label>
                    <select name="kategori" class="w-full border rounded px-3 py-2">
                        <option value="Sembako">Sembako</option>
                        <option value="Kelontong">Kelontong</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Harga Beli</label>
                        <input type="number" name="harga_beli" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Harga Jual</label>
                        <input type="number" name="harga_jual" required class="w-full border rounded px-3 py-2">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Stok Awal</label>
                    <input type="number" name="stok" required class="w-full border rounded px-3 py-2">
                </div>

                <div class="flex justify-end pt-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg mr-2 hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- 4. Script Khusus Halaman Ini (Modal) --}}
@push('scripts')
<script>
    function openModal() {
        const modal = document.getElementById('addModal');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        document.body.classList.add('modal-active');
    }

    function closeModal() {
        const modal = document.getElementById('addModal');
        modal.classList.add('opacity-0', 'pointer-events-none');
        document.body.classList.remove('modal-active');
    }
</script>
@endpush