<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportController;

Route::get('/', [DashboardController::class,'index']);

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);

Route::get('/stock-in',[StockInController::class,'index']);
Route::post('/stock-in',[StockInController::class,'store']);

Route::get('/stock-out',[StockOutController::class,'index']);
Route::post('/stock-out',[StockOutController::class,'store']);

Route::get('/reports',[ReportController::class,'index']);