<x-app-layout>
    <x-slot name="header">
        ✨ RINGKASAN DATA SIBABES
    </x-slot>

    <style>
        .btn-neo {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
            font-family: 'Bungee', sans-serif;
            border: 3px solid #1a1a1a !important;
            border-radius: 12px !important;
            background-color: #1a1a1a;
            color: white;
            box-shadow: 4px 4px 0px #81d8f7;
        }
        
        .btn-neo:hover {
            transform: translateY(-3px) rotate(-1deg);
            background-color: #81d8f7 !important;
            color: #1a1a1a !important;
            box-shadow: 0px 0px 0px #1a1a1a !important;
        }

        .table-hover tbody tr:hover {
            background-color: #fff9e6;
        }

        .badge-status {
            font-weight: bold;
            border: 2px solid #000;
            border-radius: 8px;
            box-shadow: 2px 2px 0px #000;
            font-size: 0.75rem;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .icon-samar {
            position: absolute;
            right: -5px;
            bottom: -10px;
            font-size: 4.5rem; 
            opacity: 0.2;     
            transform: rotate(-15deg);
            pointer-events: none;
        }

        .card-relative {
            position: relative;
            overflow: hidden; 
        }
    </style>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card p-4 h-100 bg-white card-relative" style="border: 4px solid #1a1a1a; border-radius: 20px; box-shadow: 6px 6px 0px #ff90e8;">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index: 2;">
                        <h6 class="fw-bold text-muted mb-2" style="font-size: 0.75rem; letter-spacing: 1px;">TOTAL PENYUMBANG</h6>
                        <h2 class="fw-800 m-0" style="font-family: 'Bungee'; color: #1a1a1a;">{{ $totalPenyumbang }}</h2>
                    </div>
                    <span class="icon-samar">🤝</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 h-100 bg-white card-relative" style="border: 4px solid #1a1a1a; border-radius: 20px; box-shadow: 6px 6px 0px #81d8f7;">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index: 2;">
                        <h6 class="fw-bold text-muted mb-2" style="font-size: 0.75rem; letter-spacing: 1px;">KATEGORI AKTIF</h6>
                        <h2 class="fw-800 m-0" style="font-family: 'Bungee'; color: #1a1a1a;">{{ $totalKategori }}</h2>
                    </div>
                    <span class="icon-samar">📂</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 h-100 bg-white card-relative" style="border: 4px solid #1a1a1a; border-radius: 20px; box-shadow: 6px 6px 0px #f4ff5e;">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index: 2;">
                        <h6 class="fw-bold text-muted mb-2" style="font-size: 0.75rem; letter-spacing: 1px;">TOTAL BARANG AKTIF</h6>
                        <h2 class="fw-800 m-0" style="font-family: 'Bungee'; color: #1a1a1a;">{{ $totalBarang }}</h2>
                    </div>
                    <span class="icon-samar">📦</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-white border-4 border-dark" style="border-radius: 20px; box-shadow: 8px 8px 0px #1a1a1a; overflow: hidden;">
        <div class="p-4 d-flex justify-content-between align-items-center border-bottom border-4 border-dark">
            <h5 class="fw-800 m-0" style="font-family: 'Bungee';">📦 LOG INVENTARIS TERBARU</h5>
            <a href="{{ route('barang.create') }}" class="btn btn-neo px-4 py-2" style="font-size: 0.8rem;">
                + TAMBAH DATA
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr style="font-family: 'Bungee'; font-size: 0.75rem; background-color: #f8f9fa;">
                        <th class="ps-4 py-3 border-bottom-0">NAMA BARANG</th>
                        <th class="py-3 border-bottom-0">KATEGORI</th>
                        <th class="py-3 border-bottom-0">STATUS KONDISI</th>
                        <th class="text-center py-3 pe-4 border-bottom-0">OPSI</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($listBarang as $item)
                        @if(strtoupper($item->status) == 'TERSEDIA')
                        <tr class="border-bottom">
                            <td class="ps-4 py-3">
                                <span class="fw-bold text-dark text-uppercase" style="font-size: 0.85rem;">{{ $item->nama_barang }}</span>
                            </td>
                            <td>
                                <span class="badge border border-dark text-dark px-3 py-2" style="background-color: #81d8f7; border-radius: 8px; box-shadow: 2px 2px 0px #000;">
                                    {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                            </td>
                            <td>
                                @php 
                                    $kondisi = strtoupper($item->kondisi); 
                                @endphp
                                
                                @if($kondisi == 'BAGUS' || $kondisi == 'BARU' || $kondisi == 'BAIK' || $kondisi == 'AMAN')
                                    <span class="badge badge-status px-3 py-2" style="background-color: #f4ff5e; color: #000;">
                                        ✅ {{ $kondisi }}
                                    </span>
                                @elseif($kondisi == 'RUSAK RINGAN')
                                    <span class="badge badge-status px-3 py-2" style="background-color: #ff90e8; color: #000;">
                                        ⚠️ {{ $kondisi }}
                                    </span>
                                @else
                                    <span class="badge badge-status px-3 py-2" style="background-color: #81d8f7; color: #000;">
                                        ℹ️ {{ $kondisi }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <a href="{{ route('barang.index') }}" class="btn btn-neo" style="font-size: 0.65rem; padding: 5px 15px;">
                                    CEK DETAIL ➔
                                </a>
                            </td>
                        </tr>
                        @endif
                    @empty
                        <tr><td colspan="4" class="text-center py-5 fw-bold text-muted">BELUM ADA DATA</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>