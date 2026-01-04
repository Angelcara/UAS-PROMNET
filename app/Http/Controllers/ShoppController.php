<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Product;
use App\Models\kategori; 
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ShoppController extends Controller 
{
    public function index() : View
    {
        $products = Product::latest()->paginate(10); 
        return view('user.keranjang', compact('products'));
    }

    public function destroy($id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('sop')->with(['success' => 'Pesanan Berhasil Dihapus!']);
    }
}


