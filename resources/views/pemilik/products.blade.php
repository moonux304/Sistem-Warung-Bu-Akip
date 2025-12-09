@extends('layouts.owner')

@section('content')

@if($pendingRestocks->count() > 0)
<div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 shadow-sm rounded-r-lg flex justify-between items-center animate-pulse">
    <div class="flex items-center">
        <div class="text-yellow-500 text-xl mr-3"><i class="fa-solid fa-bell"></i></div>
        <div>
            <p class="font-bold text-yellow-800">Konfirmasi Stok Masuk</p>
            <p class="text-sm text-yellow-700">Admin meminta persetujuan untuk menambah stok pada {{ $pendingRestocks->count() }} barang.</p>
        </div>
    </div>
    <button onclick="document.getElementById('modalApprove').classList.remove('hidden')" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded shadow">
        Lihat & Setujui
    </button>
</div>
@endif

<div class="bg-white rounded-3xl shadow-lg p-1 min-h-[80vh]">
    
    <!-- <div class="p-6 pb-2">
        <h3 class="font-bold text-gray-700 mb-2">Filter</h3>
        <div class="border rounded-lg p-2 flex items-center justify-between bg-white w-full md:w-1/3">
            <span class="pl-2 text-sm text-gray-600">{{ date('d-m-Y') }}</span>
            <i class="fa-regular fa-calendar text-gray-400 mr-2"></i>
        </div>
    </div> -->

    <div class="px-8 pb-8 pt-4">
        <div class="flex justify-between items-center mb-6">
            <form action="{{ route('pemilik.products') }}" method="GET" class="relative w-1/3">
                <div class="bg-[#D1E7DD] rounded-full flex items-center px-4 py-2">
                    <i class="fa-solid fa-magnifying-glass text-gray-500 mr-3"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." 
                           class="bg-transparent border-none focus:outline-none text-sm w-full placeholder-gray-500">
                </div>
            </form>

            <button class="bg-[#D1E7DD] hover:bg-green-200 text-[#1e4620] px-6 py-2 rounded-full font-bold text-sm flex items-center gap-2 transition shadow-sm border border-green-200 cursor-not-allowed opacity-50" title="Hanya Admin yang input barang baru">
                <i class="fa-solid fa-plus"></i> Add new product
            </button>
        </div>

        <div class="overflow-x-auto border rounded-xl">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-800 font-bold uppercase bg-white border-b">
                    <tr>
                        <th class="px-6 py-4 text-center border-r">No</th>
                        <th class="px-6 py-4 text-center border-r">Kode Barang</th>
                        <th class="px-6 py-4 text-center border-r">Nama</th>
                        <th class="px-6 py-4 text-center border-r">Harga Jual</th>
                        <th class="px-6 py-4 text-center border-r">Stok</th>
                        <th class="px-6 py-4 text-center border-r">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $product)
                    <tr class="bg-[#EAEAEA] border-b hover:bg-gray-200 transition">
                        <td class="px-6 py-4 text-center border-r border-white">{{ $products->firstItem() + $index }}</td>
                        <td class="px-6 py-4 text-center border-r border-white">BRG-{{ str_pad($product->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 text-center border-r border-white">{{ $product->nama_barang }}</td>
                        <td class="px-6 py-4 text-center border-r border-white">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center border-r border-white">{{ $product->stok }}</td>
                        <td class="px-6 py-4 text-center border-r border-white">
                            @if($product->stok == 0)
                                <span class="bg-[#B6B6B6] text-red-700 px-3 py-1 rounded-full text-xs font-bold flex items-center justify-center gap-2">
                                    <span class="w-2 h-2 bg-red-600 rounded-full"></span> Critical stock
                                </span>
                            @elseif($product->stok < 10)
                                <span class="bg-[#B6B6B6] text-orange-700 px-3 py-1 rounded-full text-xs font-bold flex items-center justify-center gap-2">
                                    <span class="w-2 h-2 bg-orange-500 rounded-full"></span> Low stock
                                </span>
                            @else
                                <span class="bg-[#B6B6B6] text-green-800 px-3 py-1 rounded-full text-xs font-bold flex items-center justify-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span> In stock
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center flex justify-center items-center gap-4">
                            <button onclick="openModalEdit({{ $product }})" class="text-black hover:text-blue-600 text-lg">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            
                            <button onclick="openDeleteModal({{ $product->id }})" class="text-black hover:text-red-600 text-lg">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-6">Data kosong</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $products->links('pagination::tailwind') }}
        </div>
    </div>
</div>

<div id="modalApprove" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white w-1/2 rounded-xl shadow-2xl p-6">
        <h3 class="text-xl font-bold mb-4 border-b pb-2">Konfirmasi Stok Masuk</h3>
        <table class="w-full text-sm text-left mb-6">
            <thead class="bg-gray-100 font-bold">
                <tr>
                    <th class="p-2">Barang</th>
                    <th class="p-2 text-center">Jml Tambahan</th>
                    <th class="p-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingRestocks as $req)
                <tr class="border-b">
                    <td class="p-2">{{ $req->product->nama_barang }}</td>
                    <td class="p-2 text-center text-green-600 font-bold">+{{ $req->jumlah }}</td>
                    <td class="p-2 text-center">
                        <form action="{{ route('pemilik.restock.approve', $req->id) }}" method="POST">
                            @csrf
                            <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-xs font-bold">
                                <i class="fa-solid fa-check mr-1"></i> Terima
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-right">
            <button onclick="document.getElementById('modalApprove').classList.add('hidden')" class="text-gray-500 hover:text-gray-800 font-bold">Tutup</button>
        </div>
    </div>
</div>

<div id="modalEdit" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white w-1/3 rounded-xl shadow-2xl p-6 relative">
        <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
        <h3 class="text-xl font-bold mb-6 text-center">Edit Produk</h3>
        <form id="formEdit" action="" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="text-xs font-bold text-gray-500">Nama Barang</label>
                <input type="text" name="nama_barang" id="edit_nama" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-green-500 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-gray-500">Harga Beli</label>
                    <input type="number" name="harga_beli" id="edit_beli" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-green-500 outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500">Harga Jual</label>
                    <input type="number" name="harga_jual" id="edit_jual" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-green-500 outline-none">
                </div>
            </div>
            <button type="submit" class="w-full bg-[#1e4620] hover:bg-green-800 text-white py-2 rounded-lg font-bold shadow-md mt-2">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<div id="modalDelete" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white w-[400px] rounded-xl shadow-2xl p-6 relative flex flex-col items-center text-center">
        
        <button onclick="closeDeleteModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>

        <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Produk</h3>

        <p class="text-gray-500 text-sm mb-6 px-4 leading-relaxed">
            Yakin ingin menghapus produk ini?<br>
            Data tidak bisa dikembalikan
        </p>

        <form id="formDelete" action="" method="POST" class="w-full">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-[#1e4620] hover:bg-green-800 text-white font-bold py-2 px-10 rounded-full shadow-lg transition transform active:scale-95">
                Hapus
            </button>
        </form>
    </div>
</div>

<script>
    // Logic Modal Edit
    function openModalEdit(product) {
        document.getElementById('modalEdit').classList.remove('hidden');
        document.getElementById('formEdit').action = `/pemilik/product/update/${product.id}`;
        document.getElementById('edit_nama').value = product.nama_barang;
        document.getElementById('edit_beli').value = product.harga_beli;
        document.getElementById('edit_jual').value = product.harga_jual;
    }

    // Logic Modal Delete (Baru)
    function openDeleteModal(productId) {
        document.getElementById('modalDelete').classList.remove('hidden');
        // Set Action URL form delete secara dinamis
        document.getElementById('formDelete').action = `/admin/product/delete/${productId}`;
    }

    function closeDeleteModal() {
        document.getElementById('modalDelete').classList.add('hidden');
    }
</script>

@endsection