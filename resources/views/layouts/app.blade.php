<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SIBABES | Sistem Informasi Barang Bekas</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bungee&family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">

        <style>
            :root {
                --neo-yellow: #f4ff5e; 
                --neo-pink: #ff90e8;   
                --neo-blue: #81d8f7;
                --neo-black: #1a1a1a;
            }

            html {
                overflow-y: scroll;
            }

            body {
                background-color: #fffbeb !important;
                background-image: radial-gradient(#d1d1d1 1.5px, transparent 0) !important;
                background-size: 20px 20px !important;
                font-family: 'Plus Jakarta Sans', sans-serif;
                color: var(--neo-black);
                margin: 0;
                padding: 0;
            }

            .navbar {
                background-color: white !important;
                border-bottom: 5px solid var(--neo-black) !important;
                padding: 1rem 0;
                margin-bottom: 2rem;
            }

            .navbar-brand {
                font-family: 'Bungee', cursive;
                font-size: 1.8rem;
                color: var(--neo-black) !important;
            }

            .nav-link {
                font-family: 'Bungee', cursive;
                font-size: 0.8rem;
                color: var(--neo-black) !important;
                margin: 0 10px;
                transition: all 0.2s;
                border: 2px solid transparent;
                padding: 8px 15px !important;
            }

            .active-neo {
                background-color: var(--neo-yellow) !important;
                border: 3px solid var(--neo-black) !important;
                border-radius: 12px;
                box-shadow: 4px 4px 0px var(--neo-black);
            }

            .nav-link:hover {
                background-color: var(--neo-pink);
                border: 2px solid var(--neo-black);
                border-radius: 12px;
            }

            .card {
                border: 4px solid var(--neo-black) !important;
                border-radius: 20px !important;
                box-shadow: 8px 8px 0px var(--neo-black);
            }

            .btn-neo {
                background-color: var(--neo-black) !important;
                color: white !important;
                font-family: 'Bungee', cursive;
                border-radius: 12px;
                padding: 10px 25px;
                border: 3px solid var(--neo-black) !important;
                box-shadow: 0px 5px 0px var(--neo-pink);
                transition: all 0.2s;
            }

            .btn-neo:hover {
                background-color: var(--neo-pink) !important;
                color: var(--neo-black) !important;
                box-shadow: 0px 5px 0px var(--neo-black);
                transform: translateY(-2px);
            }

            .main-wrapper-sibabes {
                width: 100%;
                max-width: 1250px; 
                margin: 0 auto;
            }

            .dropdown-menu {
                border: 3px solid var(--neo-black) !important;
                border-radius: 12px !important;
                box-shadow: 5px 5px 0px var(--neo-black);
            }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="min-h-screen">
            <nav class="navbar navbar-expand-lg sticky-top">
                <div class="container-fluid px-md-5">
                    <a class="navbar-brand fw-800" href="{{ route('dashboard') }}">
                        <span style="color: var(--neo-pink);">SI</span>BABES
                    </a>
                    
                    <button class="navbar-toggler border-2 border-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active-neo' : '' }}" href="{{ route('dashboard') }}">🏠 DASHBOARD</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('penyumbang*') ? 'active-neo' : '' }}" href="{{ route('penyumbang.index') }}">🤝 PENYUMBANG</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('kategori*') ? 'active-neo' : '' }}" href="{{ route('kategori.index') }}">📂 KATEGORI</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('barang*') ? 'active-neo' : '' }}" href="{{ route('barang.index') }}">📦 DATA BARANG</a>
                            </li>
                        </ul>
                        
                        <div class="dropdown">
                            <button class="btn btn-neo dropdown-toggle text-uppercase" type="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end p-2">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="btn w-100 fw-bold border-2 border-dark" 
                                            style="background-color: #fe5f5f; border-radius: 10px; font-family: 'Bungee'; font-size: 0.7rem;">
                                            LOGOUT 🚪
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="container-fluid px-4 pb-5">
                <div class="main-wrapper-sibabes">
                    @isset($header)
                        <div class="card p-4 mb-4" style="background-color: var(--neo-yellow);">
                            <h2 class="fw-800 m-0" style="font-family: 'Bungee';">
                                {{ $header }}
                            </h2>
                        </div>
                    @endisset

                    {{ $slot }}
                </div>
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>