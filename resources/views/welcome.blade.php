<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBABES | Sistem Informasi Barang Bekas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bungee&family=Plus+Jakarta+Sans:wght@400;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fffbeb;
            background-image: radial-gradient(#d1d1d1 1.5px, transparent 0);
            background-size: 25px 25px;
            margin: 0; overflow: hidden; height: 100vh;
        }
        .font-bungee { font-family: 'Bungee', cursive; }

        nav { border-bottom: 6px solid #1a1a1a; background: #ff91af; padding: 1rem 3rem; }
        .logo-sibabes { font-family: 'Bungee', cursive; font-size: 2.8rem; color: #1a1a1a; text-shadow: 4px 4px 0px #f4ff5e; }
        .hero-wrapper { height: calc(100vh - 100px); display: flex; align-items: center; padding: 0 4rem; gap: 3rem; }
        .headline { font-family: 'Bungee', cursive; font-size: 4.5rem; line-height: 0.95; color: #1a1a1a; }

        .btn-neo {
            border: 4px solid #1a1a1a;
            box-shadow: 6px 6px 0px #1a1a1a;
            transition: 0.2s all ease;
            position: relative;
        }
        .btn-neo:hover {
            box-shadow: 12px 12px 0px #1a1a1a; 
            transform: translate(-4px, -4px);
            background-color: #262626; 
        }
        .btn-neo:active {
            box-shadow: 0px 0px 0px #1a1a1a; 
            transform: translate(6px, 6px);
        }

        .card-hero {
            background: white;
            border: 6px solid #1a1a1a;
            box-shadow: 20px 20px 0px #1a1a1a;
            transform: rotate(2deg);
            border-radius: 30px;
            padding: 2.5rem;
            width: 400px;
            position: relative;
        }
        .label-wow {
            position: absolute;
            left: -25px;   
            bottom: 20px;   
            z-index: 50; 
            background: #fde047; 
            border: 4px solid #1a1a1a;
            padding: 4px 12px;
            font-family: 'Bungee', cursive;
            transform: rotate(-15deg);
            box-shadow: 5px 5px 0px #1a1a1a;
        }
        
        @keyframes floaty {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }
        .rumah-gerak { display: inline-block; animation: floaty 3s ease-in-out infinite; }
        
        @keyframes sun-spin {
            from { transform: rotate(0deg); } to { transform: rotate(360deg); }
        }
        .matahari-gerak { display: inline-block; animation: floaty 4s ease-in-out infinite; }
        .matahari-gerak:hover { animation: sun-spin 2s linear infinite; }
    </style>
</head>
<body>

    <nav class="flex justify-between items-center sticky top-0 z-50">
        <h1 class="logo-sibabes">SIBABES!</h1>
        <div class="flex gap-8 items-center">
            <a href="{{ route('login') }}" class="font-bungee text-xl">MASUK</a>
            <a href="{{ route('register') }}" class="btn-neo bg-black text-white px-8 py-2 font-bungee rounded-xl">DAFTAR</a>
        </div>
    </nav>

    <main class="hero-wrapper">
        <div class="w-7/12 space-y-8">
            <div class="inline-block bg-[#4fa1f8] border-4 border-black px-5 py-1 text-white font-bungee text-xl -rotate-1 shadow-[6px 6px 0px_#000]">
                #BERBAGIITUKECE
            </div>
            <h2 class="headline">BARANG <span class="text-[#4fa1f8]">BEKAS</span> <br> JADI <span class="text-[#ff6b9d]">BERKAH</span> <br> UNTUK DESA.</h2>
            <p class="text-2xl font-extrabold text-gray-800 max-w-lg">
                Punya barang tak terpakai? Jangan dibuang! Kasihkan ke tetangga lewat <span class="bg-yellow-300 px-2 border-2 border-black">SIBABES</span>.
            </p>
            <a href="{{ route('register') }}" class="btn-neo inline-block bg-black text-white px-12 py-5 font-bungee text-2xl rounded-2xl mt-4">
                GAS BERBAGI! →
            </a>
        </div>

        <div class="w-5/12 flex justify-center">
            <div class="card-hero">
                <div class="label-wow">WOW!</div>
                <div class="text-center space-y-6">
                    <span class="text-9xl inline-block rumah-gerak" style="filter: drop-shadow(6px 6px 0px #000)">🏠</span>
                    <h3 class="font-bungee text-3xl">DARI WARGA <br> UNTUK WARGA</h3>
                    <p class="font-bold text-gray-500 text-lg">Solusi inventaris desa yang paling seru dan mudah digunakan.</p>
                </div>
                <div class="absolute -right-8 -bottom-8 text-7xl matahari-gerak" style="filter: drop-shadow(5px 5px 0px #000)">☀️</div>
            </div>
        </div>
    </main>

    <div class="fixed -bottom-10 -right-10 w-48 h-48 bg-pink-300 border-8 border-black rounded-full -z-10"></div>
    <div class="fixed -top-10 -left-10 w-32 h-32 bg-blue-300 border-4 border-black rounded-full -z-10"></div>

</body>
</html>