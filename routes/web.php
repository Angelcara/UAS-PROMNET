<?php

use Illuminate\Support\Facades\Route;

//import product controller
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\ShoppController;
use App\Http\Controllers\AuthController;
use App\Models\Product; 


Route::get('/', function () {
    return redirect()->route('user');
});

//user
Route::get('/user', function () {
    $products = \App\Models\Product::all(); 
    return view('user.appuser', compact('products'));
})->name('user');


Route::get('/profile', [ProfileController::class, 'edit'
])->middleware('is_user');

Route::get('/home', [ProfileController::class, 'index'
])->name('home');

Route::get('logout', [AuthController::class, 'logout'])->name('logout');



//route ke dashboard admin
Route::get('/dashboard_user', [ProductController::class, 'index'
])->name('dashboard_user');


//route ke dashboard admin
Route::get('/dashboard', [ProductController::class, 'index'
])->name('dashboard');
Route::get('/back', function () {
    return view('layouts.app');
})->name('back');


//route product
Route::resource('/products', ProductController::class);


// KATEGORI CRUD 
Route::resource('/kategoris', KategoriController::class);

// route kategori - admin
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');

// route kategori - user
Route::get('/cat', [KategoriController::class, 'index'])->name('cat');


//route ke keranjang
Route::get('/ping', function () {
    return view('user.keranjang', compact('products'));
})->name('ping');
Route::get('/sop', [ShoppController::class, 'index'])->name('sop');
Route::delete('/sop/{id}', [ShoppController::class, 'destroy'])->name('Shopp.destroy');
Route::post('/buy/{id}', [KategoriController::class, 'buy'])->name('buy.item');


//route ke add data
Route::get('/add', [ProductController::class, 'create'
])->name('add');
Route::get('/ad', [KategoriController::class, 'create'
])->name('ad');




Route::post('/products', [ProductController::class, 'store'
])->name('products.store');


//login
Route::get('login', [AuthController::class, 'login'
])->name('login');
Route::post('login', [AuthController::class, 'loginProcess'
])->name('loginProcess');


//logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/use', function () {
    return view('user.layoutuser');
})->name('use.layoutuser');



