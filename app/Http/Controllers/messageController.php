<?php

namespace App\Http\Controllers;

use App\Models\message;


class messageController extends Controller
{
      public function view(){

        $messages = message::all();
        return view('dashboard.messages' , compact('messages')) ;
      }
}
