<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Http\Request;

class StockOutController extends Controller
{
    public function index()
    {
        return view('stockout.index',[
            'products'=>Product::all(),
            'stockouts'=>StockOut::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        StockOut::create([
            'product_id'=>$request->product_id,
            'qty'=>$request->qty
        ]);

        $product = Product::find($request->product_id);

        $product->decrement('stock',$request->qty);

        return redirect('/stockout');
    }
}