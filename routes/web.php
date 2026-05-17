<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Category;

Route::get('/', function () {
    $categories = \App\Models\Category::all();
    $products = \App\Models\Product::with('category')->get();
    
    return view('urun-ekle', compact('categories', 'products')); 
});

Route::post('/urun-ekle', [ProductController::class, 'store']);
Route::delete('/urun-sil/{id}', [ProductController::class, 'destroy']);
Route::get('/urun-duzenle/{id}', [ProductController::class, 'edit']);
route::put('/urun-guncelle/{id}', [ProductController::class, 'update']);