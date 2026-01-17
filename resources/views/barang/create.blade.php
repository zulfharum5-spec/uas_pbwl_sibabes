<x-app-layout>
    <x-slot name="header">➕ TAMBAH BARANG BARU</x-slot>

    <style>
        .btn-neo {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
            font-family: 'Bungee', sans-serif;
            border: 3px solid #1a1a1a !important;
            border-radius: 12px !important;
            font-size: 0.8rem;
            padding: 12px 20px;
        }
        .btn-neo:hover {
            transform: translateY(-5px) rotate(-1deg);
            box-shadow: 0px 8px 0px #1a1a1a !important;
            color: #1a1a1a !important;
        }
        label {
            font-family: 'Bungee', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #81d8f7 !important;
            box-shadow: 0 0 0 0.25rem rgba(129, 216, 247, 0.25);
        }
        
        .status-box-locked {
            background-color: #f4ff5e; 
            border: 3px solid #1a1a1a;
            border-radius: 12px;
            padding: 15px;
            font-family: 'Bungee', sans-serif;
            text-align: center;
            color: #1a1a1a;
            box-shadow: 4px 4px 0px #1a1a1a;
        }
    </style>

    <div class="row justify-content-center py-4">
        <div class="col-md-8">
            <div class="card p-4 bg-white shadow-sm" style="border: 4px solid #1a1a1a; border-radius: 15px; box-shadow: 8px 8px 0px #1a1a1a;">
                <form action="{{ route('barang.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="fw-bold mb-2">NAMA BARANG 🏷️</label>
                        <input type="text" name="nama_barang" class="form-control border-3 border-dark p-3 text-uppercase fw-bold" 
                               style="border-radius: 12px;" placeholder="Masukkan Nama Barang..." required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold mb-2">KATEGORI 📦</label>
                            <select name="kategori_id" class="form-select border-3 border-dark p-3 fw-bold" style="border-radius: 12px;" required>
                                <option value="">PILIH KATEGORI...</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold mb-2">PENYUMBANG 👤</label>
                            <select name="penyumbang_id" class="form-select border-3 border-dark p-3 fw-bold" style="border-radius: 12px;" required>
                                <option value="">PILIH PENYUMBANG...</option>
                                @foreach($penyumbangs as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama_penyumbang }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold mb-2">KONDISI BARANG 🛠️</label>
                            <select name="kondisi" class="form-select border-3 border-dark p-3 fw-bold" style="border-radius: 12px;" required>
                                <option value="">PILIH KONDISI...</option>    
                                <option value="BARU">BARU ✨</option>
                                <option value="BAGUS">BAGUS 👍</option>
                                <option value="RUSAK RINGAN">RUSAK RINGAN ⚠️</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold mb-2">STATUS 🚩</label>
                            <div class="status-box-locked">
                                TERSEDIA
                            </div>
                            <input type="hidden" name="status" value="Tersedia">
                        </div>
                    </div>

                    <hr class="border-2 border-dark my-4">

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-neo flex-grow-1" 
                                style="background-color: #1a1a1a; color: white;">
                            💾 SIMPAN DATA BARANG
                        </button>
                        
                        <a href="{{ route('barang.index') }}" class="btn btn-neo" 
                           style="background-color: #ff4d4d; color: white;">
                            BATAL
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>