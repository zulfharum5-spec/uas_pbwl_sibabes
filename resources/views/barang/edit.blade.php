<x-app-layout>
    <x-slot name="header">📝 EDIT DATA BARANG</x-slot>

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
        }
        .btn-update:hover { background-color: #81d8f7 !important; color: #1a1a1a !important; }
        .btn-batal:hover { background-color: #ff4d4d !important; color: white !important; }

        label { font-family: 'Bungee', sans-serif; font-size: 0.75rem; }
        .form-control, .form-select { border: 3px solid #1a1a1a !important; border-radius: 12px !important; padding: 15px !important; font-weight: bold; }
        
        .status-locked {
            background-color: #f4ff5e;
            border: 3px solid #1a1a1a;
            border-radius: 12px;
            padding: 13px;
            font-family: 'Bungee', sans-serif;
            text-align: center;
            box-shadow: 4px 4px 0px #1a1a1a;
            color: #1a1a1a;
        }
    </style>

    <div class="row justify-content-center py-4">
        <div class="col-md-8">
            <div class="card p-4 bg-white" style="border: 4px solid #1a1a1a; border-radius: 15px; box-shadow: 8px 8px 0px #1a1a1a;">
                <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="fw-bold mb-2">NAMA BARANG 🏷️</label>
                        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" class="form-control text-uppercase" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold mb-2">KATEGORI 📦</label>
                            <select name="kategori_id" class="form-select" required>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}" {{ $barang->kategori_id == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold mb-2">PENYUMBANG 👤</label>
                            <select name="penyumbang_id" class="form-select" required>
                                @foreach($penyumbangs as $p)
                                    <option value="{{ $p->id }}" {{ $barang->penyumbang_id == $p->id ? 'selected' : '' }}>{{ $p->nama_penyumbang }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold mb-2">KONDISI BARANG 🛠️</label>
                            <select name="kondisi" class="form-select" required>
                                {{-- Pilihan disamakan dengan halaman Create agar rapi --}}
                                <option value="BARU" {{ $barang->kondisi == 'BARU' ? 'selected' : '' }}>BARU ✨</option>
                                <option value="BAGUS" {{ $barang->kondisi == 'BAGUS' ? 'selected' : '' }}>BAGUS 👍</option>
                                <option value="RUSAK RINGAN" {{ $barang->kondisi == 'RUSAK RINGAN' ? 'selected' : '' }}>RUSAK RINGAN ⚠️</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold mb-2">STATUS 🚩</label>
                            {{-- Dibuat kotak tampilan saja agar tidak bisa diubah sembarangan di sini --}}
                            <div class="status-locked">
                                {{ strtoupper($barang->status) }}
                            </div>
                            <input type="hidden" name="status" value="{{ $barang->status }}">
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-neo btn-update flex-grow-1" style="background-color: #1a1a1a; color: white;">
                            💾 SIMPAN PERUBAHAN
                        </button>
                        <a href="{{ route('barang.index') }}" class="btn btn-neo btn-batal" style="background-color: #ff4d4d; color: white;">
                            BATAL
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>