<?php

use App\Http\Controllers\Backend\AdminPagesController;
use App\Http\Controllers\Frontend\PagesController;
use Illuminate\Support\Facades\Route;





Route::get('/', [PagesController::class, 'index'])->name('home.index');
Route::get('/contact', [PagesController::class, 'contact'])->name('contact.index');
Route::get('/products', [PagesController::class, 'products'])->name('products.index');


Route::group(['prefix' => 'admin'], function(){
    Route::get('/', [AdminPagesController::class, 'index'])->name('admin.index');
});
