<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;


/*
|--------------------------------------------------------------------------
| API WILAYAH INDONESIA
|--------------------------------------------------------------------------
*/

// Menampilkan seluruh provinsi Indonesia
Route::get(
    '/wilayah/provinces',
    [RegionController::class, 'provinces']
);

// Menampilkan kabupaten/kota berdasarkan kode provinsi
Route::get(
    '/wilayah/regencies/{provinceCode}',
    [RegionController::class, 'regencies']
)->where('provinceCode', '[0-9]{2}');


/*
|--------------------------------------------------------------------------
| API PESANAN
|--------------------------------------------------------------------------
*/

// Menyimpan pesanan baru
Route::post(
    '/orders',
    [OrderController::class, 'store']
);


/*
|--------------------------------------------------------------------------
| REST API PRODUK
|--------------------------------------------------------------------------
*/

// GET    /api/products
// POST   /api/products
// GET    /api/products/{product}
// PUT    /api/products/{product}
// PATCH  /api/products/{product}
// DELETE /api/products/{product}

Route::apiResource(
    'products',
    ProductController::class
);


/*
|--------------------------------------------------------------------------
| ENDPOINT PEMERIKSAAN API
|--------------------------------------------------------------------------
*/

Route::get('/health', function () {

    return response()->json([
        'success' => true,
        'message' => 'API Latihan Mandiri berjalan dengan baik.',
        'status' => 'OK'
    ]);

});
