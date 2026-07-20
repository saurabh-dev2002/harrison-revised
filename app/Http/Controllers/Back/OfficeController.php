<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\{
    Models\Office,
    Helpers\ImageHelper
};

class OfficeController extends Controller
{
    
     /**
     * Constructor Method.
     *
     * Setting Authentication
     *
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
 
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $offices = Office::latest()->get();

        return view('back.office.index', compact('offices'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      
        return view('back.office.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'address' => 'required',
            'email' => 'nullable|email',
            'sort_order' => 'nullable|numeric',
            'is_featured' => 'nullable|numeric',
        ]);

        $inputs = $request->all();

        Office::create($inputs);

        return redirect()->route('back.office.index')->with('success', 'Sucess! Office added successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Office $office)
    {
        return view('back.office.edit', compact('office'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Office $office, Request $request)
    {
        $request->validate([
            'title' => 'required',
            'address' => 'required',
            'email' => 'nullable|email',
            'sort_order' => 'nullable|numeric',
            'is_featured' => 'nullable|numeric',
        ]);

        $inputs = $request->all();

        $office->update($inputs);

        return redirect()->route('back.office.index')->with('success', 'Sucess! Office updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Office $office)
    {
        $office->delete();

        return redirect()->back()->with('success', 'Sucess! Office deleted successfully.');
    }
}
