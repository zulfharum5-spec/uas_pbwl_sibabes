<x-guest-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bungee&family=Plus+Jakarta+Sans:wght@400;800&display=swap');

        /* 1. Usir Logo & Background Bintik SAKTI */
        .min-h-screen > div:first-child > a, svg { display: none !important; }
        .min-h-screen { 
            background-color: #fffbeb !important; 
            background-image: radial-gradient(#d1d1d1 1.5px, transparent 0) !important;
            background-size: 20px 20px !important;
            display: flex !important; 
            align-items: center !important; 
            justify-content: center !important; 
            min-height: 100vh !important;
            padding: 20px !important;
        }

        /* 2. Kotak Utama: Bantet & Gemoy */
        .main-card {
            background: white;
            border: 6px solid #1a1a1a;
            border-radius: 40px;
            box-shadow: 12px 12px 0px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px; 
            padding: 35px 35px;
            position: relative;
            z-index: 10;
        }

        /* 3. Matahari & Stiker Kecil */
       /* 4. Matahari: Pindah ke Pojok Kiri Atas (Sesuai request Zulfa!) */
        .sun-top {
            position: absolute;
            top: -45px;    /* Sedikit lebih tinggi biar makin gemoy */
            left: -40px;   /* Menjauh ke arah kiri luar kotak */
            right: auto;   /* Pastikan posisi kanan dimatikan */
            transform: rotate(-15deg); /* Miring ke kiri biar estetik */
            font-size: 6rem; /* Tetap besar biar gagah */
            filter: drop-shadow(6px 6px 0px #1a1a1a);
            z-index: 20; 
        }

        .sticker-bubble {
            position: absolute;
            right: -20px;
            bottom: 60px;
            background: #ffcfd2;
            border: 3px solid #1a1a1a;
            padding: 6px 10px;
            border-radius: 15px;
            font-family: 'Bungee', cursive;
            font-size: 0.65rem;
            transform: rotate(-10deg);
            box-shadow: 4px 4px 0px #1a1a1a;
        }

        /* 4. Typography & Form */
        .auth-title {
            font-family: 'Bungee', cursive;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 25px;
            line-height: 1.1;
        }

        .input-group { margin-bottom: 15px; }
        .input-label { font-family: 'Bungee', cursive; font-size: 0.7rem; margin-bottom: 5px; display: block; }

        .neo-input {
            width: 100%;
            border: 3px solid #1a1a1a !important;
            border-radius: 12px !important;
            padding: 10px 15px !important;
            font-weight: 800;
            font-size: 0.9rem;
            background: white !important;
        }

        /* 5. Tombol Login */
        .btn-black {
            width: 100%;
            background: #1a1a1a;
            color: white;
            font-family: 'Bungee', cursive;
            padding: 15px;
            font-size: 1.2rem;
            border-radius: 15px;
            border: none;
            margin-top: 10px;
            box-shadow: 0px 5px 0px #f4ff5e;
            cursor: pointer;
        }

        .register-text { 
            text-align: center; 
            margin-top: 20px; 
            font-weight: 800; 
            font-size: 0.8rem; 
        }
    </style>

    <div class="main-card">
        <div class="sun-top">☀️</div>
        <div class="sticker-bubble">WELCOME <br> BACK!</div>

        <h2 class="auth-title">MASUK KE <br> SIBABES!</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="input-group">
                <label class="input-label">EMAIL KAMU</label>
                <input type="email" name="email" class="neo-input" placeholder="email@kece.com" required autofocus>
            </div>

            <div class="input-group">
                <label class="input-label">PASSWORD</label>
                <input type="password" name="password" class="neo-input" placeholder="Sssshh..." required>
            </div>

            <button type="submit" class="btn-black">GAS LOGIN!</button>

            <div class="register-text">
                Belum punya akun? <a href="{{ route('register') }}" style="color: black; text-decoration: underline;">DAFTAR DISINI</a>
            </div>
        </form>
    </div>
</x-guest-layout>