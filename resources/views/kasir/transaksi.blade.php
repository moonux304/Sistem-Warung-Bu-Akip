<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Warung Bu Akip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* Hide scrollbar for clean look */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-50 h-screen flex overflow-hidden">

    <aside class="w-64 bg-[#4a7c28] text-white flex flex-col justify-between p-6">
        <div>
            <div class="flex items-center gap-3 mb-10">
                <div class="bg-orange-500 p-2 rounded-full">
                    <i class="fa-solid fa-basket-shopping text-xl"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-tight">Warung<br>Bu Akip</h1>
                </div>
            </div>

            <nav class="space-y-4">
                <a href="#" class="flex items-center gap-3 bg-orange-500 text-white px-4 py-3 rounded-xl font-medium shadow-lg shadow-orange-500/30">
                    <i class="fa-solid fa-border-all"></i> Dashboard
                </a>
                <a href="#" class="flex items-center gap-3 text-green-100 px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    <!-- <i class="fa-solid fa-gear"></i> Settings -->
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="w-full border border-yellow-300 text-yellow-300 hover:bg-yellow-300 hover:text-green-900 font-bold py-3 rounded-xl transition flex justify-center items-center gap-2">
                Logout
            </button>
        </form>
    </aside>

    <main class="flex-1 flex flex-col h-full relative">
        
        <header class="bg-white p-6 flex justify-between items-center shadow-sm z-10">
            <p class="text-gray-500 text-sm">Anda masuk sebagai kasir.</p>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=random" class="w-8 h-8 rounded-full">
                    <span class="font-bold text-gray-700 text-sm">{{ Auth::user()->name }} <i class="fa-solid fa-chevron-down text-xs ml-1"></i></span>
                </div>
                <div class="relative">
                    <i class="fa-solid fa-bell text-gray-400"></i>
                    <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 no-scrollbar relative">
            
            @if(session('success'))
            <div id="notif" class="absolute top-4 right-8 bg-green-600 text-white px-6 py-3 rounded-lg shadow-xl flex items-center gap-3 animate-bounce">
                <i class="fa-solid fa-circle-check"></i>
                <span>Transaksi berhasil</span>
                <button onclick="document.getElementById('notif').remove()" class="ml-4 text-white/70 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm p-8 mb-6">
                <div class="flex items-end gap-6 mb-8 border-b pb-8">
                    <div class="flex-1">
                        <label class="block font-bold text-lg mb-2">Input barang</label>
                        <select id="productSelect" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-gray-700 focus:ring-2 focus:ring-green-500 outline-none" onchange="updateStok()">
                            <option value="" data-stok="0" selected disabled>Pilih barang...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-stok="{{ $product->stok }}">
                                    {{ $product->nama_barang }} (Rp {{ number_format($product->harga_jual, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="flex items-center gap-3">
                            <button onclick="changeQty(-1)" class="w-8 h-8 rounded-full border border-gray-400 flex items-center justify-center hover:bg-gray-100"><i class="fa-solid fa-minus text-gray-600"></i></button>
                            <span id="qtyDisplay" class="font-bold text-xl w-6 text-center">1</span>
                            <button onclick="changeQty(1)" class="w-8 h-8 rounded-full border border-gray-400 flex items-center justify-center hover:bg-gray-100"><i class="fa-solid fa-plus text-gray-600"></i></button>
                        </div>
                        <p class="text-xs text-red-500 mt-1">Stok tersedia: <span id="stokDisplay">-</span> pcs</p>
                    </div>

                    <div>
                        <button onclick="addToCart()" class="bg-[#1e4620] hover:bg-green-900 text-white px-10 py-3 rounded-lg font-bold shadow-lg transition transform active:scale-95">
                            Tambah
                        </button>
                    </div>
                </div>

                <table class="w-full">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="pb-3 font-medium">Nama barang</th>
                            <th class="pb-3 font-medium">Harga</th>
                            <th class="pb-3 font-medium text-center">Jumlah</th>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-800 font-semibold">
                        @forelse(session('cart', []) as $id => $details)
                        <tr class="border-b last:border-0">
                            <td class="py-4">{{ $details['name'] }}</td>
                            <td class="py-4">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                            <td class="py-4 text-center">{{ $details['quantity'] }}</td>
                            <td class="py-4 text-right">
                                <a href="{{ route('remove.cart', $id) }}" class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-400 italic">Belum ada barang dipilih</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-8 relative">
                <div class="absolute top-8 right-8 cursor-pointer group">
                    <i class="fa-solid fa-ellipsis-vertical text-xl text-gray-400 hover:text-gray-800"></i>
                    <div class="hidden group-hover:block absolute right-0 bg-white shadow-xl border rounded-lg w-48 py-2 z-20">
                        <div class="px-4 py-2 text-xs text-gray-400 font-bold uppercase tracking-wider">Opsi Struk</div>
                        <button onclick="printStruk()" class="w-full text-left px-4 py-2 hover:bg-gray-50 text-gray-700 text-sm">
                            <i class="fa-solid fa-print mr-2"></i> Cetak / PDF
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-[650px]">
                    <h3 class="text-xl font-bold">Total</h3>
                    <h3 class="text-2xl font-bold">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                </div>

                <form action="{{ route('kasir.checkout') }}" method="POST" id="checkoutForm">
                    @csrf
                    <input type="hidden" name="total_semua" id="totalSemua" value="{{ $total }}">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block font-bold mb-2">Total tunai</label>
                            <input type="number" name="bayar" id="uangBayar" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-green-500" placeholder="Masukkan total tunai..." oninput="hitungKembalian()" required>
                        </div>
                        <div>
                            <label class="block font-bold mb-2">Kembalian</label>
                            <input type="text" id="kembalianDisplay" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50 text-gray-500" placeholder="Rp 0" readonly>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-orange-100 hover:bg-orange-200 text-orange-600 font-bold py-4 rounded-xl transition" {{ $total == 0 ? 'disabled' : '' }}>
                        Proses Pembayaran
                    </button>
                </form>
            </div>

        </div>
    </main>

    <div id="strukPrintArea" class="hidden">
        <div style="width: 300px; font-family: 'Courier New', monospace; padding: 20px; background: white;">
            <div style="text-align: center; margin-bottom: 20px;">
                <h2 style="font-weight: bold; margin: 0;">Warung Bu Akip</h2>
                <p style="font-size: 12px; margin: 5px 0;">Jl. Palembang-Prabumulih Km 32</p>
                <p style="font-size: 12px; color: #666;">{{ now()->format('Y-m-d H:i') }}</p>
            </div>
            <hr style="border-top: 1px dashed #000;">
            <table style="width: 100%; font-size: 12px; margin: 10px 0;">
                @foreach(session('cart', []) as $details)
                <tr>
                    <td colspan="2" style="padding-top: 5px;">{{ $details['name'] }}</td>
                </tr>
                <tr>
                    <td>{{ $details['quantity'] }} x {{ number_format($details['price'], 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </table>
            <hr style="border-top: 1px dashed #000;">
            <table style="width: 100%; font-size: 12px; font-weight: bold; margin-top: 10px;">
                <tr>
                    <td>Total</td>
                    <td style="text-align: right;">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Bayar</td>
                    <td style="text-align: right;" id="strukBayar">-</td>
                </tr>
                <tr>
                    <td>Kembali</td>
                    <td style="text-align: right;" id="strukKembali">-</td>
                </tr>
            </table>
            <div style="text-align: center; margin-top: 20px; font-size: 10px;">
                <p>Terima Kasih!</p>
                <p>Barang yang dibeli tidak dapat ditukar.</p>
            </div>
        </div>
    </div>

    <script>
        let currentQty = 1;

        // Update Text Stok saat pilih barang
        function updateStok() {
            const select = document.getElementById('productSelect');
            const selectedOption = select.options[select.selectedIndex];
            const stok = selectedOption.getAttribute('data-stok');
            document.getElementById('stokDisplay').innerText = stok;
        }

        // Logic Plus Minus
        function changeQty(amount) {
            currentQty += amount;
            if (currentQty < 1) currentQty = 1;
            document.getElementById('qtyDisplay').innerText = currentQty;
        }

        // Logic Tombol Tambah (Redirect ke Controller)
        function addToCart() {
            const id = document.getElementById('productSelect').value;
            if (!id) {
                alert("Pilih barang dulu!");
                return;
            }
            // Panggil URL add-to-cart dengan parameter qty
            window.location.href = `/kasir/add-to-cart/${id}?qty=${currentQty}`;
        }

        // Hitung Kembalian Realtime
        function hitungKembalian() {
            const total = parseInt(document.getElementById('totalSemua').value);
            const bayar = parseInt(document.getElementById('uangBayar').value) || 0;
            const kembalian = bayar - total;

            if (kembalian >= 0) {
                document.getElementById('kembalianDisplay').value = "Rp " + kembalian.toLocaleString('id-ID');
            } else {
                document.getElementById('kembalianDisplay').value = "-";
            }
        }

        // Fungsi Cetak Struk
        function printStruk() {
            // Update nilai bayar & kembali di struk tersembunyi
            const bayar = document.getElementById('uangBayar').value || 0;
            const kembalian = document.getElementById('kembalianDisplay').value || 0;
            
            document.getElementById('strukBayar').innerText = "Rp " + parseInt(bayar).toLocaleString('id-ID');
            document.getElementById('strukKembali').innerText = kembalian;

            // Buka window baru untuk print
            const printContent = document.getElementById('strukPrintArea').innerHTML;
            const win = window.open('', '', 'height=700,width=400');
            win.document.write('<html><head><title>Struk Belanja</title></head><body>');
            win.document.write(printContent);
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }
    </script>
</body>
</html>