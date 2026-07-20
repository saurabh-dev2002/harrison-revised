<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\{
    Models\Warehouse,
    Helpers\ImageHelper
};

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $warehouses = Warehouse::latest()->get();

        return view('back.warehouse.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('back.warehouse.create');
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

        Warehouse::create($inputs);

        return redirect()->route('back.warehouse.index')->with('success', 'Sucess! Warehouse added successfully.');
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
    public function edit(Warehouse $warehouse)
    {
        return view('back.warehouse.edit', compact('warehouse'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Warehouse $warehouse, Request $request)
    {
        $request->validate([
            'title' => 'required',
            'address' => 'required',
            'email' => 'nullable|email',
            'sort_order' => 'nullable|numeric',
            'is_featured' => 'nullable|numeric',
        ]);

        $inputs = $request->all();

        $warehouse->update($inputs);

        return redirect()->route('back.warehouse.index')->with('success', 'Sucess! Warehouse updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();

        return redirect()->back()->with('success', 'Sucess! Warehouse deleted successfully.');
    }
}
