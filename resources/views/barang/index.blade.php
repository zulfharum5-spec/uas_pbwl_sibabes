<x-app-layout>
    <x-slot name="header">📦 GUDANG INVENTARIS SIBABES</x-slot>

    <style>
        .btn-zulfa-hover {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
            font-family: 'Bungee', sans-serif;
            color: #1a1a1a; 
        }
        
        .btn-zulfa-hover:hover {
            box-shadow: 0px 5px 0px #1a1a1a !important;
            transform: translateY(-5px) rotate(-1deg);
        }

        .btn-hitam-zulfa { color: #ffffff !important; }
        .btn-hitam-zulfa:hover { color: #ffffff !important; filter: brightness(1.5); }

        .barang-card {
            background: #ffffff;
            border: 4px solid #1a1a1a;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 8px 8px 0px #1a1a1a;
            height: 100%;
        }
        .barang-card:hover {
            transform: translate(-5px, -5px);
            box-shadow: 15px 15px 0px #1a1a1a;
        }

        .card-tag-top {
            background: #f4ff5e;
            border-bottom: 4px solid #1a1a1a;
            padding: 10px;
            font-family: 'Bungee';
            font-size: 0.75rem;
            text-align: center;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border: 3px solid #1a1a1a;
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 900;
            text-transform: uppercase;
            box-shadow: 2px 2px 0px #1a1a1a;
        }

        .bg-tersedia { background-color: #f4ff5e !important; }
        .bg-habis { background-color: #ff4d4d !important; color: white !important; }
        
        .riwayat-card {
            opacity: 0.8;
            border-style: dashed !important;
        }
    </style>

    <div class="mb-5 d-flex justify-content-between align-items-center">
        <div class="p-3 border-4 border-dark" 
             style="background-color: #ff90e8; border-radius: 15px; box-shadow: 6px 6px 0px #1a1a1a;">
            <h5 class="m-0 fw-800" style="font-family: 'Bungee'; color: #1a1a1a;">
                🚀 STOCK AKTIF: {{ $barangs->where('status', 'Tersedia')->count() }} ITEM
            </h5>
        </div>

        <a href="{{ route('barang.create') }}" class="btn btn-zulfa-hover btn-hitam-zulfa py-3 px-4 border-3 border-dark" 
           style="background-color: #1a1a1a; border-radius: 15px; box-shadow: 0px 6px 0px #81d8f7;">
            + BARANG BARU 📦
        </a>
    </div>

    <h4 class="mb-4" style="font-family: 'Bungee';">🛒 DAFTAR BARANG AKTIF</h4>
    <div class="row g-4 mb-5">
        @forelse($barangs->where('status', 'Tersedia') as $barang)
            <div class="col-md-6 col-xl-4">
                <div class="barang-card d-flex flex-column">
                    <div class="card-tag-top">
                        {{ $barang->kategori->nama_kategori ?? 'UMUM' }}
                    </div>

                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="fw-800 text-uppercase" style="font-family: 'Bungee'; line-height: 1.2;">
                                {{ $barang->nama_barang }}
                            </h5>
                            <span class="status-badge bg-tersedia">TERSEDIA</span>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="me-2">👤</span>
                                <span class="small fw-bold text-muted">DARI: {{ $barang->penyumbang->nama_penyumbang ?? 'ANONIM' }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="me-2">🛠️</span>
                                <span class="small fw-bold text-muted text-uppercase">KONDISI: {{ $barang->kondisi }}</span>
                            </div>
                        </div>

                        <div class="mt-auto border-top border-2 border-dark">
                            <div class="d-flex gap-1 p-1"> 
                                <a href="{{ route('barang.edit', $barang->id) }}" 
                                   class="btn btn-zulfa-hover border-2 border-dark fw-bold flex-fill py-2" 
                                   style="background-color: white; font-size: 0.65rem;">EDIT ✏️</a>
                                
                                <button type="button" class="btn btn-zulfa-hover border-2 border-dark fw-bold flex-fill py-2" 
                                        style="background-color: #ff914d; font-size: 0.65rem;"
                                        data-bs-toggle="modal" data-bs-target="#modalOut{{ $barang->id }}">
                                    CHECKOUT 🚀
                                </button>

                                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="flex-fill m-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-zulfa-hover btn-hitam-zulfa border-2 border-dark fw-bold w-100 py-2" 
                                            style="background-color: #1a1a1a; font-size: 0.65rem;" 
                                            onclick="return confirm('Hapus?')">HAPUS 🗑️</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalOut{{ $barang->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-4 border-dark" style="border-radius: 20px; box-shadow: 10px 10px 0px #1a1a1a;">
                        <div class="modal-header bg-warning border-bottom border-3 border-dark">
                            <h5 class="modal-title fw-bold" style="font-family: 'Bungee';">SIAPA YANG AMBIL? 🤔</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('barang.checkout', $barang->id) }}" method="POST">
                            @csrf
                            <div class="modal-body p-4">
                                <label class="fw-bold mb-2">PILIH NAMA MEMBER:</label>
                                <select name="penyumbang_id" class="form-select border-3 border-dark p-3" style="border-radius: 12px;" required>
                                    <option value="">-- Pilih Nama --</option>
                                    @foreach(\App\Models\Penyumbang::all() as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_penyumbang }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" class="btn btn-zulfa-hover w-100 py-3 border-3 border-dark" style="background-color: #ff914d; border-radius: 12px;">KONFIRMASI</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center fw-bold">Gudang kosong melompong... 🏜️</p>
        @endforelse
    </div>

    <hr class="border-4 border-dark my-5">

    <h4 class="mb-4" style="font-family: 'Bungee'; color: #ff4d4d;">⌛ RIWAYAT BARANG KELUAR</h4>
    <div class="row g-4">
        @foreach($barangs->where('status', 'Habis') as $habis)
            <div class="col-md-4">
                <div class="barang-card riwayat-card p-3">
                    <h6 class="fw-800 text-uppercase mb-1" style="font-family: 'Bungee'; text-decoration: line-through;">{{ $habis->nama_barang }}</h6>
                    <small class="d-block fw-bold text-dark">DIAMBIL OLEH: <span class="text-primary">{{ $habis->penyumbang->nama_penyumbang ?? '??' }}</span></small>
                    <small class="d-block mb-3 fw-bold text-danger">TANGGAL: {{ $habis->updated_at->format('d/m/Y') }}</small>
                    
                    <form action="{{ route('barang.restore', $habis->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-zulfa-hover w-100 border-2 border-dark fw-bold" 
                                style="background-color: #81d8f7; font-size: 0.7rem;"
                                onclick="return confirm('Batalkan checkout?')">
                            🔄 BATALKAN CHECKOUT
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>