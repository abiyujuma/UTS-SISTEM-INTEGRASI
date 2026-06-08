<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockIn;
use App\Models\StockOut;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index',[
            'products'=>Product::count(),
            'categories'=>Category::count(),
            'stockins'=>StockIn::sum('qty'),
            'stockouts'=>StockOut::sum('qty')
        ]);
    }
}