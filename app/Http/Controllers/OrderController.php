<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Customer;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function view(){

        $carts =  Cart::with(['product' , 'customer'])->get() ;



        return view("dashboard.orders.view" , compact('carts')) ;
    }




    public function show_pro_cart($id){

         $products =  Cart::with(['product' , 'customer'])->where('customer_id', $id)->get() ;

       $customer = Customer::findOrFail($id) ;

     return view('dashboard.orders.details_order' , compact('products' , 'customer')) ;


    }

}
