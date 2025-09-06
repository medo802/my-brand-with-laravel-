<?php

namespace App\Http\Controllers;

use App\Http\Requests\StaffRequest;
use App\Models\Job;
use App\Models\Product;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class staffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $staff =  Staff::all() ;
       $staffCount = Staff::count();

        return view("dashboard.staff.view" , compact("staff" , "staffCount")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $jobs =  Job::all() ;
        return view("dashboard.staff.add" , compact('jobs')) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StaffRequest $request)
    {
              $one_of_staff = $request->except("_token" , "admin_image") ;
                $new_name = null ;
              if($request->hasFile("admin_image")){
                   $new_name = uniqid() . '.' . $request->file('admin_image')->getClientOriginalExtension();
                      $request->file('admin_image')->storeAs('staff', $new_name, 'public');
              }

             $one_of_staff["admin_image"] = $new_name ;


              Staff::create($one_of_staff) ;

              return to_route("staff.index") ;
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
        $one_of_staff = Staff::findOrFail($id) ;
       $jobs =  Job::all() ;
        return view("dashboard.staff.edit" , compact('one_of_staff' , 'jobs')) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
           $request->validate([
             "name" => "required|string|min:3" ,
            "email" => "required|email|min:2" ,
            "phone" => "required" ,
            "birthday" => "required|date" ,
            "gender" => "required"  ,
            "hireDate" => "required|date" ,
            "role" => "required" ,
            "department" => "required|string" ,
            "employmentType" => "required|string" ,
            "salary" => "required|integer" ,
            "address"  => "required|string" ,
           ]) ;
           $one_of_staff = Staff::findOrFail($id) ;

           if($request->hasFile("admin_image")){

            if($one_of_staff->admin_image && Storage::disk("public")->exists("staff/".$one_of_staff->admin_image)){

                Storage::disk('public')->delete("staff/".$one_of_staff->admin_image) ;
            }


              $new_name = uniqid() . '.' . $request->file('admin_image')->getClientOriginalExtension();
                      $request->file('admin_image')->storeAs('staff', $new_name, 'public');


         $data = $request->except('_token', '_method', 'product_image');
        $data['admin_image'] = $new_name;


        $one_of_staff->update($data);

           }else{

              Staff::where("id" , $id)->update($request->except("_token" , "_method" , "admin_image", "notes")) ;

           }

           return to_route("staff.index") ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $one_of_staff = Staff::where("id" , $id)->first() ;
           if($one_of_staff->admin_image && Storage::disk("public")->exists("staff/".$one_of_staff->admin_image)){

                Storage::disk('public')->delete("staff/".$one_of_staff->admin_image) ;
            }

            Staff::where("id" , $id)->delete() ;

            return to_route("staff.index") ;
    }
}
