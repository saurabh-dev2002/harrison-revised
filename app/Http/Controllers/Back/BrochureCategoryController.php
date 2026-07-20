<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\{
    Models\BrochureCategory,
    Helpers\ImageHelper
};

class BrochureCategoryController extends Controller
{
   /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $brochureCategory = BrochureCategory::latest()->get();

        return view('back.brochure.category.index', compact('brochureCategory'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('back.brochure.category.create');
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

        BrochureCategory::create($inputs);

        return redirect()->route('back.brochurecategory.index')->with('success', 'Sucess! Brochure Category added successfully.');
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
    public function edit($category)
    {
        $category = BrochureCategory::findOrFail($category);
        return view('back.brochure.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($category, Request $request)
    {
        $category = BrochureCategory::findOrFail($category);

        $request->validate([
            'title' => 'required',
            'status' => 'required|numeric',
            'sort_order' => 'required|numeric',
        ]);

        $inputs = $request->all();

        $category->update($inputs);

        return redirect()->route('back.brochurecategory.index')->with('success', 'Sucess! Brochure Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($category)
    {
        $category = BrochureCategory::findOrFail($category);
        $category->delete();

        return redirect()->back()->with('success', 'Sucess! Brochure Category deleted successfully.');
    }
}
