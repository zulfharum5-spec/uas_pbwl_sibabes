<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Penyumbang;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $listBarang = Barang::where('status', 'Tersedia')
                            ->latest()
                            ->take(5) 
                            ->get();

        $totalPenyumbang = Penyumbang::count();

        $totalKategori = Kategori::count();

        $totalBarang = Barang::where('status', 'Tersedia')->count();

        return view('dashboard', compact(
            'listBarang', 
            'totalPenyumbang', 
            'totalKategori', 
            'totalBarang'
        ));
    }
}