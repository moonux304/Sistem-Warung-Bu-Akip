<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Warung Bu Akip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        
        /* Custom shape untuk lengkungan di tengah */
        .custom-shape {
            border-top-left-radius: 150px;
            border-bottom-left-radius: 50px;
        }
    </style>
</head>
<body class="bg-gray-100 h-screen w-full flex overflow-hidden">

    <div class="hidden md:flex w-1/2 relative bg-white items-center justify-center">
        
        <div class="absolute top-10 left-10 w-24 h-24 bg-green-200 rounded-full opacity-50 blur-sm"></div>
        <div class="absolute bottom-20 right-20 w-32 h-32 bg-green-200 rounded-full opacity-50 blur-sm"></div>
        <div class="absolute top-1/2 left-20 w-16 h-16 bg-green-300 rounded-full opacity-30"></div>
        
        <div class="absolute w-[400px] h-[400px] bg-green-100 rounded-[3rem] rotate-12 z-0"></div>

        <div class="z-10 relative">
            <img src="https://img.freepik.com/free-vector/cashier-concept-illustration_114360-2646.jpg?w=740" 
                 alt="Ilustrasi Kasir" 
                 class="w-96 h-auto mix-blend-multiply object-contain">
        </div>
    </div>

    <div class="w-full md:w-1/2 bg-gradient-to-br from-green-700 to-green-900 custom-shape flex flex-col justify-center items-center text-white relative shadow-2xl">
        
        <div class="absolute top-0 right-0 w-40 h-40 bg-white opacity-5 rounded-full -mr-10 -mt-10"></div>
        <div class="absolute bottom-10 left-10 w-20 h-20 bg-white opacity-5 rounded-full"></div>

        <div class="w-full max-w-md px-8 z-10 flex flex-col items-center">
            
            <div class="bg-orange-500 w-24 h-24 rounded-full flex items-center justify-center mb-4 shadow-lg border-4 border-orange-400">
                <i class="fa-solid fa-cart-shopping text-4xl text-white"></i>
                <span class="absolute text-white font-bold text-sm mt-1 ml-1" style="transform: translate(10px, -10px);">B</span>
            </div>

            <h1 class="text-3xl font-bold mb-1">Selamat datang!</h1>
            <p class="text-green-100 mb-8 font-light">Warung Bu Akip</p>

            <form action="{{ route('login') }}" method="POST" class="w-full space-y-4">
                @csrf @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative text-sm" role="alert">
                        <strong class="font-bold">Oops!</strong>
                        <span class="block sm:inline">{{ $errors->first() }}</span>
                    </div>
                @endif
                
                <div class="relative">
                    <div class="flex items-center bg-green-100/90 rounded-lg overflow-hidden shadow-inner focus-within:ring-2 focus-within:ring-orange-400 transition">
                        <div class="pl-4 pr-2 py-3 text-gray-600">
                            <i class="fa-regular fa-user text-xl"></i>
                        </div>
                        <input type="text" name="username" placeholder="Username" required 
                               class="w-full bg-transparent border-none focus:outline-none text-gray-700 py-3 px-2 placeholder-gray-500 font-medium">
                    </div>
                </div>

                <div class="relative">
                    <div class="flex items-center bg-green-100/90 rounded-lg overflow-hidden shadow-inner focus-within:ring-2 focus-within:ring-orange-400 transition">
                        <div class="pl-4 pr-2 py-3 text-gray-600">
                            <i class="fa-solid fa-lock text-xl"></i>
                        </div>
                        <input type="password" name="password" placeholder="Password" required 
                               class="w-full bg-transparent border-none focus:outline-none text-gray-700 py-3 px-2 placeholder-gray-500 font-medium">
                    </div>
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg shadow-lg transform transition hover:-translate-y-1 hover:shadow-xl mt-4">
                    Sign In
                </button>

            </form>
            
            <p class="mt-6 text-sm text-green-100 opacity-60">
                &copy; 2025 Kelompok 4 RPL
            </p>
        </div>
    </div>

</body>
</html>