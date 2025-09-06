<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashirController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\inventoryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\messageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\staffController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminAuth;

;
use App\Models\Invoice;
use Illuminate\Support\Facades\Route;






    // Route::controller(CashirController::class)->group(function(){

    //     Route::get("cashir" , "cashir") ;
    //     Route::post("search" , "search") ;
    // });





// admin.php





 Route::middleware(AdminAuth::class)->group(function(){


 Route::get('/', function () {
    return view('dashboard.index');
 });

      Route::resource("product" , ProductController::class) ;
      Route::resource("staff" , staffController::class) ;
      Route::resource("job" , JobController::class) ;
      Route::resource("category" , CategoryController::class) ;
      Route::resource("inventory" , inventoryController::class) ;
      Route::resource("cashir" ,  CashirController::class) ;

        Route::controller(messageController::class)->group(function(){

        Route::get("message" , "view") ;

    });


    Route::controller(OrderController::class)->group(function(){

        Route::get("orders" , "view") ;
        Route::get("show_pro_cart/{id}" , "show_pro_cart") ;
    });

    }) ;


    Route::resource("customer" , customerController::class) ;



    Route::controller(AuthController::class)->group(function(){

        Route::get("login" , "login_form")->name('log') ;
        Route::post("login_check" , "login_check") ;
        Route::get("logout" , "logout") ;

    });




    Route::get('/cashir', [CashirController::class, 'cashir'])->name('cashir.view');
    Route::get('/cashir/search', [CashirController::class, 'search'])->name('cashir.search');









?>
