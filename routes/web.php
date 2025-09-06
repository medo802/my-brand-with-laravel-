<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashirController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\ecom\Cart;
use App\Http\Controllers\ecom\ContactController ;
use App\Http\Controllers\ecom\ecomAuth;
use App\Http\Controllers\ecom\productsController;
use App\Http\Controllers\inventoryController;
use App\Http\Controllers\Invoice;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\staffController;
use App\Http\Middleware\AdminAuth;
use App\Models\Product;
use Illuminate\Support\Facades\Route;



Route::get("/" , function(){

    $products =  Product::all() ;
    return view("ecom.index" , compact('products')) ;
})->name('main') ;


Route::controller(productsController::class)->group(function(){

    Route::get("products" , 'view')->name('products') ;
    Route::get('/details/{id}' , 'detalis') ;
    Route::get('/filter_cat/{cat}' , 'filter_cat') ;

}) ;



Route::get("/about" , function(){

    return view('ecom.about') ;
});


Route::get("/contact" , function(){

    return view('ecom.contact') ;
});




Route::controller(ecomAuth::class)->group(function(){

    Route::get("/register" , "register") ;
    Route::get("login" , "login_form") ;
    Route::post("login_check" , "login_check") ;
    Route::get("/logout" , "logout") ;

}) ;



Route::post('/cart/add', [Cart::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [Cart::class, 'viewCart'])->name('cart.view');
Route::get('/increment/{id}', [Cart::class, 'increment']);
Route::get('/decrement/{id}', [Cart::class, 'decrement']);
Route::get('/delete_cart/{id}', [Cart::class, 'delete']);




Route::controller(ContactController::class)->group(function(){

    Route::get("contact" , "contact") ;
    Route::post("/save_ms" , "save_ms") ;
});
