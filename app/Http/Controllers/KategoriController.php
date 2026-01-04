<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Product;
use App\Models\kategori; 
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    
    public function index() : View
    {
        $kategoris = kategori::with('products')->latest()->paginate(10);
        return view('layouts.kategori', compact('kategoris'));
    }
    
    public function create() : View
    {
        return view('komponen.tambah_kategori');
    }

    public function store(Request $request) : RedirectResponse
    {
        $request->validate([
                'kategori'  => 'required', 
            ]);

            kategori::create([
                'kategori'        => $request->kategori,
            ]);


        // Redirect kembali ke dashboard
        return redirect()->route('kategori')->with(['success' => 'Data Berhasil Disimpan']);
    }

public function destroy($id): RedirectResponse
{
    $kategori = kategori::findOrFail($id);
    $kategori->delete();

    return redirect()->route('kategori')->with(['success' => 'Data Berhasil Dihapus!']);
}


}


