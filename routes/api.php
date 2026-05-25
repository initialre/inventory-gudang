<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Barang;
use App\Http\Resources\BarangResource;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/barang/search', function (Request $request) {
    $query = $request->get('q', '');
    $barangs = Barang::where('name', 'like', "%{$query}%")
        ->orWhere('barcode', 'like', "%{$query}%")
        ->with('supplier')
        ->limit(10)
        ->get();
    return BarangResource::collection($barangs);
});

