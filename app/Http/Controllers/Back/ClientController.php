<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\{
    Models\Client,
    Helpers\ImageHelper
};

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $clients = Client::latest()->get();

        return view('back.client.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('back.client.create');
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
            $inputs['photo'] = 'harrison/clients/'.ImageHelper::handleUploadedImage($request->file('photo'),'assets/images/harrison/clients');
        }

        Client::create($inputs);

        return redirect()->route('back.client.index')->with('success', 'Sucess! Client added successfully.');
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
    public function edit(Client $client)
    {
        return view('back.client.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Client $client, Request $request)
    {
        $request->validate([
            'title' => 'required',
            'status' => 'required|numeric',
            'sort_order' => 'required|numeric',
        ]);

        $inputs = $request->all();

        if($request->has('photo')) {
            $inputs['photo'] = 'harrison/clients/'.ImageHelper::handleUploadedImage($request->file('photo'),'assets/images/harrison/clients');
        }

        $client->update($inputs);

        return redirect()->route('back.client.index')->with('success', 'Sucess! Client updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Client $client)
    {
        ImageHelper::handleDeletedImage($client,'photo','assets/images/harrison/clients/');
        $client->delete();

        return redirect()->back()->with('success', 'Sucess! Client deleted successfully.');
    }
}
