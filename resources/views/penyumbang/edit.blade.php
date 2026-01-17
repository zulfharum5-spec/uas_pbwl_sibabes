<x-app-layout>
    <x-slot name="header">
        ✏️ EDIT DATA PENYUMBANG
    </x-slot>

    <style>
        .btn-neo {
            transition: all 0.3s ease !important;
            font-family: 'Bungee', sans-serif;
            border: 3px solid #1a1a1a !important;
            border-radius: 12px !important;
            font-size: 0.8rem;
            padding: 12px 20px;
        }
        .btn-neo:hover {
            transform: translateY(-3px);
            box-shadow: 0px 5px 0px #1a1a1a !important;
        }
        label {
            font-family: 'Bungee', sans-serif;
            font-size: 0.75rem;
        }
    </style>

    <div class="row justify-content-center py-4">
        <div class="col-md-8">
            <div class="card p-4 bg-white shadow-sm" style="border: 4px solid #1a1a1a; border-radius: 15px; box-shadow: 8px 8px 0px #1a1a1a;">
                <form action="{{ route('penyumbang.update', $penyumbang->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="fw-bold mb-2">NAMA LENGKAP</label>
                        <input type="text" name="nama_penyumbang" class="form-control border-3 border-dark p-3" 
                               style="border-radius: 12px;" value="{{ $penyumbang->nama_penyumbang }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold mb-2">KONTAK / NO. HP</label>
                        <input type="text" name="kontak" class="form-control border-3 border-dark p-3" 
                               style="border-radius: 12px;" value="{{ $penyumbang->kontak }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold mb-2">ALAMAT</label>
                        <textarea name="alamat" class="form-control border-3 border-dark p-3" 
                                  style="border-radius: 12px;" rows="3" required>{{ $penyumbang->alamat }}</textarea>
                    </div>

                    <hr class="border-2 border-dark my-4">

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-neo flex-grow-1" style="background-color: #f4ff5e; color: #1a1a1a;">
                            💾 SIMPAN PERUBAHAN
                        </button>
                        <a href="{{ route('penyumbang.index') }}" class="btn btn-neo" style="background-color: #ffffff; color: #1a1a1a;">
                            BATAL
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>