<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\{
    Models\Testimonial,
    Helpers\ImageHelper
};

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $testimonials = Testimonial::latest()->get();

        return view('back.testimonial.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('back.testimonial.create');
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
            'name' => 'required',
            'type' => 'required',
            'status' => 'required|numeric',
        ]);

        $inputs = $request->all();

        if($request->has('photo')) {
            $inputs['photo'] = 'harrison/testimonials/'.ImageHelper::handleUploadedImage($request->file('photo'),'assets/images/harrison/testimonials');
        }

        Testimonial::create($inputs);

        return redirect()->route('back.testimonial.index')->with('success', 'Sucess! Testimonail added successfully.');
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
    public function edit(Testimonial $testimonial)
    {
        return view('back.testimonial.edit', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Testimonial $testimonial, Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'status' => 'required|numeric',
        ]);

        $inputs = $request->all();

        if($request->has('photo')) {
            $inputs['photo'] = 'harrison/testimonials/'.ImageHelper::handleUploadedImage($request->file('photo'),'assets/images/harrison/testimonials');
        }

        $testimonial->update($inputs);

        return redirect()->route('back.testimonial.index')->with('success', 'Sucess! Testimonail updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Testimonial $testimonial)
    {
        ImageHelper::handleDeletedImage($testimonial,'photo','assets/images/harrison/testimonials/');
        $testimonial->delete();

        return redirect()->back()->with('success', 'Sucess! Testimonail deleted successfully.');
    }
}
