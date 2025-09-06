<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $categories =  Category::all() ;
        return view("dashboard.category.view" , compact('categories')) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("dashboard.category.add") ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $category = $request->except("_token" , "category_image") ;
                $new_name = null ;
        if($request->hasFile("category_image")){
         $new_name = uniqid() . '.' . $request->file('category_image')->getClientOriginalExtension();
         $request->file('category_image')->storeAs('category_images', $new_name, 'public');

        }

        $category['category_image'] = $new_name ;

        Category::create($category) ;

        return to_route('category.index') ;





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
        $category = Category::findOrFail($id) ;

        return view("dashboard.category.edit" , compact("category")) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id) ;

        if($request->hasFile("category_image")){


        if($category->category_image && Storage::disk('public')->exists('category_images/'.$category->category_image) ){

            Storage::disk('public')->delete('category_images/'.$category->category_image) ;
        }


           $new_name = uniqid().'.'.$request->file('category_image')->getClientOriginalExtension();
        $request->file('category_image')->storeAs('category_images', $new_name, 'public');

        $data = $request->except('_token', '_method', 'category_image');
        $data['category_image'] = $new_name;

         $category->update($data);

         return to_route('category.index') ;

    }else{
         $category->update($request->except('_token', '_method', 'category_image'));
         return to_route('category.index') ;
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        Category::where("id" , $id)->delete() ;
         Storage::disk('public')->delete('category_images/'.$category->category_image) ;

        return to_route('category.index') ;
    }
}
