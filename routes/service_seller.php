<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceSeller\ServiceController as ServiceSellerController;

/*
|--------------------------------------------------------------------------
| Service Seller Routes
|--------------------------------------------------------------------------
|
| This file will contain routes related to the "service seller" features
| we are going to work on. Keep routes organized here and they will be
| automatically loaded by `routes/web.php` which requires this file.
|
*/

Route::group(['prefix' => 'service-seller', 'as' => 'service_seller.'], function () {
    // ServiceSeller index served by controller
    // legacy path: redirect to /services (new canonical URL)
    Route::get('/', function () {
        return redirect('/services');
    })->name('index');
});

// New canonical public URL matching /services
Route::get('/services', [ServiceSellerController::class, 'index'])->name('services.index');

// Legacy details path kept for backward compatibility -> redirect to first active service or index
Route::get('/services/details', [ServiceSellerController::class, 'details'])->name('services.details');

// Slugged service details
Route::get('/services/{slug}', [ServiceSellerController::class, 'show'])->name('services.show');
