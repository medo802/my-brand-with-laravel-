<?php

namespace App\Http\Controllers\ecom;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ecomAuth extends Controller
{

   public function login_form(){

      return view('ecom.Auth.login') ;

   }


   public function login_check(Request $request){


     $request->validate([
        "email" => "required|string" ,
        "password" => "required|string" ,
     ]);


     if(Auth::guard('web')->attempt($request->except("_token"))){

         return to_route('main') ;
    }else{

        return view("ecom.Auth.login") ;
     }

   }



   public function register(){

    return view("ecom.Auth.register") ;
   }


   public function logout(){

    Auth::guard('web')->logout() ;
    
    return view("ecom.Auth.login") ;

   }



}
