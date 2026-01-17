<x-app-layout>
    <x-slot name="header">✏️ EDIT KATEGORI: {{ $kategori->nama_kategori }}</x-slot>

    <style>
        .btn-zulfa-hover {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
            font-family: 'Bungee', sans-serif;
        }
        
        .btn-zulfa-hover:hover {
            background-color: #f4ff5e !important; 
            color: #1a1a1a !important;
            box-shadow: 0px 6px 0px #1a1a1a !important;
            transform: translateY(-5px);
        }
    </style>

    <div class="d-flex justify-content-center mt-5">
        <div style="width: 100%; max-width: 500px;">
            <div class="card p-4 border-4 border-dark" 
                 style="background-color: #81d8f7; border-radius: 25px; box-shadow: 10px 10px 0px #1a1a1a;">
                
                <div class="text-center mb-4">
                    <span style="font-size: 3rem;">📝</span>
                    <h4 class="fw-800 mt-2" style="font-family: 'Bungee';">UBAH NAMA</h4>
                </div>

                <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="fw-800 small mb-2 text-uppercase">NAMA KATEGORI BARU</label>
                        <input type="text" name="nama_kategori" 
                               class="form-control border-4 border-dark p-3 fw-bold" 
                               style="border-radius: 15px;" 
                               value="{{ $kategori->nama_kategori }}" required>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <a href="{{ route('kategori.index') }}" 
                           class="btn btn-zulfa-hover fw-bold py-3 border-3 border-dark w-50" 
                           style="background-color: white; color: #1a1a1a; border-radius: 15px; box-shadow: 0px 5px 0px #1a1a1a;">
                            BATAL ❌
                        </a>
                        
                        <button type="submit" 
                                class="btn btn-zulfa-hover fw-bold py-3 border-3 border-dark w-50" 
                                style="background-color: #1a1a1a; color: white; border-radius: 15px; box-shadow: 0px 5px 0px #f4ff5e;">
                            UPDATE ✨
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>