<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\{
    Models\Flashnews,
    Helpers\ImageHelper
};

class FlashnewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $flashnews = Flashnews::latest()->get();

        return view('back.flashnews.index', compact('flashnews'));
        // return view('back.flashnews.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('back.flashnews.create');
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
            'text' => 'required',
            'url' => 'required',
            'status' => 'required',
        ]);

        $inputs = $request->all();

        Flashnews::create($inputs);

        return redirect()->route('back.flashnews.index')->with('success', 'Sucess! Flashnews added successfully.');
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
    public function edit(Flashnews $flashnews)
    {
        return view('back.flashnews.edit', compact('flashnews'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Flashnews $flashnews, Request $request)
    {
        $request->validate([
            'title' => 'required',
            'text' => 'required',
            'url' => 'required',
            'status' => 'required',
        ]);

        $inputs = $request->all();

        $flashnews->update($inputs);

        return redirect()->route('back.flashnews.index')->with('success', 'Sucess! Flashnews updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function destroy(Flashnews $flashnews)
    public function destroy(Flashnews $flashnews)
    {
        $flashnews->delete();

        return redirect()->back()->with('success', 'Sucess! Flashnews deleted successfully.');
    }
}
