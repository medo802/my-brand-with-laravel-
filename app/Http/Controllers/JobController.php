<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobRequest;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs = Job::all() ;
        return view("dashboard.jobs.view" , compact("jobs")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("dashboard.jobs.add") ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JobRequest $request)
    {
        Job::create($request->toArray()) ;

        return to_route("job.index") ;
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
        $job = Job::findOrFail($id) ;
        return view("dashboard.jobs.edit" , compact("job")) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([

            "jobtitle" => "required|string|min:2" ,
            "department" => "required|string|min:2" ,
            "description" => "required|string|min:2" ,

        ]);


        Job::where("id" , $id)->update($request->except("_token" , "_method")) ;

        return to_route("job.index") ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Job::where("id" , $id)->delete() ;
        return to_route("job.index") ; 
    }
}
