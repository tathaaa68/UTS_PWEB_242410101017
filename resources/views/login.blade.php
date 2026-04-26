<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confess.in | Suaramu, Aman di Sini</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #FDF2F8; 
            overflow: hidden;
            position: relative;
        }

        .bubble {
            position: absolute;
            border-radius: 50%;
            opacity: 0.5;
            z-index: 0;
            filter: blur(2px);
        }
        .bubble-1 { width: 300px; height: 300px; background: #D1E9F6; top: -50px; left: -100px; } 
        .bubble-2 { width: 200px; height: 200px; background: #FDE68A; bottom: 10%; right: -50px; } 
        .bubble-3 { width: 150px; height: 150px; background: #FBCFE8; bottom: -50px; left: 15%; } 
        .bubble-4 { width: 100px; height: 100px; background: #A7F3D0; top: 20%; left: 30%; }

        .glass-card {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 15px 35px rgba(244, 114, 182, 0.15); 
            z-index: 10;
            position: relative;
        }

        .input-bubble {
            background-color: #D1E9F6; 
            border-radius: 9999px;
            transition: all 0.3s ease;
        }
        .input-bubble:focus {
            background-color: #A7F3D0; 
            transform: scale(1.02);
        }

        .letter-L { color: #A7F3D0; } 
        .letter-o { color: #FBCFE8; } 
        .letter-g { color: #FDE68A; } 
        .letter-dash { color: #4B5563; } 
        .letter-I { color: #60A5FA; } 
        .letter-n { color: #FB923C; } 

        .floating-art {
            animation: float 4s ease-in-out infinite;
        }

    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="bubble bubble-1"></div>
    <div class="bubble bubble-2"></div>
    <div class="bubble bubble-3"></div>
    <div class="bubble bubble-4"></div>

    <main class="w-full max-w-6xl grid md:grid-cols-5 gap-10 items-center relative z-10">
        
        <div class="flex justify-center md:col-span-2 order-2 md:order-1">
            <div class="glass-card w-full max-w-md p-10 rounded-[40px]">
                
                <div class="text-center mb-10 select-none">
                    <div class="text-5xl font-bold tracking-tighter mb-1">
                        <span class="letter-L">L</span><span class="letter-o">o</span><span class="letter-g">g</span><span class="letter-dash">-</span><span class="letter-I">I</span><span class="letter-n">n</span>
                    </div>
                    <p class="text-gray-600 mt-2 font-medium">Buka gembok pintumu secara anonim.</p>
                </div>
                
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div class="relative group">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none">
                            <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text" required name="username" placeholder="User Name / Email"
                            class="input-bubble w-full pl-14 pr-6 py-4 font-semibold text-gray-800 placeholder-gray-600 focus:outline-none focus:ring-4 focus:ring-green-200">
                    </div>

                    <div class="relative group">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none">
                            <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" required name="password" placeholder="● ● ● ● ● ● ●"
                            class="input-bubble w-full pl-14 pr-6 py-4 font-semibold text-gray-800 placeholder-gray-600 focus:outline-none focus:ring-4 focus:ring-green-200">
                    </div>

                    <button type="submit" class="w-full py-4 bg-pink-400 text-white font-bold rounded-full hover:bg-pink-500 transition-all duration-300 transform hover:scale-105 shadow-md active:scale-95">
                        BUKA GEMBOK
                    </button>
                </form>
            </div>
        </div>

        <div class="hidden md:flex md:col-span-3 flex-col items-center justify-center text-center space-y-8 order-1 md:order-2">
            <div class="relative floating-art p-4 bg-white/40 rounded-full backdrop-blur-sm">
                <img src="maskotfix.png" alt="Ilustrasi Anonim" class="w-80 h-80 object-contain drop-shadow-lg">
            </div>

            <div class="max-w-md">
                <h2 class="text-4xl font-extrabold text-gray-800 tracking-tight leading-tight">
                    Ruang Aman Mahasiswa
                </h2>
                <p class="text-gray-700 mt-4 text-lg font-medium">
                    Tempat di mana <span class="font-bold text-pink-500">identitasmu terkunci</span>, tapi suaramu <span class="font-bold text-blue-500">didengar</span>.
                </p>
            </div>
        </div>

    </main>

</body>
</html>