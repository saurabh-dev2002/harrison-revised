<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
Use App\Models\ContactUs;
Use App\Models\PoductInquiry;

class LeadsController extends Controller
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

    public function index($type) {
        
        $model = $this->mapModel($type);
        $model = "App\Models\\".$model;
        // $data = $model::orderby('created_at', 'DESC')->paginate(10);
        $data = $model::orderby('created_at', 'DESC')->get();
        
        $model_obj = new $model;
        // $columns = $model_obj->getTableColumns();
        $columns = collect($model_obj->first())->keys()->toArray();

        return view('back.leads.index', compact('data', 'columns', 'type'));
    }

    public function mapModel($name) {

        $replaced = str_replace("-"," ", $name);
        $ucwordName = ucwords($replaced);
        $FinalName = str_replace(" ","", $ucwordName);
        
        return $FinalName;
    }

    public function show($type, $id) {
        $model = $this->mapModel($type);
        $model = "App\Models\\".$model;

        $lead = $model::findOrFail($id);

        return view('back.leads.view', compact('lead', 'type'));
    }

    public function destroy($type, $id) {
        $model = $this->mapModel($type);
        $model = "App\Models\\".$model;

        $lead = $model::findOrFail($id);
        $lead->delete();

        return redirect()->back()->withSuccess(__('Lead Deleted Successfully.'));
    }

    public function inquiries() {
        $inquiries = PoductInquiry::latest()->get();

        return view('back.leads.inquiries', compact('inquiries'));
    }

    public function inquiryView($id) {
        $inquiry = PoductInquiry::findOrFail($id);

        return view('back.leads.inquiry', compact('inquiry'));
    }

    public function deleteInquiry($id) {

        $inquiry = PoductInquiry::findOrFail($id);
        $inquiry->delete();

        return redirect()->back()->withSuccess(__('Product Inquiry Deleted Successfully.'));
    }
    
}
