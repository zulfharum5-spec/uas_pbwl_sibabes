<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Penyumbang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with(['kategori', 'penyumbang'])->latest()->get();
        
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $penyumbangs = Penyumbang::all();
        return view('barang.create', compact('kategoris', 'penyumbangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori_id' => 'required',
            'kondisi' => 'required',
            'status' => 'required',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        $penyumbangs = Penyumbang::all();
        return view('barang.edit', compact('barang', 'kategoris', 'penyumbangs'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori_id' => 'required',
            'kondisi' => 'required',
            'status' => 'required',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }

    public function checkout(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        
        $barang->update([
            'status' => 'Habis',
            'penyumbang_id' => $request->penyumbang_id 
        ]);

        return redirect()->back()->with('success', 'Barang berhasil dikeluarkan! 🚀');
    }

    public function restore($id)
    {
        $barang = Barang::findOrFail($id);
        
        $barang->update([
            'status' => 'Tersedia'
        ]);

        return redirect()->route('barang.index')->with('success', 'Checkout dibatalkan! Barang kembali ke stok aktif. 🔄');
    }
}