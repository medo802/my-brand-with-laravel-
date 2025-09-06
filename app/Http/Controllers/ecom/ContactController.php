<?php

namespace App\Http\Controllers\ecom;

use App\Http\Controllers\Controller;
use App\Models\message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contact(){

        return view("ecom.contact") ;
    }


    public function save_ms(Request $request){

        message::create([
            "name" => $request->name ,
            "email" => $request->email ,
            "subject" => $request->subject ,
             "message" => $request->message
        ]) ;


        echo "sending" ;
    }

}
