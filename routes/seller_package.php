<?php

/*
|--------------------------------------------------------------------------
| Affiliate Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\SellerPackageController;
use App\Http\Controllers\Admin\SellerPackageController as AdminSellerPackageController;

//Admin
Route::group(['prefix' =>'admin', 'middleware' => ['auth', 'admin']], function(){
    // Use the admin controllers to render blades inside the admin layout
    Route::resource('seller_packages', AdminSellerPackageController::class);
    Route::controller(AdminSellerPackageController::class)->group(function () {
        Route::get('/seller_packages/edit/{id}', 'edit')->name('seller_packages.edit');
        Route::get('/seller_packages/destroy/{id}', 'destroy')->name('seller_packages.destroy');
        Route::post('/seller_packages/{id}/toggle-status', 'toggleStatus')->name('seller_packages.toggle_status');
    });

    // Seller Package Category management (admin)
    Route::resource('seller_package_categories', \App\Http\Controllers\Admin\SellerPackageCategoryController::class);
    Route::controller(\App\Http\Controllers\Admin\SellerPackageCategoryController::class)->group(function () {
        Route::get('/seller_package_categories/edit/{id}', 'edit')->name('seller_package_categories.edit');
        Route::get('/seller_package_categories/destroy/{id}', 'destroy')->name('seller_package_categories.destroy');
        Route::post('/seller_package_categories/{id}/toggle-status', 'toggleStatus')->name('seller_package_categories.toggle_status');
    });
});

//FrontEnd
Route::group(['middleware' => ['seller']], function(){
    Route::controller(SellerPackageController::class)->group(function () {
        Route::get('/seller/seller-packages', 'seller_packages_list')->name('seller.seller_packages_list');
        Route::get('/seller/packages-payment-list', 'packages_payment_list')->name('seller.packages_payment_list');
        Route::post('/seller_packages/purchase', 'purchase_package')->name('seller_packages.purchase');
    });
});

Route::get('/seller_packages/check_for_invalid', [SellerPackageController::class, 'unpublish_products'])->name('seller_packages.unpublish_products');
