<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CashirController extends Controller
{
    public function cashir()
    {
        return view("dashboard.chashir.view");
    }

   public function search(Request $request)
{
    $query = $request->query('q'); // دي مهمة

    if(!$query) {
        return response()->json([]);
    }

    $products = Product::where('product_name', 'like', "%{$query}%")
                       ->take(10)
                       ->get(['id', 'product_name']); // جيب الاسم بس

    return response()->json($products);
}



}
