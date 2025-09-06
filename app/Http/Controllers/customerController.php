<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use Pest\ArchPresets\Custom;

class customerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $customers =   Customer::all() ;
        return view("dashboard.customer.view" , compact('customers')) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("dashboard.customer.add") ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store( CustomerRequest $request)
    {
          Customer::create($request->except("_token")) ;
          return view('ecom.Auth.login') ;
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
        $customer = Customer::findOrFail($id) ;
        return view("dashboard.customer.edit" , compact("customer")) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Customer::where("id" , $id)->update($request->except("_method" , "_token")) ;
        return to_route("customer.index") ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Customer::where("id" , $id)->delete() ;
        return to_route("customer.index") ;
    }
}
