<x-app-layout>
    <x-slot name="header">📂 MANAJEMEN KATEGORI SIBABES</x-slot>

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
        }
        
        .btn-zulfa-hover:hover {
            background-color: #81d8f7 !important;
            color: #1a1a1a !important;
            box-shadow: 0px 6px 0px #1a1a1a !important;
            transform: translateY(-5px) rotate(-1deg);
        }

        .btn-hapus-zulfa:hover {
            background-color: #ff4d4d !important;
            color: white !important;
            transform: translateY(-5px) rotate(1deg) !important;
        }

        .kat-tag {
            display: inline-block;
            background: white;
            border: 3px solid #1a1a1a;
            padding: 5px 15px;
            border-radius: 10px;
            box-shadow: 4px 4px 0px #81d8f7;
            font-weight: 800;
        }
    </style>

    <div class="row g-4 align-items-start">
        <div class="col-lg-4 sticky-box-zulfa">
            <div class="card p-4 border-4 border-dark" 
                 style="background-color: #1a1a1a; border-radius: 25px; box-shadow: 10px 10px 0px #81d8f7;">
                
                <h4 class="text-white text-center mb-4" style="font-family: 'Bungee';">KATEGORI BARU 📑</h4>

                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="text-white small fw-bold mb-2 text-uppercase">Nama Kategori</label>
                        <input type="text" name="nama_kategori" 
                               class="form-control border-3 border-dark p-3 fw-bold" 
                               style="border-radius: 15px;" 
                               placeholder="Ketik di sini..." required>
                    </div>
                    
                    <button type="submit" class="btn btn-zulfa-hover w-100 py-3 border-3 border-dark" 
                            style="background-color: #f4ff5e; color: #1a1a1a; border-radius: 15px; box-shadow: 0px 5px 0px #81d8f7;">
                        SIMPAN DATA 💾
                    </button>
                </form>

                <div class="mt-4 p-3 border-3 border-light text-center" 
                    style="background-color: rgba(255,255,255,0.1); border-radius: 15px;">
                    <span class="text-white" style="font-family: 'Bungee'; font-size: 0.8rem;">
                        TOTAL: {{ $kategoris->count() }} DATA
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card p-4 bg-white border-4 border-dark" 
                 style="border-radius: 25px; box-shadow: 12px 12px 0px #81d8f7;">
                
                <h5 class="fw-800 mb-4" style="font-family: 'Bungee';">📑 DAFTAR KATEGORI</h5>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr style="font-family: 'Bungee'; border-bottom: 4px solid #1a1a1a;">
                                <th class="py-3">NAMA KATEGORI</th>
                                <th class="text-center py-3">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategoris as $kat)
                            <tr style="border-bottom: 2px solid #1a1a1a;">
                                <td class="py-3">
                                    <div class="kat-tag text-uppercase">
                                        # {{ $kat->nama_kategori }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('kategori.edit', $kat->id) }}" 
                                           class="btn btn-sm fw-bold border-2 border-dark px-3 py-2 btn-zulfa-hover" 
                                           style="background-color: #81d8f7; color: #1a1a1a; border-radius: 8px; box-shadow: 0px 3px 0px #1a1a1a;">
                                            EDIT ✏️
                                        </a>

                                        <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm fw-bold border-2 border-dark px-3 py-2 btn-zulfa-hover btn-hapus-zulfa" 
                                                    style="background-color: #1a1a1a; color: white; border-radius: 8px; box-shadow: 0px 3px 0px #ff4d4d;"
                                                    onclick="return confirm('Hapus kategori ini?')">
                                                HAPUS 🗑️
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="text-center py-5 fw-bold text-muted">BELUM ADA DATA 📂</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>