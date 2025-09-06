<?php

namespace App\Http\Controllers\ecom;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class productsController extends Controller
{

    public function view(){
       $products =  Product::all() ;
        $categories = Category::all() ;
        return view('ecom.products' , compact('products' , 'categories')) ;
    }


    public function detalis($id){
         $product = Product::findOrFail($id) ;
         $id = $id ;
         return view('ecom.product' , compact('product' , 'id')) ;
    }


    public function filter_cat($cat){

       $products =  Product::where('category' , $cat)->get() ;
        $categories = Category::all() ;


       return view('ecom.products' , compact('products' , 'categories')) ;

    }
}
