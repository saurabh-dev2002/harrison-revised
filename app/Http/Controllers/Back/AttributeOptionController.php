<?php

namespace App\Http\Controllers\Back;

use App\{
    Models\Item,
    Models\Attribute,
    Models\AttributeOption,
    Http\Controllers\Controller,
    Http\Requests\AttributeOptionRequest,
    Helpers\ImageHelper,
};
use App\Models\Currency;

class AttributeOptionController extends Controller
{
    /**
     * Constructor Method.
     *
     * Setting Authentication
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
    public function index(Item $item)
    {

        return view('back.item.attribute_option.index',[
            'item'  => $item,
            'curr' => Currency::where('is_default',1)->first(),
            'datas' => $item->join('attributes','attributes.item_id','=','items.id')
                    ->join('attribute_options','attribute_options.attribute_id','=','attributes.id')
                    ->select('attribute_options.id','attribute_options.attribute_id','attribute_options.name','attribute_options.keyword','attribute_options.stock','attribute_options.price',\DB::raw('attributes.name as attribute'))
                    ->where('items.id','=',$item->id)
                    ->latest('id')
                    ->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Item $item)
    {
        return view('back.item.attribute_option.create',[
            'item'  => $item,
            'curr' => Currency::where('is_default',1)->first(),
            'attributes' => Attribute::whereItemId($item->id)->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AttributeOptionRequest $request, Item $item)
    {

        $input = $request->all();
        $curr = Currency::where('is_default',1)->first();
        $input['price'] = $request->price / $curr->value;

        if($request->has('image') && $request->file('image')) {
            $input['image'] = 'harrison/items/attribute/'.ImageHelper::handleUploadedImage($request->file('image'),'assets/images/harrison/items/attribute');
        }

        $images = [];
        if ($galleries = $request->file('galleries')) {
            foreach($galleries as $key => $gallery){
                $images[] = 'harrison/items/attribute/gallery/'.ImageHelper::handleUploadedImage($gallery,'assets/images/harrison/items/attribute/gallery');
            }
        }
        $input['gallery'] = json_encode($images);
        
        AttributeOption::create($input);

        return redirect()->route('back.option.index',$item->id)->withSuccess(__('New Attribute Option Added Successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Item $item, AttributeOption $option)
    {
        return view('back.item.attribute_option.edit',[
            'item'  => $item,
            'option' => $option,
            'curr' => Currency::where('is_default',1)->first(),
            'attributes' => Attribute::whereItemId($item->id)->get()

        ]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(AttributeOptionRequest $request, Item $item, AttributeOption $option)
    {

        $input = $request->all();
        $curr = Currency::where('is_default',1)->first();
        $input['price'] = $request->price / $curr->value;

        if($request->has('image') && $request->file('image')) {
            $input['image'] = 'harrison/items/attribute/'.ImageHelper::handleUploadedImage($request->file('image'),'assets/images/harrison/items/attribute');
        }

        $images = json_decode($option->gallery)??[];

        if ($galleries = $request->file('galleries')) {
            foreach($galleries as $key => $gallery){
                $images[] = 'harrison/items/attribute/gallery/'.ImageHelper::handleUploadedImage($gallery,'assets/images/harrison/items/attribute/gallery');
            }
        }

        $input['gallery'] = json_encode($images);

        $option->update($input);

        return redirect()->route('back.option.index',$item->id)->withSuccess(__('Attribute Option Updated Successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Item $item, AttributeOption $option)
    {
        $option->delete();
        return redirect()->route('back.option.index',$item->id)->withSuccess(__('Attribute Option Deleted Successfully.'));
    }

    public function galleryImageDelete($id, $key) {

        $option = AttributeOption::findOrFail($id);

        if($option && $gallery = json_decode($option->gallery)) {
            
            if(!empty($gallery) && isset($gallery[$key])) 
                unset($gallery[$key]); $option->gallery = json_encode($gallery); $option->save();

        }

        return redirect()->back()->withSuccess(__('Option Image Deleted Successfully.'));
        
    }
}
