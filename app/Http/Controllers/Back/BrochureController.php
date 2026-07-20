<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\{
    Models\Brochure,
    Helpers\ImageHelper
};

class BrochureController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $brochures = Brochure::latest()->get();

        return view('back.brochure.index', compact('brochures'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('back.brochure.create');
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
            'status' => 'required|numeric',
            'sort_order' => 'required|numeric',
        ]);

        $inputs = $request->all();

        if($request->has('photo')) {
            $inputs['photo'] = 'harrison/brochures/'.ImageHelper::handleUploadedImage($request->file('photo'),'assets/images/harrison/brochures');
        }

        if($request->has('catalogue')) {
            $inputs['catalogue'] = 'harrison/brochures/catalogue/'.ImageHelper::handleUploadedImage($request->file('catalogue'),'assets/images/harrison/brochures/catalogue');
        }

        Brochure::create($inputs);

        return redirect()->route('back.brochure.index')->with('success', 'Sucess! Brochure added successfully.');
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
    public function edit(Brochure $brochure)
    {
        return view('back.brochure.edit', compact('brochure'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Brochure $brochure, Request $request)
    {
        $request->validate([
            'title' => 'required',
            'status' => 'required|numeric',
            'sort_order' => 'required|numeric',
        ]);

        $inputs = $request->all();

        if($request->has('photo')) {
            $inputs['photo'] = 'harrison/brochures/'.ImageHelper::handleUploadedImage($request->file('photo'),'assets/images/harrison/brochures');
        }

        if($request->has('catalogue')) {
            $inputs['catalogue'] = 'harrison/brochures/catalogue/'.ImageHelper::handleUploadedImage($request->file('catalogue'),'assets/images/harrison/brochures/catalogue');
        }

        $brochure->update($inputs);

        return redirect()->route('back.brochure.index')->with('success', 'Sucess! Brochure updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brochure $brochure)
    {
        ImageHelper::handleDeletedImage($brochure,'photo','assets/images/harrison/brochures/');
        ImageHelper::handleDeletedImage($brochure,'catalogue','assets/images/harrison/brochures/catalogue');
        $brochure->delete();

        return redirect()->back()->with('success', 'Sucess! Brochure deleted successfully.');
    }
}
