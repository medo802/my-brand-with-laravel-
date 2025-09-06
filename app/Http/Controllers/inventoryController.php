<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class inventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Inventory::all() ;
        return view("dashboard.inventory.view" , compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories =  Category::all() ;
        return view('dashboard.inventory.add' , compact('categories')) ;
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $product = $request->except("_token");

    $new_name = null;

    if($request->hasFile('image')){
        $new_name = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
        $request->file('image')->storeAs('images', $new_name, 'public');
        $product['image'] = $new_name;
    }

    Inventory::create($product);

    return to_route("inventory.index");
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
        $product = Inventory::findOrFail($id) ;
         $categories =  Category::all() ;
        return view('dashboard.inventory.edit' , compact('product' , 'categories')) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Inventory::findOrFail($id);

    if ($request->hasFile('image')) {
        // امسح الصورة القديمة لو موجودة
        if ($product->image && Storage::disk('public')->exists('images/'.$product->image)) {
            Storage::disk('public')->delete('images/'.$product->image);
        }

        // خزن الصورة الجديدة
        $new_name = uniqid().'.'.$request->file('image')->getClientOriginalExtension();
        $request->file('image')->storeAs('images', $new_name, 'public');

        // حدث باقي البيانات
        $data = $request->except('_token', '_method', 'image');
        $data['image'] = $new_name;

        $product->update($data);
    } else {
        $product->update($request->except('_token', '_method', 'image'));
    }

       return to_route('inventory.index') ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Inventory::findOrFail($id) ; 
        Inventory::where("id" , $id)->delete() ;
        Storage::disk('public')->delete('images/'.$product->image);
        return to_route("inventory.index") ;
    }
}
