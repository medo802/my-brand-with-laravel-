<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all() ;
        return view("dashboard.products.view" , compact('products')) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $categories = Category::all() ;
        return view("dashboard.products.add" , compact('categories')) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
         $product = $request->except("_token") ;



           $new_name = null ;

           if($request->hasFile('product_image')){
             $new_name = uniqid() . '.' . $request->file('product_image')->getClientOriginalExtension();
              $request->file('product_image')->storeAs('images', $new_name, 'public');
           }



        Product::create([
            "product_name" => $request->product_name ,
            "product_description" => $request->product_description ,
            "product_price" => $request->product_price ,
            "product_sale" => $request->product_sale ,
            "category" => $request->category ,
            "brand" => $request->brand ,
            "stock_quantity" => $request ->stock_quantity ,
            "weight" => $request ->weight ,
             "product_image" => $new_name

            ]) ;



        return to_route("product.index") ;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
      $product = Product::where("id" , $id)->first() ;
      $categories = Category::all() ;
        return view("dashboard.products.edit" , compact('product' , 'categories')) ;
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $product = Product::findOrFail($id);

    if ($request->hasFile('product_image')) {
        // امسح الصورة القديمة لو موجودة
        if ($product->product_image && Storage::disk('public')->exists('images/'.$product->product_image)) {
            Storage::disk('public')->delete('images/'.$product->product_image);
        }

        // خزن الصورة الجديدة
        $new_name = uniqid().'.'.$request->file('product_image')->getClientOriginalExtension();
        $request->file('product_image')->storeAs('images', $new_name, 'public');

        // حدث باقي البيانات
        $data = $request->except('_token', '_method', 'product_image');
        $data['product_image'] = $new_name;

        $product->update($data);
    } else {
        $product->update($request->except('_token', '_method', 'product_image'));
    }

    return to_route("product.index")->with("success", "Product updated successfully");
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $product = Product::findOrFail($id) ;
        Product::where("id" , $id)->delete() ;

          if ($product->product_image && Storage::disk('public')->exists('images/'.$product->product_image)) {
            Storage::disk('public')->delete('images/'.$product->product_image);
        }


        return to_route("product.index") ;
    }
}
