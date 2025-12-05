<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Bu Akip - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-sidebar { background: linear-gradient(180deg, #4a7c28 0%, #facc15 100%); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow-x: hidden; overflow-y: hidden !important; }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <aside class="w-64 gradient-sidebar text-white flex flex-col justify-between py-6 shadow-xl z-20 overflow-y-auto no-scrollbar">
        <div>
            <div class="px-6 mb-10 flex items-center gap-3">
                <div class="bg-orange-500 p-2 rounded-full shadow-lg">
                    <i class="fa-solid fa-cart-shopping text-xl"></i>
                </div>
                <div><h1 class="font-bold text-lg leading-tight">Warung<br>Bu Akip</h1></div>
            </div>

            <nav class="space-y-2 px-4">
                
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fa-solid fa-border-all text-lg w-6"></i> <span class="font-medium">Dashboard</span>
                </a>
                
                @php $isProduk = request()->routeIs('admin.products') || request()->routeIs('product.*'); @endphp
                <div>
                    <div onclick="toggleDropdown('produk-menu', 'produk-arrow', this)" 
                         class="flex items-center gap-4 px-4 py-3 rounded-xl cursor-pointer transition select-none group {{ $isProduk ? 'bg-orange-500 shadow-md' : 'hover:bg-white/10' }}">
                        <i class="fa-solid fa-box text-lg w-6"></i> 
                        <span class="font-medium flex-1">Produk</span>
                        <i id="produk-arrow" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ $isProduk ? 'rotate-180' : '' }}"></i>
                    </div>
                    <div id="produk-menu" class="{{ $isProduk ? '' : 'hidden' }} mt-2 ml-2 bg-[#FFF8C9] rounded-xl overflow-hidden shadow-inner">
                        <a href="{{ route('admin.products') }}" class="block px-6 py-3 text-[#1e4620] font-bold text-sm hover:bg-yellow-200 {{ request()->routeIs('admin.products') ? 'bg-yellow-200' : '' }}">Semua produk</a>
                        <a href="{{ route('admin.products') }}" class="block px-6 py-3 text-[#1e4620] font-bold text-sm hover:bg-yellow-200">Tambahkan produk</a>
                        <a href="#" class="block px-6 py-3 text-[#1e4620] font-bold text-sm hover:bg-yellow-200">Manajemen stok</a>
                    </div>
                </div>
                
                @php $isLaporan = request()->routeIs('admin.reports.*'); @endphp
                <div>
                    <div onclick="toggleDropdown('laporan-menu', 'laporan-arrow', this)" 
                         class="flex items-center gap-4 px-4 py-3 rounded-xl cursor-pointer transition select-none group {{ $isLaporan ? 'bg-orange-500 shadow-md' : 'hover:bg-white/10' }}">
                        <i class="fa-solid fa-file-invoice text-lg w-6"></i> 
                        <span class="font-medium flex-1">Data & laporan</span>
                        <i id="laporan-arrow" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ $isLaporan ? 'rotate-180' : '' }}"></i>
                    </div>
                    <div id="laporan-menu" class="{{ $isLaporan ? '' : 'hidden' }} mt-2 ml-2 bg-[#FFF8C9] rounded-xl overflow-hidden shadow-inner">
                        <a href="{{ route('admin.reports.sales') }}" class="block px-6 py-3 text-[#1e4620] font-bold text-sm hover:bg-yellow-200 {{ request()->routeIs('admin.reports.sales') ? 'bg-yellow-200' : '' }}">Laporan penjualan</a>
                        <a href="{{ route('admin.reports.performance') }}" class="block px-6 py-3 text-[#1e4620] font-bold text-sm hover:bg-yellow-200">Performa Kategori</a>
                    </div>
                </div>
                
                <a href="#" class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-white/10 transition opacity-90">
                    <i class="fa-solid fa-gear text-lg w-6"></i> <span class="font-medium">Pengaturan</span>
                </a>
            </nav>
        </div>

        <div class="px-6 mt-6">
             <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full border border-yellow-200 text-yellow-100 hover:bg-yellow-400 hover:text-green-900 font-bold py-3 rounded-xl transition shadow-sm">Logout</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8 relative">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-gray-500">Anda masuk sebagai Administrator.</h2>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=0D8ABC&color=fff" class="w-10 h-10 rounded-full border border-gray-300">
                    <span class="font-bold text-gray-700 text-sm">{{ Auth::user()->name }} <i class="fa-solid fa-chevron-down ml-1 text-xs"></i></span>
                </div>
                <div class="relative"><i class="fa-solid fa-bell text-gray-400"></i><span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span></div>
            </div>
        </div>

        @yield('content')
    </main>

    <script>
        function toggleDropdown(menuId, arrowId, element) {
            const menu = document.getElementById(menuId);
            const arrow = document.getElementById(arrowId);
            menu.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
            
            if (!menu.classList.contains('hidden')) {
                element.classList.add('bg-orange-500', 'shadow-md');
                element.classList.remove('hover:bg-white/10');
            } else {
                element.classList.remove('bg-orange-500', 'shadow-md');
                element.classList.add('hover:bg-white/10');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>