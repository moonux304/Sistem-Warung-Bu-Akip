<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner - Warung Bu Akip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-sidebar { background: linear-gradient(180deg, #4a7c28 0%, #facc15 100%); }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <aside class="w-64 gradient-sidebar text-white flex flex-col justify-between py-6 shadow-xl z-20">
        <div>
            <div class="px-6 mb-10 flex items-center gap-3">
                <div class="bg-orange-500 p-2 rounded-full shadow-lg"><i class="fa-solid fa-cart-shopping text-xl"></i></div>
                <div><h1 class="font-bold text-lg leading-tight">Warung<br>Bu Akip</h1></div>
            </div>

            <nav class="space-y-2 px-4">
                
                <a href="{{ route('pemilik.dashboard') }}" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl transition 
                   {{ request()->routeIs('pemilik.dashboard') ? 'bg-orange-500 shadow-md' : 'hover:bg-white/10' }}">
                    <i class="fa-solid fa-border-all text-lg w-6"></i> <span class="font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('pemilik.products') }}" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl transition 
                   {{ request()->routeIs('pemilik.products') ? 'bg-orange-500 shadow-md' : 'hover:bg-white/10' }}">
                    <i class="fa-solid fa-box text-lg w-6"></i> <span class="font-medium">Produk</span>
                </a>

                <a href="{{ route('pemilik.laporan') }}" 
                   class="flex items-center gap-4 px-4 py-3 rounded-xl transition 
                   {{ request()->routeIs('pemilik.laporan') ? 'bg-orange-500 shadow-md' : 'hover:bg-white/10' }}">
                    <i class="fa-solid fa-file-invoice-dollar text-lg w-6"></i> <span class="font-medium">Laporan keuangan</span>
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
            <h2 class="text-gray-500">Anda masuk sebagai pemilik.</h2>
            <div class="flex items-center gap-2">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=0D8ABC&color=fff" class="w-10 h-10 rounded-full border border-gray-300">
                <span class="font-bold text-gray-700 text-sm">{{ Auth::user()->name }} <i class="fa-solid fa-chevron-down ml-1 text-xs"></i></span>
            </div>
        </div>
        @yield('content')
    </main>
    
    @stack('scripts')
</body>
</html>