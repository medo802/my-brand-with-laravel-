<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{


    public function login_form(){
        return view('dashboard.auth.login');
    }



    public function login_check(Request $request){

    //    return  $request  ;
        $request->validate([
            "email" => "required|string|min:2" ,
            "password" => "required|min:2" ,
        ]) ;


        if(Auth::guard('admins')->attempt($request->except("_token"))){
            return to_route('product.index') ;
        }else{
            return to_route('log') ;
        }
    }



    public function logout(){
        Auth::guard('admins')->logout() ;
        return to_route('log') ;
     }


}
