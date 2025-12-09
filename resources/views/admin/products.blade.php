{{-- 1. Kita panggil Layout Utama --}}
@extends('layouts.admin')

{{-- 2. Kita isi bagian 'content' dengan tabel produk --}}
@section('content')

<div class="bg-white rounded-3xl shadow-lg p-1 min-h-[80vh]">
    
    {{-- Header Judul --}}
    <div class="bg-[#D1E7DD] rounded-t-3xl p-6 mb-6">
        <h1 class="text-[#1e4620] font-bold text-xl">Semua produk</h1>
    </div>

    <div class="px-8 pb-8">
        {{-- Bagian Atas: Search & Tombol Tambah Produk Baru --}}
        <div class="flex justify-between items-center mb-6">
            <form action="{{ route('admin.products') }}" method="GET" class="relative w-1/3">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-3 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk" 
                       class="w-full bg-gray-200 rounded-full pl-10 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
            </form>

            {{-- Tombol untuk Membuka Modal Tambah Produk Baru --}}
            <button onclick="openModal()" class="bg-[#D1E7DD] hover:bg-green-200 text-[#1e4620] px-6 py-2 rounded-full font-medium text-sm flex items-center gap-2 transition shadow-sm">
                <i class="fa-solid fa-plus-square"></i> Tambahkan produk baru
            </button>
        </div>

        {{-- Tabel Data Produk --}}
        <div class="overflow-x-auto border rounded-xl">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-white border-b">
                    <tr>
                        <th class="px-6 py-4 font-bold">No</th>
                        <th class="px-6 py-4 font-bold">Kode</th>
                        <th class="px-6 py-4 font-bold">Nama</th>
                        <th class="px-6 py-4 font-bold">Harga jual</th>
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
                            {{-- TOMBOL BARU: QUICK RESTOCK (Icon Plus Hijau) --}}
                            <button onclick="openRestockModal({{ $product->id }}, '{{ $product->nama_barang }}')" 
                                    class="text-green-600 hover:text-green-900 mr-4 transition" title="Tambah Stok Cepat">
                                <i class="fa-solid fa-circle-plus text-xl"></i>
                            </button>

                            <!-- {{-- Tombol Hapus --}}
                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Hapus Produk">
                                    <i class="fa-solid fa-trash-can text-lg"></i>
                                </button>
                            </form> -->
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

{{-- ========================================== --}}
{{-- MODAL 1: TAMBAH PRODUK BARU (Create) --}}
{{-- ========================================== --}}
<div id="addModal" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50 transition-opacity duration-300">
    <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded shadow-lg z-50 overflow-y-auto transform scale-95 transition-transform duration-300">
        <div class="modal-content py-4 text-left px-6">
            <div class="flex justify-between items-center pb-3 border-b mb-3">
                <p class="text-2xl font-bold text-gray-700">Tambah Produk Baru</p>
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

                <div class="flex justify-end pt-2 gap-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- MODAL 2: QUICK RESTOCK (Tambah Stok Cepat) --}}
{{-- ========================================== --}}
<div id="restockModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
    <div class="relative mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg leading-6 font-bold text-gray-900 text-center mb-4">Tambah Stok Barang</h3>
            
            <div class="mt-2 px-2">
                <p class="text-sm text-gray-500 mb-4 text-center">
                    Menambah stok untuk: <br>
                    <span id="modalProductName" class="font-bold text-gray-800 text-lg">Nama Produk</span>
                </p>

                <form action="{{ route('admin.product.addStock') }}" method="POST">
                    @csrf
                    {{-- Input Hidden buat nyimpen ID Produk --}}
                    <input type="hidden" name="product_id" id="modalProductId">

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Jumlah Tambahan (Pcs)</label>
                        <input type="number" name="qty" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-green-500" placeholder="Contoh: 10" required min="1">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Total Modal Keluar (Rp)</label>
                        <p class="text-xs text-gray-400 mb-1">*Masukkan 0 jika tidak ada biaya</p>
                        <input type="number" name="total_beli" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-green-500" placeholder="Total biaya kulakan" required min="0">
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <button type="button" onclick="closeRestockModal()" class="px-4 py-2 bg-gray-300 text-gray-800 text-sm font-medium rounded-lg shadow-sm hover:bg-gray-400">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg shadow-sm hover:bg-green-700">
                            Simpan Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // --- SCRIPT MODAL TAMBAH PRODUK BARU ---
    function openModal() {
        const modal = document.getElementById('addModal');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        
        // Animasi Masuk
        const container = modal.querySelector('.modal-container');
        container.classList.remove('scale-95');
        container.classList.add('scale-100');
    }

    function closeModal() {
        const modal = document.getElementById('addModal');
        modal.classList.add('opacity-0', 'pointer-events-none');
        
        // Animasi Keluar
        const container = modal.querySelector('.modal-container');
        container.classList.remove('scale-100');
        container.classList.add('scale-95');
    }

    // --- SCRIPT MODAL QUICK RESTOCK ---
    function openRestockModal(id, name) {
        // Isi data ke dalam modal (ID dan Nama Barang)
        document.getElementById('modalProductId').value = id;
        document.getElementById('modalProductName').innerText = name;
        
        // Munculkan modal
        document.getElementById('restockModal').classList.remove('hidden');
    }

    function closeRestockModal() {
        // Sembunyikan modal
        document.getElementById('restockModal').classList.add('hidden');
    }
</script>
@endpush