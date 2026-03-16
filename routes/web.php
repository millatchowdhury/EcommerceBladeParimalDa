<?php

use App\Http\Controllers\Frontend\PagesController;
use Illuminate\Support\Facades\Route;





Route::get('/', [PagesController::class, 'index'])->name('home.index');
Route::get('/contact', [PagesController::class, 'contact'])->name('contact.index');
Route::get('/products', [PagesController::class, 'products'])->name('products.index');