<x-app-layout>
    <x-slot name="header">🤝 DATABASE PENYUMBANG SIBABES</x-slot>

    <style>
        .sticky-box-zulfa {
            position: -webkit-sticky;
            position: sticky;
            top: 20px;
            z-index: 10;
        }

        .btn-zulfa-hover {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
            font-family: 'Bungee', sans-serif;
            cursor: pointer;
        }

        .btn-zulfa-hover:hover {
            background-color: #81d8f7 !important; 
            color: #1a1a1a !important;
            box-shadow: 0px 6px 0px #1a1a1a !important; 
            transform: translateY(-5px) rotate(-1deg); 
        }

        .neo-card-list {
            background: #ffffff;
            border: 4px solid #1a1a1a;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 8px 8px 0px #81d8f7; 
        }

        .neo-card-list:hover {
            transform: scale(1.02);
            box-shadow: 12px 12px 0px #f4ff5e; 
        }

        .icon-circle {
            width: 50px;
            height: 50px;
            background: #f4ff5e;
            border: 3px solid #1a1a1a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 15px;
            box-shadow: 3px 3px 0px #1a1a1a;
        }
    </style>

    <div class="row g-4 align-items-start">
        <div class="col-lg-4 sticky-box-zulfa">
            <div class="card p-4 border-4 border-dark" 
                 style="background-color: #1a1a1a; border-radius: 25px; box-shadow: 10px 10px 0px #ff90e8;">
                
                <h4 class="text-white text-center mb-4" style="font-family: 'Bungee';">ENTRI BARU ✍️</h4>

                <form action="{{ route('penyumbang.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="nama_penyumbang" class="form-control border-3 border-dark p-3 fw-bold" style="border-radius: 15px;" placeholder="Nama Lengkap..." required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="kontak" class="form-control border-3 border-dark p-3 fw-bold" style="border-radius: 15px;" placeholder="No. WhatsApp..." required>
                    </div>
                    <div class="mb-4">
                        <textarea name="alamat" class="form-control border-3 border-dark p-3 fw-bold" style="border-radius: 15px;" rows="2" placeholder="Alamat Tinggal..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-zulfa-hover w-100 py-3 border-3 border-dark" 
                            style="background-color: #f4ff5e; 
                                   color: #1a1a1a; 
                                   border-radius: 15px; 
                                   box-shadow: 0px 5px 0px #81d8f7; 
                                   font-family: 'Bungee';">
                        GAS SIMPAN! 🚀
                    </button>
                </form>
            </div>

            <div class="mt-4 p-3 border-4 border-dark text-center" 
                style="background-color: #ffffff; border-radius: 20px; box-shadow: 6px 6px 0px #1a1a1a;">
                <p class="m-0 fw-bold text-muted small">DATABASE TERISI</p>
                <h3 class="m-0 fw-800" style="font-family: 'Bungee';">{{ $penyumbangs->count() }} JIWA</h3>
            </div>
        </div>

        <div class="col-lg-8">
            <h4 class="mb-4 ps-2" style="font-family: 'Bungee'; letter-spacing: 2px;">👑 DAFTAR DERMAWAN</h4>
            
            @forelse($penyumbangs as $orang)
            <div class="neo-card-list">
                <div class="d-flex align-items-center">
                    <div class="icon-circle">👤</div>
                    <div>
                        <h5 class="m-0 fw-800 text-uppercase" style="font-family: 'Plus Jakarta Sans'; letter-spacing: 1px;">
                            {{ $orang->nama_penyumbang }}
                        </h5>
                        <div class="mt-1">
                            <span class="me-3 small fw-bold text-muted">📞 {{ $orang->kontak }}</span>
                            <span class="small fw-bold text-muted">📍 {{ $orang->alamat }}</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('penyumbang.edit', $orang->id) }}" 
                       class="btn btn-sm btn-zulfa-hover border-3 border-dark p-2" 
                       style="background-color: #81d8f7; border-radius: 10px; box-shadow: 0px 4px 0px #1a1a1a;">
                        ✏️
                    </a>
                    <form action="{{ route('penyumbang.destroy', $orang->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-zulfa-hover border-3 border-dark p-2" 
                                style="background-color: #ff4d4d; color: white; border-radius: 10px; box-shadow: 0px 4px 0px #1a1a1a;"
                                onclick="return confirm('Yakin mau hapus?')">
                            🗑️
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center p-5 border-4 border-dashed border-dark" style="border-radius: 25px;">
                <h1 style="font-size: 4rem;">🏜️</h1>
                <p class="fw-bold">Belum ada penyumbang, ayo tambah!</p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>