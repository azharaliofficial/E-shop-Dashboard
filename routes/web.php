<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerDetailController;
use App\Http\Controllers\EditController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Store_Product_controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\updateController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\OrderCustomerController;
use App\Http\Controllers\RecOrderController;


Route::get('/', function () {
    return redirect()->route('login');
});
Route::post('register', [RegisterController::class, 'store']);
Route::post('login', [LoginController::class, 'login'])->middleware('throttle:5,1');
Route::view('register', 'registerpage')->name('register');
Route::get('/login', function () {
    return view('loginpage');
})->name('login');



Route::middleware('auth')->group(function () {

    // Route::prefix('home')->group(function () {
    //     Route::view('home.homepage');
    //     Route::get([HomeController::class, 'showproducts']);
    // });
    Route::view('home', 'home.homepage');
    Route::get('home', [HomeController::class, 'showproducts']);

    // Route::prefix('product')->group(function () {
    //     Route::view('home.productpage');
    //     Route::get([ProductController::class, 'show']);
    // });
    Route::view('product', 'home.productpage');
    Route::get('product', [ProductController::class, 'show']);

    // Route::prefix('order')->group(function () {
    //     Route::get('/{id}/page', [OrderCustomerController::class, 'show']);
    //     Route::post('/store', [CustomerDetailController::class, 'store'])->name('order.store');
    // });
    Route::get('order/{id}/page', [OrderCustomerController::class, 'show']);
    Route::post('order/store', [CustomerDetailController::class, 'store'])->name('order.store');

    Route::view('about', 'home.aboutpage');
    Route::view('contact', 'home.contactpage');
    Route::view('navbar', 'components.nav-bar');
    Route::view('footer', 'components.footer');
});

Route::middleware(['auth', 'admin'])->group(function () {
    // Route::prefix('admin')->group(function () {
    //     Route::view('admin.admindashboard');
    //     Route::get([AdminController::class, 'show']);
    // });
    Route::view('admin', 'admin.admindashboard');
    Route::get('admin', [AdminController::class, 'show']);

    // Route::prefix('admin/orders')->group(function () {
    //     Route::controller(RecOrderController::class)->group(function () {
    //         Route::get('show')->name('orders.index');
    //         Route::post('/update/{id}', 'updateStatus')->name('orders.update');
    //         Route::delete('/delete/{id}',  'destroy')->name('orders.destroy');
    //     });
    // });
    Route::get('/admin/orders', [RecOrderController::class, 'show'])->name('orders.index');
    Route::post('/admin/orders/update/{id}', [RecOrderController::class, 'updateStatus'])->name('orders.update');
    Route::delete('/admin/orders/delete/{id}', [RecOrderController::class, 'destroy'])->name('orders.destroy');

    // Route::prefix('setting')->group(function () {
    //     Route::controller(SettingController::class)->group(function () {
    //         Route::get('edit')->name('admin.setting');
    //         Route::put('/profile', 'updateProfile')->name('admin.profile.update');
    //         Route::put('/password',  'updatePassword')->name('admin.password.update');
    //     });
    // });
    Route::get('/setting', [SettingController::class, 'edit'])->name('admin.setting');
    Route::put('/setting/profile', [SettingController::class, 'updateProfile'])->name('admin.profile.update');
    Route::put('/setting/password', [SettingController::class, 'updatePassword'])->name('admin.password.update');

    // Route::prefix('addproduct')->group(function () {
    //     Route::view('admin.addproducts');
    //     Route::post([Store_Product_controller::class, 'addproduct']);
    // });
    Route::view('addproduct', 'admin.addproducts');
    Route::post('addproduct', [Store_Product_controller::class, 'addproduct']);

    // Route::prefix('inventory')->group(function () {
    //     Route::controller(InventoryController::class)->group(function () {
    //         Route::get('inventory');
    //         Route::get('/trash', 'trash')->name('inventory.trash');
    //         Route::delete('/{id}/soft-delete', 'softDelete')->name('inventory.softDelete');
    //         Route::post('/{id}/restore',  'restore')->name('inventory.restore');
    //         Route::delete('/{id}/force-delete',  'forceDelete')->name('inventory.forceDelete');
    //     });
    // });
    Route::get('inventory', [InventoryController::class, 'inventory']);
    Route::get('inventory/trash', [InventoryController::class, 'trash'])->name('inventory.trash');
    Route::delete('inventory/{id}/soft-delete', [InventoryController::class, 'softDelete'])->name('inventory.softDelete');
    Route::post('inventory/{id}/restore', [InventoryController::class, 'restore'])->name('inventory.restore');
    Route::delete('inventory/{id}/force-delete', [InventoryController::class, 'forceDelete'])->name('inventory.forceDelete');

    // Route::prefix('inventory')->group(function () {
    //     Route::get('/{id}/edit', [EditController::class, 'edit']);
    //     Route::put('/{id}/update', [updateController::class, 'update'])->name('update');
    //     Route::get('/search', [SearchController::class, 'index']);
    // });
    Route::get('inventory/{id}/edit', [EditController::class, 'edit']);
    Route::put('inventory/{id}/update', [updateController::class, 'update'])->name('update');
    Route::get('/inventory/search', [SearchController::class, 'index']);
});
Route::view('check', 'check');



Route::get('logout', [LogoutController::class, 'logout'])->name('logout');
