<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    public function index()
    {
        return view('stockin.index',[
            'products'=>Product::all(),
            'stockins'=>StockIn::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        StockIn::create([
            'product_id'=>$request->product_id,
            'qty'=>$request->qty
        ]);

        $product = Product::find($request->product_id);

        $product->increment('stock',$request->qty);

        return redirect('/stockin');
    }
}