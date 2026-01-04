<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Product;
use App\Models\kategori; 
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    
    public function index(Request $request) : View
    {
        $search = $request->keyword;

    $products = Product::with('kategori')
        ->when($search, function($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                         ->orWhereHas('kategori', function($q) use ($search) {
                             $q->where('kategori', 'like', "%{$search}%"); 
                         });
        })
        ->latest()
        ->paginate(10);

    return view('layouts.app', compact('products'));

    }
    
    public function create() : View
    {
        $kategoris = kategori::all();
        return view('komponen.tambah', compact('kategoris'));
    }

    public function store(Request $request) : RedirectResponse
    {
        $request->validate([
                'image'      => 'required|image|mimes:jpeg,jpg,png|max:2048',
                'title'        => 'required',
                'description'   => 'required',
                'price'       => 'required|numeric',
                'stock'        => 'required|numeric',
                'kategori_id' => 'required' 
            ]);

            $image = $request->file('image');
            $image->storeAs('public/products', $image->hashName());

            Product::create([
                'image'      => $image->hashName(),
                'title'        => $request->title,
                'description'   => $request->description,
                'price'       => $request->price,
                'stock'        => $request->stock,
                'kategori_id' => $request->kategori_id, 
                'kode_produk' => 'ALB-' . time()
            ]);


        // Redirect kembali ke dashboard
        return redirect()->route('dashboard')->with(['success' => 'Data Berhasil Disimpan']);
    }

public function destroy($id): RedirectResponse
{
    $product = Product::findOrFail($id);
    
    \Storage::delete('public/products/' . $product->image);
    $product->delete();

    return redirect()->route('dashboard')->with(['success' => 'Data Berhasil Dihapus!']);
}

public function edit(string $id): View
{
    
    $products = Product::findOrFail($id);
    $kategoris = kategori::all();
    return view('komponen.edit', compact('products', 'kategoris'));
}
   
public function update(Request $request, $id): RedirectResponse
{
    $request->validate([
        'image'       => 'image|mimes:jpeg,jpg,png|max:2048',
        'title'       => 'required',
        'description' => 'required',
        'price'       => 'required|numeric',
        'stock'       => 'required|numeric',
        'kategori_id' => 'required'
    ]);

    $products = Product::findOrFail($id);

    $data = [
        'title'       => $request->title,
        'description' => $request->description,
        'price'       => $request->price,
        'stock'       => $request->stock,
        'kategori_id' => $request->kategori_id, // WAJIB ADA supaya kategori bisa diubah
    ];

    if ($request->hasFile('image')) {
        // delete gambar lama
        Storage::delete('public/products/'.$products->image);
        // Up gambar baru
        $image = $request->file('image');
        $image->storeAs('public/products', $image->hashName());
        $data['image'] = $image->hashName();

    
    }
        $products->update($data);

    return redirect()->route('dashboard')->with(['success' => 'Data Berhasil Diubah!']);
}


}
