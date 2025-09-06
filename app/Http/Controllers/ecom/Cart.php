<?php

namespace App\Http\Controllers\ecom;

use App\Http\Controllers\Controller;
use App\Models\Cart as ModelsCart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Cart extends Controller
{
    public function addToCart(Request $request)
    {
        $customerId = Auth::id(); // نفترض إن اليوزر عامل لوجين

        $cartItem = ModelsCart::where('customer_id', $customerId)
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            ModelsCart::create([
                'customer_id' => $customerId,
                'product_id' => $request->product_id,
                'quantity' => 1,
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function viewCart()
    {
         $products = Product::all() ;
          $cartItems = ModelsCart::with('product')
            ->where('customer_id', Auth::id())
            ->get();

            $num  = $cartItems->count() ;

        return view('ecom.cart', compact('cartItems' , 'num' , 'products'));
    }



    public function increment($id){


        $product = ModelsCart::findOrFail($id) ;
        $quntity = $product->quantity ;

        ModelsCart::where('id', $id)->update([

            'quantity' => ++$quntity,

        ]) ;

        return to_route('cart.view') ;

    }



     public function decrement($id){

         $product = ModelsCart::findOrFail($id) ;
        $quntity = $product->quantity ;

        if($quntity >= 1){

                ModelsCart::where('id', $id)->update([

            'quantity' => --$quntity,

        ]) ;

        }else{

            ModelsCart::where("id" , $id)->delete() ;
            return to_route('cart.view') ;

        }



        return to_route('cart.view') ;

    }



    public function delete($id){

          ModelsCart::where("id" , $id)->delete() ;
            return to_route('cart.view') ;

    }
}
