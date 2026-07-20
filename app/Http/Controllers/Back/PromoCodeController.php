<?php

namespace App\Http\Controllers\Back;

use App\{
    Models\PromoCode,
    Models\Item,
    Models\Category,
    Models\ChieldCategory,
    Models\Subcategory,
    Models\Brand,
    Http\Requests\PromoCodeRequest,
    Http\Controllers\Controller
};
use App\Models\Currency;

class PromoCodeController extends Controller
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
    public function index()
    {
        return view('back.code.index',[
            'datas' => PromoCode::orderBy('id','desc')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::where('status', 1)->orderBy('name', 'ASC')->get();
        $subCategories = Subcategory::where('status', 1)->orderBy('name', 'ASC')->get();
        $chieldCategories = ChieldCategory::where('status', 1)->orderBy('name', 'ASC')->get();
        
        return view('back.code.create', compact('categories', 'subCategories', 'chieldCategories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PromoCodeRequest $request)
    {
        $collection = collect();
        $item_modal = new Item;
        $condition_elements = [];
        $other_info = [];

        if($request->has('categories') && !empty($request->categories)):

            $items = $item_modal->select('id')->whereIn('category_id', $request->categories)->get();
            $collection->push($items);
            $condition_elements[] = "categories";

        endif;

        if($request->has('subCategories') && !empty($request->subCategories)):

            $items = $item_modal->select('id')->whereIn('subcategory_id', $request->subCategories)->get();
            $collection->push($items);
            $condition_elements[] = "subCategories";
            
        endif;

        if($request->has('chieldCategories') && !empty($request->chieldCategories)):

            $items = $item_modal->select('id')->whereIn('childcategory_id', $request->chieldCategories)->get();
            $collection->push($items);
            $condition_elements[] = "chieldCategories";
            
        endif;

        if($request->has('products') && !empty($request->products)):
            $items_sku = explode(',', str_replace(", ",",",$request->products));
            $items = $item_modal->select('id')->whereIn('sku', $items_sku)->get();
            if($items->count() > 0) {
                $collection->push($items);
                $condition_elements[] = "products";
                $other_info['products'] = $request->products;
            }
            
        endif;

        $items = ($collection->count() > 0 && $collection->flatten()->unique()->pluck('id')->count() < $item_modal->where('status', 1)->count())?$collection->flatten()->unique()->pluck('id'):[];

        if(!$items)
            unset($condition_elements);

        $curr = Currency::where('is_default',1)->first();
        $input = $request->all();
        if($input['type'] == 'amount'){
            $input['discount'] = $input['discount'] / $curr->value;
        }
        
        $input['additional_condition'] = (!empty($condition_elements))?json_encode($condition_elements):null;
        $input['other_info'] = (!empty($other_info))?json_encode($other_info):null;

        $promo = PromoCode::create($input);

        $promo->items()->sync($items);


        return redirect()->route('back.code.index')->withSuccess(__('New Promo Code Added Successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(PromoCode $code)
    {
        $categories = Category::where('status', 1)->orderBy('name', 'ASC')->get();
        $subCategories = Subcategory::where('status', 1)->orderBy('name', 'ASC')->get();
        $chieldCategories = ChieldCategory::where('status', 1)->orderBy('name', 'ASC')->get();

        $curr = Currency::where('is_default',1)->first();

        return view('back.code.edit',compact('code','curr', 'categories', 'subCategories', 'chieldCategories'));
    }


    /**
     * Change the status for editing the specified resource.
     *
     * @param  int  $id
     * @param  int  $pos
     * @return \Illuminate\Http\Response
     */
    public function status($id,$status)
    {
        PromoCode::find($id)->update(['status' => $status]);
        return redirect()->route('back.code.index')->withSuccess(__('Status Updated Successfully.'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PromoCodeRequest $request, PromoCode $code)
    {
        $collection = collect();
        $item_modal = new Item;
        $condition_elements = [];
        $other_info = [];

        if($request->has('categories') && !empty($request->categories)):

            $items = $item_modal->select('id')->whereIn('category_id', $request->categories)->get();
            $collection->push($items);
            $condition_elements[] = "categories";

        endif;

        if($request->has('subCategories') && !empty($request->subCategories)):

            $items = $item_modal->select('id')->whereIn('subcategory_id', $request->subCategories)->get();
            $collection->push($items);
            $condition_elements[] = "subCategories";
            
        endif;

        if($request->has('chieldCategories') && !empty($request->chieldCategories)):

            $items = $item_modal->select('id')->whereIn('childcategory_id', $request->chieldCategories)->get();
            $collection->push($items);
            $condition_elements[] = "chieldCategories";
            
        endif;

        if($request->has('products') && !empty($request->products)):
            $items_sku = explode(',', str_replace(", ",",",$request->products));
            $items = $item_modal->select('id')->whereIn('sku', $items_sku)->get();
            if($items->count() > 0) {
                $collection->push($items);
                $condition_elements[] = "products";
                $other_info['products'] = $request->products;
            } else {
                $other_info['products'] = [];
            }
            
        endif;

        $items = ($collection->count() > 0 && $collection->flatten()->unique()->pluck('id')->count() < $item_modal->where('status', 1)->count())?$collection->flatten()->unique()->pluck('id'):[];
        

        if(!$items)
            unset($condition_elements);

        $curr = Currency::where('is_default',1)->first();
        $input = $request->all();
        if($input['type'] == 'amount'){
            $input['discount'] = $input['discount'] / $curr->value;
        }
        $input['additional_condition'] = (!empty($condition_elements))?json_encode($condition_elements):null;

        $o_info = ($code->other_info)?json_decode($code->other_info, true):[];

        // Change the products index value only
        if(isset($other_info['products'])):
            $o_info['products'] = $other_info['products'];
        else:
            unset($o_info['products']);
        endif;              
        // Change the products index value only
        
        $code->other_info = (!empty($o_info))?json_encode($o_info):null;

        $code->update($input);

        
        $code->items()->sync($items);

        return redirect()->route('back.code.index')->withSuccess(__('Promo Code Updated Successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PromoCode $code)
    {
        $code->delete();
        return redirect()->route('back.code.index')->withSuccess(__('Promo Code Deleted Successfully.'));
    }
}
