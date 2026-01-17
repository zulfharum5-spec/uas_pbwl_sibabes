<?php

namespace App\Http\Controllers;

use App\Models\Penyumbang;
use Illuminate\Http\Request;

class PenyumbangController extends Controller
{
    public function index()
    {
        $penyumbangs = Penyumbang::latest()->get();
        return view('penyumbang.index', compact('penyumbangs'));
    }

    public function create()
    {
        return view('penyumbang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penyumbang' => 'required',
            'kontak' => 'required',
            'alamat' => 'required'
        ]);

        Penyumbang::create($request->all());

        return redirect()->route('penyumbang.index')->with('success', 'Penyumbang baru berhasil dicatat!');
    }

    public function destroy(Penyumbang $penyumbang)
    {
        $penyumbang->delete();
        return redirect()->route('penyumbang.index')->with('success', 'Data penyumbang berhasil dihapus!');
    }

    public function edit(Penyumbang $penyumbang)
    {
        return view('penyumbang.edit', compact('penyumbang'));
    }

    public function update(Request $request, Penyumbang $penyumbang)
    {
        $request->validate([
            'nama_penyumbang' => 'required',
            'kontak' => 'required',
            'alamat' => 'required'
        ]);

        $penyumbang->update($request->all());

        return redirect()->route('penyumbang.index')->with('success', 'Data penyumbang berhasil diperbarui!');
    }
 }