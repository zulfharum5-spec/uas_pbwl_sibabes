<x-guest-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bungee&family=Plus+Jakarta+Sans:wght@400;800&display=swap');

        /* 1. Usir Logo Laravel & Tampilkan Background SAKTI */
        .min-h-screen > div:first-child > a, svg { display: none !important; }
        
        .min-h-screen { 
            /* Background bintik-bintik dipaksa muncul di sini */
            background-color: #fffbeb !important; 
            background-image: radial-gradient(#d1d1d1 1.5px, transparent 0) !important;
            background-size: 20px 20px !important;
            display: flex !important; 
            align-items: center !important; 
            justify-content: center !important; 
            min-height: 100vh !important;
            padding: 20px !important;
        }

        /* 2. Reset Body supaya tidak bentrok */
        html, body { 
            height: 100%; 
            margin: 0; 
            background-color: #fffbeb; 
        }

        /* 3. Kotak Utama: Bantet & Gemoy (Gak Lonjong) */
        .main-card {
            background: white;
            border: 6px solid #1a1a1a;
            border-radius: 40px;
            box-shadow: 12px 12px 0px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px; 
            padding: 25px 35px; /* Padding makin pas */
            position: relative;
            z-index: 10;
        }

        /* 4. Matahari & Stiker */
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
            bottom: 80px;
            background: #c7f9cc;
            border: 3px solid #1a1a1a;
            padding: 6px 10px;
            border-radius: 15px;
            font-family: 'Bungee', cursive;
            font-size: 0.65rem;
            transform: rotate(12deg);
            box-shadow: 4px 4px 0px #1a1a1a;
        }

        /* 5. Typography & Form Compact */
        .auth-title {
            font-family: 'Bungee', cursive;
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 20px;
            line-height: 1.1;
        }

        .input-group { margin-bottom: 12px; }
        .input-label { 
            font-family: 'Bungee', cursive; 
            font-size: 0.65rem; 
            margin-bottom: 4px; 
            display: block; 
        }

        .neo-input {
            width: 100%;
            border: 3px solid #1a1a1a !important;
            border-radius: 12px !important;
            padding: 8px 15px !important;
            font-weight: 800;
            font-size: 0.85rem;
            background: white !important;
        }

        /* 6. Tombol Daftar */
        .btn-black {
            width: 100%;
            background: #1a1a1a;
            color: white;
            font-family: 'Bungee', cursive;
            padding: 12px;
            font-size: 1rem;
            border-radius: 12px;
            border: none;
            margin-top: 10px;
            box-shadow: 0px 5px 0px #f4ff5e;
            cursor: pointer;
        }

        .login-text { 
            text-align: center; 
            margin-top: 15px; 
            font-weight: 800; 
            font-size: 0.75rem; 
        }
    </style>

    <div class="main-card">
        <div class="sun-top">☀️</div>
        <div class="sticker-bubble">GRATIS & <br> GAMPANG!</div>

        <h2 class="auth-title">AYO GABUNG <br> SIBABES!</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="input-group">
                <label class="input-label">NAMA LENGKAP</label>
                <input type="text" name="name" class="neo-input" placeholder="Siapa namamu?" required>
            </div>

            <div class="input-group">
                <label class="input-label">EMAIL AKTIF</label>
                <input type="email" name="email" class="neo-input" placeholder="email@kece.com" required>
            </div>

          <div class="input-group">
    <label class="input-label">PASSWORD</label>
    <input type="password" name="password" 
           class="neo-input @error('password') is-invalid @enderror" 
           placeholder="Sssshh..." required>
    
    <small style="color: #666; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 0.6rem; display: block; margin-top: 4px;">
        * Minimal 8 karakter biar aman sentosa ya!
    </small>

    @error('password')
        <div style="color: #ff4d4d; font-weight: 800; font-size: 0.65rem; margin-top: 4px; line-height: 1.2;">
            ⚠️ Waduh! Password-nya kurang panjang nih!
        </div>
    @enderror
</div>

            <div class="input-group">
                <label class="input-label">ULANGI PASSWORD</label>
                <input type="password" name="password_confirmation" class="neo-input" placeholder="Ketik lagi!" required>
            </div>

            <button type="submit" class="btn-black">DAFTAR SEKARANG!</button>

            <div class="login-text">
                Sudah punya akun? <a href="{{ route('login') }}" style="color: black; text-decoration: underline;">LOGIN DISINI</a>
            </div>
        </form>
    </div>
</x-guest-layout>