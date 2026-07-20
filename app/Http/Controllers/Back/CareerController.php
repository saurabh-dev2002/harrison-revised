<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\{
    Models\CareerOpening,
    Helpers\ImageHelper
};

class CareerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $openings = CareerOpening::latest()->get();

        return view('back.career.index', compact('openings'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('back.career.create');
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

        $inputs['skills'] = json_encode($inputs['skills']);

        CareerOpening::create($inputs);

        return redirect()->route('back.career.index')->with('success', 'Sucess! Career opening added successfully.');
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
    public function edit($id)
    {   
        $opening = CareerOpening::findorfail($id);
        return view('back.career.edit', compact('opening'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        $request->validate([
            'title' => 'required',
            'status' => 'required|numeric',
            'sort_order' => 'required|numeric',
        ]);

        $opening = CareerOpening::findorfail($id);

        $inputs = $request->all();

        $inputs['skills'] = json_encode(array_filter($inputs['skills']));

        $opening->update($inputs);

        return redirect()->route('back.career.index')->with('success', 'Sucess! Career opening updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(CareerOpening $opening)
    {
        $opening->delete();

        return redirect()->back()->with('success', 'Sucess! Career opening deleted successfully.');
    }
}
