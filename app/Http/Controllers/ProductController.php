<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Session\Store;

class ProductController extends Controller
{
    public function store(StoreProductRequest $request){
        Product::create($request->validated());
        return redirect()->back();

    }
    public function destroy($id){
        $product=\App\Models\Product::findOrFail($id);
        $product->delete(); 
        return redirect()->back();
    }
    public function edit($id){
    $product=\App\Models\Product::findOrFail($id);
    $categories=\App\Models\Category::all();
    return view('urun-duzenle',compact('product','categories'));
}
public function update(\Illuminate\Http\Request $request,$id)
{
    $product=\App\Models\Product::findOrFail($id);
    $product->update([
        'category_id'=>$request->category_id,
        'ad'=>$request->ad, 
        'fiyat'=>$request->fiyat,
        'stok'=>$request->stok
    ]);
    return redirect('/');
}
}

